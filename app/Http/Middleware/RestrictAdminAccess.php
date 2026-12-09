<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class RestrictAdminAccess
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @return mixed
     */
    public function handle(Request $request, Closure $next)
    {
        // Check if the authenticated user is an admin using the 'admin' guard
        if (Auth::guard('admin')->check()) {
            // Redirect back with an error message
            return redirect()->back()->with('error', 'Admins are not allowed to access this route.');
        }

        return $next($request);
    }
}
