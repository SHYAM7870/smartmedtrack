<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Show Login Page
    |--------------------------------------------------------------------------
    */

    public function showLogin()
    {
        return view('auth.login');
    }


    /*
    |--------------------------------------------------------------------------
    | Login User
    |--------------------------------------------------------------------------
    */

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => [
                'required',
                'email',
            ],

            'password' => [
                'required',
                'min:6',
            ],
        ], [

            'email.required' => 'Please enter your email address.',

            'email.email' => 'Please enter a valid email address.',

            'password.required' => 'Please enter your password.',

            'password.min' => 'Password must contain at least 6 characters.',
        ]);


        /*
        |--------------------------------------------------------------------------
        | Attempt Login
        |--------------------------------------------------------------------------
        */

        if (
            Auth::attempt(
                $credentials,
                $request->boolean('remember')
            )
        ) {

            /*
            |--------------------------------------------------------------------------
            | Regenerate Session
            |--------------------------------------------------------------------------
            */

            $request->session()->regenerate();


            /*
            |--------------------------------------------------------------------------
            | Role Based Redirect
            |--------------------------------------------------------------------------
            */

            $user = Auth::user();

            if ($user->role === 'admin') {

                return redirect()
                    ->route('admin.dashboard')
                    ->with('success', 'Welcome back, Admin!');

            }

            if ($user->role === 'faculty') {

                return redirect()
                    ->route('faculty.dashboard')
                    ->with('success', 'Welcome back!');

            }

            if ($user->role === 'student') {

                return redirect()
                    ->route('student.dashboard')
                    ->with('success', 'Welcome back!');

            }


            /*
            |--------------------------------------------------------------------------
            | Default
            |--------------------------------------------------------------------------
            */

            return redirect()
                ->route('dashboard')
                ->with('success', 'Login successful!');
        }


        /*
        |--------------------------------------------------------------------------
        | Login Failed
        |--------------------------------------------------------------------------
        */

        return back()
            ->withErrors([
                'email' => 'The email or password is incorrect.',
            ])
            ->withInput($request->only('email', 'remember'));
    }


    /*
    |--------------------------------------------------------------------------
    | Logout
    |--------------------------------------------------------------------------
    */

    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return redirect()
            ->route('login')
            ->with('success', 'You have been logged out successfully.');
    }
}