<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class RolePermissionMiddleware
{
    public function handle(Request $request, Closure $next, string $permission): mixed
    {
        if (!Auth::check() || !Auth::user()->hasPermissionTo($permission)) {
            abort(403, 'Unauthorized action.');
        }

        // IP whitelisting
        $allowedIPs = config('whitelist.ips', []);
        if (!empty($allowedIPs) && !in_array($request->ip(), $allowedIPs)) {
            abort(403, 'IP address not authorized.');
        }

        return $next($request);
    }
}