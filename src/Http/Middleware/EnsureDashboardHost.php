<?php

namespace NextDevIT\NditDashboard\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureDashboardHost {
    /**
     * Answer 404 when `ndit-dashboard.routes.hosts` lists hosts and this request is for another one.
     *
     * An empty list keeps the default: the dashboard answers on every host. The routes carry no domain,
     * so route names stay unique and generated links stay on the host the visitor is on.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response {
        $hosts = static::allowedHosts();

        if ($hosts !== [] && ! in_array(strtolower($request->getHost()), $hosts, true)) {
            abort(404);
        }

        return $next($request);
    }

    /**
     * @return list<string>
     */
    public static function allowedHosts(): array {
        $configured = config('ndit-dashboard.routes.hosts', []);

        if (is_string($configured)) {
            $configured = explode(',', $configured);
        }

        $hosts = [];

        foreach ((array) $configured as $host) {
            $host = strtolower(trim((string) $host));

            if ($host !== '') {
                $hosts[] = $host;
            }
        }

        return array_values(array_unique($hosts));
    }
}
