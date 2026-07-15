<?php

namespace NextDevIT\NditDashboard\Http\Middleware;

use Closure;
use NextDevIT\NditDashboard\Support\DashboardRoute;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Symfony\Component\HttpFoundation\Response;

class EnsureIsAdmin {
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response {
        $user = $request->user();

        if (! $user) {
            // Try ndit-login route first, then Laravel's login, then fallback
            if (Route::has('ndit-login.login')) {
                return redirect()->route('ndit-login.login');
            } elseif (Route::has('login')) {
                return redirect()->route('login');
            }

            return redirect('/login');
        }

        $adminRoles = config('ndit-dashboard.admin_roles', ['admin', 'super-admin']);

        // Check if user has HasNditRoles trait and has any admin role
        if (method_exists($user, 'nditRoleSlugs')) {
            $userRoles = $user->nditRoleSlugs();

            foreach ($adminRoles as $role) {
                if (in_array($role, $userRoles)) {
                    return $next($request);
                }
            }
        }

        // If no admin role found, redirect to dashboard with error
        return redirect()
            ->route(DashboardRoute::name('index'))
            ->with('error', 'You do not have permission to access this area.');
    }
}
