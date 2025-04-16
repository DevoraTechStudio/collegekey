<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CustomLoginMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @return \Illuminate\Http\Response
     */
    public function handle(Request $request, Closure $next)
    {
        // Check if the user is logged in
        if (!Auth::check()) {
            // If not logged in, redirect to the login page
            return redirect()->route('login')->with('error', 'Please login first.');
        }

        // You can add additional checks here (e.g., user roles, permissions, etc.)

        // If everything is fine, pass the request further
        return $next($request);
    }
}
