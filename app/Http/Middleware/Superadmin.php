<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Auth;

class Superadmin
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $user = Auth::user();

        // Allow if user is superadmin
        if ($user && $user->role == 'superadmin') {
            return $next($request);
        }

        // Allow if user is an employee and is_team is 'Y'
        if (Auth::guard('employee')->check() && Auth::guard('employee')->user()->is_team == 'Y') {
            return $next($request);
        }

        // Redirect to home if not authorized
        return redirect('/');
    }
}