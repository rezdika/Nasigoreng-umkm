<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class AdminAuth
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Check if user is logged in and is admin
        if (!auth()->check() || !auth()->user()->is_admin) {
            return redirect()->route('login')
                           ->with('error', 'Silakan login sebagai admin untuk mengakses panel admin.');
        }

        return $next($request);
    }
}