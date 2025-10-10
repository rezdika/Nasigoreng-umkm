<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class AuthRedirect
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (!auth()->check()) {
            // Store intended URL for redirect after login
            session(['url.intended' => $request->url()]);
            
            // Redirect to login with message
            return redirect()->route('login')
                ->with('info', 'Silakan login terlebih dahulu untuk melanjutkan.');
        }

        return $next($request);
    }
}