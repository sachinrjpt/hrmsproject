<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth; // Import Auth
use Symfony\Component\HttpFoundation\Response;

class Employee
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Check if an employee is authenticated
      
        if (Auth::guard('employee')->check() && Auth::guard('employee')->user()->is_team == 'Y') {
            return redirect('/dashboard');
        }


        if (Auth::guard('employee')->check()) {
            return $next($request);
        } 



        // Redirect to home if not authenticated
        return redirect('/');
    }
}