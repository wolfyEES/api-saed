<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use App\Models\Audit;
use Illuminate\Support\Facades\Auth;
use Jenssegers\Agent\Agent;

class AuditMiddleware
{
    public function handle(Request $request, Closure $next)
    {
        $start = microtime(true);

        $response = $next($request);

        $end = microtime(true);

        $agent = new Agent();

        Audit::create([
            'user_id' => Auth::id(),
            'ip_address' => $request->ip(),
            'method' => $request->method(),
            'url' => $request->fullUrl(),
            'route' => optional($request->route())->getName(),
            'user_agent' => $request->userAgent(),

            'browser' => $agent->browser(),
            'platform' => $agent->platform(),
            'device' => $agent->isTablet()
                ? 'Tablet'
                : ($agent->isMobile() ? 'Mobile' : 'Desktop'),

            'action' => $this->detectAction($request),
            'module' => $this->detectModule($request),

            'request_data' => $request->except(['password', 'password_confirmation']),

            'response_status' => $response->getStatusCode(),
            'execution_time' => round(($end - $start) * 1000, 2)
        ]);

        return $response;
    }

    private function detectAction($request)
    {
        return match ($request->method()) {
            'POST' => 'create',
            'PUT', 'PATCH' => 'update',
            'DELETE' => 'delete',
            default => 'view',
        };
    }

    private function detectModule($request)
    {
        return explode('/', $request->path())[0] ?? null;
    }
}