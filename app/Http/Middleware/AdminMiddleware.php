<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class AdminMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Check if user is authenticated
        if (!auth()->check()) {
            return redirect('/login')->with('error', 'Please login to access this page.');
        }

        // Check if user role_id is 1 (admin)
        if (auth()->user()->role_id !== 1) {
           return redirect('/')->with('error', 'Unauthorized. Admin access only.');
        }

        return $next($request);
    }
}
