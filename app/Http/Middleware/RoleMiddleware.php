<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Auth;

class RoleMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    // public function handle($request, Closure $next, $role)
    // {
    //     if (!Auth::check() || !$request->user()->hasRole($role)) {
    //         abort(403, 'Unauthorized');
    //     }


    //     return $next($request);
    // }
    public function handle($request, Closure $next, ...$roles)
    {
        if (!Auth::check() || !$request->user()->hasAnyRole($roles)) {
            abort(403, 'BẠN KHÔNG ĐƯỢC PHÉP TRUY CẬP');
        }

        return $next($request);
    }
}
