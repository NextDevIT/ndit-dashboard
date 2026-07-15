# Service Provider

## Core Principle

The service provider is the single most important file in the framework. It is the integration seam between Ndit Dashboard and Laravel. A wrong boot sequence causes missing views, unregistered middleware, and broken publishing — bugs that are hard to diagnose.

## Boot Sequence

The boot sequence order is fixed. Changing it breaks the dependency chain.

```
register()              — mergeConfigFrom
registerPublishing()    — $this->publishes() for asset tags
loadMigrationsFrom()    — database migrations
registerRoutes()        — Route::group with prefix and middleware
registerViews()         — loadViewsFrom, Blade::component, Blade::anonymousComponentPath, View::addLocation
registerViewComposers() — view()->composer() for data sharing
registerMiddleware()    — alias, web group push
registerCommands()      — $this->commands([...])
registerEventListeners()— Event::listen() for Login/Logout
```

### Why This Order
- `registerPublishing()` and `loadMigrationsFrom()` run first — they are registration-only operations with no runtime dependencies
- `registerRoutes()` loads route definitions before view registration (routes reference views by namespace string, resolved lazily at request time)
- `registerViews()` registers the view namespace and Blade components needed for rendering
- `registerViewComposers()` runs after views are registered — composers attach to resolved view names
- `registerMiddleware()` registers aliases and web group pushes, needed before any incoming request
- `registerCommands()` runs late — commands are only needed in console mode
- `registerEventListeners()` runs last — listeners are event-driven, not boot-dependent

## View Registration

- `loadViewsFrom(__DIR__.'/../../resources/views', 'ndit-dashboard')` registers the view namespace
- `Blade::component(MediaPicker::class, 'ndit-dashboard-media-picker')` registers class-based components
- `Blade::component(MediaPicker::class, 'ndit-dashbaord-media-picker')` registers legacy misspelled alias
- `Blade::anonymousComponentPath(__DIR__.'/../../resources/views/components', 'ndit-dashboard')` registers anonymous components
- `Blade::anonymousComponentPath(__DIR__.'/../../resources/views/components', 'ndit-dashbaord')` registers legacy misspelled anonymous namespace
- `View::addLocation(__DIR__.'/../../resources/views')` adds the package views directory as a general view location so non-namespaced references (e.g. `vendor.pagination.ndit`) resolve within the package
- **Legacy misspellings** (`ndit-dashbaord-media-picker` and `ndit-dashbaord` anonymous-component namespace) are also registered for backward compatibility with consumers from before the spelling was corrected. Do not add more legacy aliases. The complete list of public-API legacy aliases lives in `rules/public-api-surface.md` under "Legacy Aliases".

## Middleware Registration

- `$router->aliasMiddleware('ndit-dashboard.admin', EnsureIsAdmin::class)` registers the admin middleware alias
- `$router->pushMiddlewareToGroup('web', HandleImpersonation::class)` pushes impersonation middleware to all web routes
- Core Ndit middleware aliases are registered by Ndit Core's service provider — do not re-register them here

## View Composers

- `view()->composer(['ndit-dashboard::*', 'dashboard.*'], ...)` shares global data: `$user` (auth user), `$dashboardRoute` (DashboardRoute class)
- `view()->composer(['ndit-dashboard::partials.admin-sidebar', 'ndit-dashboard::partials.user-sidebar'], ...)` shares resources: `$allResources` (filtered by user role)
- `view()->composer(['ndit-dashboard::partials.admin-sidebar', 'ndit-dashboard::partials.user-sidebar'], ...)` shares menu items: `$adminMenuItems`, `$commonMenuItems`, `$userMenuItems` (from config, only set if not already present in view data)
- Composers read data from config and the authenticated user — they never mutate state

## Event Listeners

- `Event::listen(Login::class, fn(Login $event) => ...)` audits `user.login` via `NditAudit::log('user.login', $user, null, ['email' => $user->email])`
- `Event::listen(Logout::class, fn(Logout $event) => ...)` audits `user.logout` via `NditAudit::log('user.logout', $user, null, ['email' => $user->email])`
- Listeners are feature-gated: wrapped in `if (config('ndit-dashboard.features.audit_logs'))` and `class_exists(NditAudit::class)`
- Listeners must be lightweight — one `NditAudit::log()` call only

## Publishing

- Each publishable group uses a specific tag string
- `$this->publishes([config => config_path], 'ndit-dashboard-config')` for config
- `$this->publishes([views => resource_path], 'ndit-dashboard-views')` for all views
- Granular tags split by audience: `ndit-dashboard-views-admin`, `ndit-dashboard-views-user`
- Focused view tags: `ndit-dashboard-sidebar` for sidebar partials and `ndit-dashboard-essentials` for dashboard shell partials plus dashboard views
- Asset tags split by type: `ndit-dashboard-styles`, `ndit-dashboard-scripts`, `ndit-dashboard-theme`
- Umbrella tag `ndit-dashboard` publishes everything

## Command Registration

- `$this->commands([...18 commands...])` registers all artisan commands
- Commands are only registered in console mode
- Command classes are in `NextDevIT\NditDashboard\Console\Commands`

## Resource Scanning

The service provider scans for CRUD resources:
1. Config-based resources: `config('ndit-dashboard.resources')`
2. Trait-based resources: scans `app/Models/` for classes using `HasCrud` trait (reflection-based)
3. Resources are filtered by user role via `filterResourcesByUserRole()`
4. Filtered resources are shared with sidebar views via view composers

## Anti-Patterns

- **Registering routes before views.** Routes will fail with "View not found." (Note: current code registers routes before views, but this works because route definitions reference views by namespace string which is resolved lazily at request time.)
- **Registering middleware after routes.** Middleware alias won't be found.
- **Using view composers that depend on services not yet registered.** Composer failure is silent — the variable is simply null.
- **Duplicating registration from sibling packages.** Ndit Core middleware is registered by Ndit Core. Do not re-register.
- **Changing tag names without a deprecation cycle.** Deployment scripts break.

## Setup AI Skill Command

`ndit-dashboard:setup-ai-skill` copies the canonical skill directory (`skills/ndit-dashboard/` containing `SKILL.md` + `rules/`) from the package into `.agents/skills/ndit-dashboard`. Agent-specific discovery directories symlink there by default, or receive physical copies when `--copy` is passed. Existing targets are always refreshed to the latest package skill files. Full documentation is in `rules/artisan-commands.md`.

### Source Path
- Source is the package directory: `vendor/nextdevit/ndit-dashboard/skills/ndit-dashboard/`
- Resolved via `__DIR__.'/../../../skills/ndit-dashboard'` — correct for both in-repo and published Composer layouts
- The universal install is a directory copy, not a single file copy — rule files are included

### Registration
- The command class is `NextDevIT\NditDashboard\Console\Commands\SetupAiSkillCommand`
- Registered in `registerCommands()` alongside all other artisan commands
- Console-only (guarded by `$this->app->runningInConsole()`)

When modifying the agent list, target paths, or source path, update both this section and `rules/artisan-commands.md` in the same commit.
