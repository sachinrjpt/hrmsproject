<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class Authcontroller extends Controller
{
    public function login(Request $request)
    {
        if ($request->method() == "POST") {
            $credentials = $request->validate([
                'email' => ['required'],  // Can be email or employee_id
                'password' => ['required'],
            ]);
    
            // Determine whether the input is an email or employee_id
            if (filter_var($credentials['email'], FILTER_VALIDATE_EMAIL)) {
                $loginField = 'email';
            } else {
                $loginField = 'employee_id';
            }
    
            // Attempt login as admin (only via email)
            if ($loginField === 'email' && Auth::attempt(['email' => $credentials['email'], 'password' => $credentials['password']])) {
                $request->session()->regenerate();
    
                if (Auth::user()->role == "superadmin") {
                    return redirect('/dashboard');
                } else {
                    return redirect()->back()->with('error', 'Invalid Email & Password');
                }
            }
    
            // Attempt login as employee (using either email or employee_id)
            if (Auth::guard('employee')->attempt([$loginField => $credentials['email'], 'password' => $credentials['password']])) {
                // die('ok');
                $request->session()->regenerate();
                if(Auth::guard('employee')->user()->is_team == "Y"){
                    return redirect('/user/dashboard');
                }else{
                     return redirect()->intended('/user/dashboard'); 
                }
            }
            
            return back()->withErrors([
                'email' => 'The provided credentials do not match our records.',
            ])->onlyInput('email');
        }
    
        return view('user.login');
    }
    
}