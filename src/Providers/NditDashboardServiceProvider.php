<?php

namespace NextDevIT\NditDashboard\Providers;

use NextDevIT\NditDashboard\Console\Commands\ClearResourceCacheCommand;
use NextDevIT\NditDashboard\Console\Commands\CreateAdminPageCommand;
use NextDevIT\NditDashboard\Console\Commands\CreateCommonPageCommand;
use NextDevIT\NditDashboard\Console\Commands\CreateSuperUserCommand;
use NextDevIT\NditDashboard\Console\Commands\CreateUserPageCommand;
use NextDevIT\NditDashboard\Console\Commands\InstallCommand;
use NextDevIT\NditDashboard\Console\Commands\MakeResourceCommand;
use NextDevIT\NditDashboard\Console\Commands\PublishCommand;
use NextDevIT\NditDashboard\Console\Commands\PublishStyleCommand;
use NextDevIT\NditDashboard\Console\Commands\RemoveAdminPageCommand;
use NextDevIT\NditDashboard\Console\Commands\RemoveCommonPageCommand;
use NextDevIT\NditDashboard\Console\Commands\RemoveUserPageCommand;
use NextDevIT\NditDashboard\Console\Commands\SetupAiSkillCommand;
use NextDevIT\NditDashboard\Console\Commands\UpdateCommand;
use NextDevIT\NditDashboard\Console\Commands\UpdateConfigCommand;
use NextDevIT\NditDashboard\Console\Commands\UpdateScriptCommand;
use NextDevIT\NditDashboard\Console\Commands\UpdateStyleCommand;
use NextDevIT\NditDashboard\Console\Commands\VersionCommand;
use NextDevIT\NditDashboard\Http\Middleware\EnsureDashboardHost;
use NextDevIT\NditDashboard\Http\Middleware\EnsureIsAdmin;
use NextDevIT\NditDashboard\Http\Middleware\HandleImpersonation;
use NextDevIT\NditDashboard\Support\DashboardRoute;
use NextDevIT\NditDashboard\View\Components\Media;
use NextDevIT\NditDashboard\View\Components\MediaPicker;
use Illuminate\Routing\Router;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class NditDashboardServiceProvider extends ServiceProvider {
    public function register(): void {
        $this->mergeConfigFrom(__DIR__.'/../../config/ndit-dashboard.php', 'ndit-dashboard');

        $this->app->singleton(\NextDevIT\NditDashboard\Support\Checkpoint::class);
    }

    public function boot(): void {
        $this->registerPublishing();
        $this->loadMigrationsFrom(__DIR__.'/../../database/migrations');
        $this->registerRoutes();
        $this->registerViews();
        $this->registerViewComposers();
        $this->registerMiddleware();
        $this->registerCommands();
        $this->registerEventListeners();
    }

    protected function registerEventListeners(): void {
        \Illuminate\Support\Facades\Event::listen(\Illuminate\Auth\Events\Login::class, function ($event) {
            if (config('ndit-dashboard.features.audit_logs', true)) {
                $user = $event->user;
                if ($user && class_exists(\NextDevIT\Ndit\Support\NditAudit::class)) {
                    \NextDevIT\Ndit\Support\NditAudit::log(
                        'user.login',
                        $user,
                        null,
                        ['email' => $user->email ?? 'unknown']
                    );
                }
            }
        });

        \Illuminate\Support\Facades\Event::listen(\Illuminate\Auth\Events\Logout::class, function ($event) {
            if (config('ndit-dashboard.features.audit_logs', true)) {
                $user = $event->user;
                if ($user && class_exists(\NextDevIT\Ndit\Support\NditAudit::class)) {
                    \NextDevIT\Ndit\Support\NditAudit::log(
                        'user.logout',
                        $user,
                        null,
                        ['email' => $user->email ?? 'unknown']
                    );
                }
            }
        });
    }

    protected function registerRoutes(): void {
        if (! config('ndit-dashboard.routes.enabled', true)) {
            return;
        }

        Route::group([
            'prefix' => config('ndit-dashboard.routes.prefix', 'dashboard'),
            'middleware' => array_merge(
                [EnsureDashboardHost::class],
                (array) config('ndit-dashboard.routes.middleware', ['web', 'auth']),
            ),
            'as' => DashboardRoute::prefix(),
        ], function (): void {
            $this->loadRoutesFrom(__DIR__.'/../../routes/web.php');
        });

        $url = $this->app['url'];

        $url->resolveMissingNamedRoutesUsing(function (string $name, array $parameters = [], bool $absolute = true) use ($url) {
            $translatedName = DashboardRoute::translate($name);

            if ($translatedName === null) {
                return null;
            }

            $route = $this->app['router']->getRoutes()->getByName($translatedName);

            return $route ? $url->toRoute($route, $parameters, $absolute) : null;
        });
    }

    protected function registerViews(): void {
        $this->loadViewsFrom(__DIR__.'/../../resources/views', 'ndit-dashboard');
        Blade::component(MediaPicker::class, 'ndit-dashboard-media-picker');
        Blade::component(MediaPicker::class, 'ndit-dashbaord-media-picker');
        Blade::component(Media::class, 'ndit-dashboard-media');
        Blade::anonymousComponentPath(__DIR__.'/../../resources/views/components', 'ndit-dashboard');
        Blade::anonymousComponentPath(__DIR__.'/../../resources/views/components', 'ndit-dashbaord');

        // Re-assert ownership of the components that ship in this package so a
        // co-installed package cannot shadow them by aliasing "ndit-dashboard::<name>".
        // The aliases are re-registered in a booted() callback to guarantee
        // last-write-wins regardless of provider boot order.
        $this->app->booted(function () {
            foreach (['alert', 'avatar', 'badge', 'card', 'progress', 'select', 'toggle'] as $component) {
                Blade::component("ndit-dashboard::components.{$component}", "ndit-dashboard::{$component}");
            }
        });

        // Also add as a general view location so non-namespaced references
        // (e.g. vendor.pagination.ndit) resolve within the package.
        View::addLocation(__DIR__.'/../../resources/views');
    }

    protected function registerViewComposers(): void {
        // Share authenticated user with all dashboard views
        View::composer(['ndit-dashboard::*', 'dashboard.*'], function ($view) {
            $view->with('user', auth()->user());
            $view->with('dashboardRoute', DashboardRoute::class);
        });

        // Share filtered resources with sidebar views (based on user's role)
        View::composer(['ndit-dashboard::partials.admin-sidebar', 'ndit-dashboard::partials.user-sidebar'], function ($view) {
            $user = auth()->user();
            $resources = $this->getAllResources($user);
            $view->with('allResources', $resources);
        });

        View::composer(['ndit-dashboard::partials.admin-sidebar', 'ndit-dashboard::partials.user-sidebar'], function ($view) {
            $data = $view->getData();

            if (! isset($data['adminMenuItems'])) {
                $view->with('adminMenuItems', config('menu.adminMenuItems', []));
            }
            if (! isset($data['commonMenuItems'])) {
                $view->with('commonMenuItems', config('menu.commonMenuItems', []));
            }
            if (! isset($data['userMenuItems'])) {
                $view->with('userMenuItems', config('menu.userMenuItems', []));
            }
        });
    }

    protected function getAllResources($user = null): array {
        $resources = [];

        // Get config-based resources
        $configResources = config('ndit-dashboard.resources', []);
        foreach ($configResources as $key => $config) {
            $resources[$key] = $config;
        }

        // Get trait-based resources
        $traitResources = $this->getTraitBasedResources();
        foreach ($traitResources as $key => $config) {
            // Don't override config-based resources
            if (! isset($resources[$key])) {
                $resources[$key] = $config;
            }
        }

        // Filter resources based on user's role
        if ($user) {
            $resources = $this->filterResourcesByUserRole($resources, $user);
        }

        return $resources;
    }

    protected function filterResourcesByUserRole(array $resources, $user): array {
        // Check if user is admin
        $isAdmin = false;
        if (method_exists($user, 'nditRoleSlugs')) {
            $adminRoles = config('ndit-dashboard.admin_roles', ['admin', 'super-admin']);
            $userRoles = $user->nditRoleSlugs();
            foreach ($adminRoles as $role) {
                if (in_array($role, $userRoles)) {
                    $isAdmin = true;
                    break;
                }
            }
        }

        // If admin, return all resources
        if ($isAdmin) {
            return $resources;
        }

        // If not admin, filter resources based on user's roles
        $filteredResources = [];

        if (! method_exists($user, 'nditRoleSlugs')) {
            return $filteredResources; // No roles method, no access
        }

        $userRoles = $user->nditRoleSlugs();

        foreach ($resources as $key => $config) {
            $accessRoles = $config['roles'] ?? [];
            $readonlyRoles = $config['readonly'] ?? [];

            // If no roles defined, it's admin-only (skip for non-admin users)
            if (empty($accessRoles) && empty($readonlyRoles)) {
                continue;
            }

            // Check if user has access role
            $hasAccess = false;
            foreach ($accessRoles as $role) {
                if (in_array($role, $userRoles)) {
                    $hasAccess = true;
                    break;
                }
            }

            // Check if user has readonly role
            if (! $hasAccess) {
                foreach ($readonlyRoles as $role) {
                    if (in_array($role, $userRoles)) {
                        $hasAccess = true;
                        break;
                    }
                }
            }

            if ($hasAccess) {
                $filteredResources[$key] = $config;
            }
        }

        return $filteredResources;
    }

    protected function getTraitBasedResources(): array {
        $resources = [];
        $modelPath = app_path('Models');

        if (! is_dir($modelPath)) {
            return $resources;
        }

        $files = new \RecursiveIteratorIterator(
            new \RecursiveDirectoryIterator($modelPath, \RecursiveDirectoryIterator::SKIP_DOTS)
        );

        foreach ($files as $file) {
            if ($file->isDir() || $file->getExtension() !== 'php') {
                continue;
            }

            $relativePath = str_replace($modelPath.DIRECTORY_SEPARATOR, '', $file->getPathname());
            $className = 'App\\Models\\'.str_replace(['/', '.php'], ['\\', ''], $relativePath);

            if (class_exists($className)) {
                try {
                    $reflection = new \ReflectionClass($className);
                    if ($reflection->hasMethod('getResourceConfig') && $reflection->hasMethod('getResourceKey')) {
                        $key = $className::getResourceKey();
                        $resources[$key] = $className::getResourceConfig();
                    }
                } catch (\Exception $e) {
                    // Skip models that can't be reflected
                    continue;
                }
            }
        }

        return $resources;
    }

    protected function registerMiddleware(): void {
        /** @var Router $router */
        $router = $this->app['router'];
        $router->aliasMiddleware('ndit-dashboard.admin', EnsureIsAdmin::class);

        // Add impersonation handler to web middleware group
        $router->pushMiddlewareToGroup('web', HandleImpersonation::class);
    }

    protected function registerCommands(): void {
        if (! $this->app->runningInConsole()) {
            return;
        }

        $this->commands([
            CreateAdminPageCommand::class,
            CreateCommonPageCommand::class,
            CreateSuperUserCommand::class,
            CreateUserPageCommand::class,
            InstallCommand::class,
            MakeResourceCommand::class,
            PublishCommand::class,
            PublishStyleCommand::class,
            RemoveAdminPageCommand::class,
            RemoveCommonPageCommand::class,
            RemoveUserPageCommand::class,
            SetupAiSkillCommand::class,
            UpdateConfigCommand::class,
            UpdateCommand::class,
            UpdateScriptCommand::class,
            UpdateStyleCommand::class,
            VersionCommand::class,
            ClearResourceCacheCommand::class,
        ]);
    }

    protected function registerPublishing(): void {
        if (! $this->app->runningInConsole()) {
            return;
        }

        $viewsPath = __DIR__.'/../../resources/views';

        // Publish config
        $this->publishes([
            __DIR__.'/../../config/ndit-dashboard.php' => config_path('ndit-dashboard.php'),
        ], 'ndit-dashboard-config');

        // Publish all views
        $this->publishes([
            $viewsPath => resource_path('views/vendor/ndit-dashboard'),
        ], 'ndit-dashboard-views');

        // Publish admin views only (layouts, partials, dashboard, users, roles, privileges)
        $this->publishes([
            $viewsPath.'/layouts/admin.blade.php' => resource_path('views/vendor/ndit-dashboard/layouts/admin.blade.php'),
            $viewsPath.'/layouts/app.blade.php' => resource_path('views/vendor/ndit-dashboard/layouts/app.blade.php'),
            $viewsPath.'/partials/admin-sidebar.blade.php' => resource_path('views/vendor/ndit-dashboard/partials/admin-sidebar.blade.php'),
            $viewsPath.'/partials/sidebar.blade.php' => resource_path('views/vendor/ndit-dashboard/partials/sidebar.blade.php'),
            $viewsPath.'/partials/admin-bar.blade.php' => resource_path('views/vendor/ndit-dashboard/partials/admin-bar.blade.php'),
            $viewsPath.'/partials/topbar.blade.php' => resource_path('views/vendor/ndit-dashboard/partials/topbar.blade.php'),
            $viewsPath.'/partials/flash-messages.blade.php' => resource_path('views/vendor/ndit-dashboard/partials/flash-messages.blade.php'),
            $viewsPath.'/partials/shadcn-theme.blade.php' => resource_path('views/vendor/ndit-dashboard/partials/shadcn-theme.blade.php'),
            $viewsPath.'/partials/styles.blade.php' => resource_path('views/vendor/ndit-dashboard/partials/styles.blade.php'),
            $viewsPath.'/partials/scripts.blade.php' => resource_path('views/vendor/ndit-dashboard/partials/scripts.blade.php'),
            $viewsPath.'/dashboard/admin.blade.php' => resource_path('views/vendor/ndit-dashboard/dashboard/admin.blade.php'),
            $viewsPath.'/dashboard/index.blade.php' => resource_path('views/vendor/ndit-dashboard/dashboard/index.blade.php'),
            $viewsPath.'/users' => resource_path('views/vendor/ndit-dashboard/users'),
            $viewsPath.'/roles' => resource_path('views/vendor/ndit-dashboard/roles'),
            $viewsPath.'/privileges' => resource_path('views/vendor/ndit-dashboard/privileges'),
            $viewsPath.'/checkpoints' => resource_path('views/vendor/ndit-dashboard/checkpoints'),
        ], 'ndit-dashboard-views-admin');

        // Publish user views only (user layout, user sidebar, user dashboard, profile)
        $this->publishes([
            $viewsPath.'/layouts/user.blade.php' => resource_path('views/vendor/ndit-dashboard/layouts/user.blade.php'),
            $viewsPath.'/layouts/app.blade.php' => resource_path('views/vendor/ndit-dashboard/layouts/app.blade.php'),
            $viewsPath.'/partials/user-sidebar.blade.php' => resource_path('views/vendor/ndit-dashboard/partials/user-sidebar.blade.php'),
            $viewsPath.'/partials/admin-bar.blade.php' => resource_path('views/vendor/ndit-dashboard/partials/admin-bar.blade.php'),
            $viewsPath.'/partials/topbar.blade.php' => resource_path('views/vendor/ndit-dashboard/partials/topbar.blade.php'),
            $viewsPath.'/partials/flash-messages.blade.php' => resource_path('views/vendor/ndit-dashboard/partials/flash-messages.blade.php'),
            $viewsPath.'/partials/shadcn-theme.blade.php' => resource_path('views/vendor/ndit-dashboard/partials/shadcn-theme.blade.php'),
            $viewsPath.'/partials/styles.blade.php' => resource_path('views/vendor/ndit-dashboard/partials/styles.blade.php'),
            $viewsPath.'/partials/scripts.blade.php' => resource_path('views/vendor/ndit-dashboard/partials/scripts.blade.php'),
            $viewsPath.'/dashboard/user.blade.php' => resource_path('views/vendor/ndit-dashboard/dashboard/user.blade.php'),
            $viewsPath.'/profile' => resource_path('views/vendor/ndit-dashboard/profile'),
        ], 'ndit-dashboard-views-user');

        // Publish sidebar partials only
        $this->publishes([
            $viewsPath.'/partials/admin-sidebar.blade.php' => resource_path('views/vendor/ndit-dashboard/partials/admin-sidebar.blade.php'),
            $viewsPath.'/partials/user-sidebar.blade.php' => resource_path('views/vendor/ndit-dashboard/partials/user-sidebar.blade.php'),
        ], 'ndit-dashboard-sidebar');

        // Publish dashboard shell views only
        $this->publishes([
            $viewsPath.'/partials/admin-bar.blade.php' => resource_path('views/vendor/ndit-dashboard/partials/admin-bar.blade.php'),
            $viewsPath.'/partials/admin-sidebar.blade.php' => resource_path('views/vendor/ndit-dashboard/partials/admin-sidebar.blade.php'),
            $viewsPath.'/partials/topbar.blade.php' => resource_path('views/vendor/ndit-dashboard/partials/topbar.blade.php'),
            $viewsPath.'/partials/user-sidebar.blade.php' => resource_path('views/vendor/ndit-dashboard/partials/user-sidebar.blade.php'),
            $viewsPath.'/dashboard' => resource_path('views/vendor/ndit-dashboard/dashboard'),
        ], 'ndit-dashboard-essentials');

        // Publish styles
        $this->publishes([
            $viewsPath.'/partials/shadcn-theme.blade.php' => resource_path('views/vendor/ndit-dashboard/partials/shadcn-theme.blade.php'),
            $viewsPath.'/partials/styles.blade.php' => resource_path('views/vendor/ndit-dashboard/partials/styles.blade.php'),
        ], 'ndit-dashboard-styles');

        // Publish scripts only (for quick script customization)
        $this->publishes([
            $viewsPath.'/partials/scripts.blade.php' => resource_path('views/vendor/ndit-dashboard/partials/scripts.blade.php'),
        ], 'ndit-dashboard-scripts');

        // Publish theme only (for quick theme customization)
        $this->publishes([
            $viewsPath.'/partials/shadcn-theme.blade.php' => resource_path('views/vendor/ndit-dashboard/partials/shadcn-theme.blade.php'),
        ], 'ndit-dashboard-theme');

        // Publish all
        $this->publishes([
            __DIR__.'/../../config/ndit-dashboard.php' => config_path('ndit-dashboard.php'),
            $viewsPath => resource_path('views/vendor/ndit-dashboard'),
        ], 'ndit-dashboard');
    }
}
