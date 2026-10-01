<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LoginController extends Controller
{
    public function showLoginForm()
    {
        if (Auth::check()) {
            return $this->redirectUserByRole(Auth::user());
        }

        return view('auth.login');
    }

    public function login(Request $request)
    {
        // Normalize role if distributor or pharmacy is selected
        if (in_array($request->role, ['distributor', 'pharmacy'])) {
            $request->merge(['role' => 'distributor_pharmacy']);
        }

        $request->validate([
            'role' => ['required', 'string', 'in:admin,manufacturer,distributor_pharmacy,distributor,pharmacy'],
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ], [
            'role.required' => 'Please select a login role.',
            'role.in' => 'Selected role is invalid.',
            'email.required' => 'Please enter your email address.',
            'email.email' => 'Please enter a valid email address.',
            'password.required' => 'Please enter your password.',
        ]);

        $user = User::where('email', $request->email)->first();

        // 1. Email check & Password check
        if (!$user || !Auth::validate(['email' => $request->email, 'password' => $request->password])) {
            return back()->withErrors([
                'login_error' => 'Invalid credentials or selected role.',
            ])->withInput($request->only('email', 'role'));
        }

        // 2. Selected role matches actual role
        $checkRole = in_array($request->role, ['distributor', 'pharmacy']) ? 'distributor_pharmacy' : $request->role;
        if ($user->role !== $checkRole) {
            return back()->withErrors([
                'login_error' => 'Invalid credentials or selected role.',
            ])->withInput($request->only('email', 'role'));
        }

        // 3. Status checks
        if ($user->status === 'pending') {
            return back()->withErrors([
                'login_error' => 'Your account is waiting for administrator approval.',
            ])->withInput($request->only('email', 'role'));
        }

        if ($user->status === 'under_review') {
            return back()->withErrors([
                'login_error' => 'Your organization account is currently under regulatory review.',
            ])->withInput($request->only('email', 'role'));
        }

        if ($user->status === 'rejected') {
            return back()->withErrors([
                'login_error' => 'Your account registration has been rejected.',
            ])->withInput($request->only('email', 'role'));
        }

        if ($user->status === 'suspended') {
            return back()->withErrors([
                'login_error' => 'Your account has been suspended.',
            ])->withInput($request->only('email', 'role'));
        }

        if ($user->status === 'expired') {
            return back()->withErrors([
                'login_error' => 'Your organization license / registration has expired. Please contact administration.',
            ])->withInput($request->only('email', 'role'));
        }

        if ($user->status !== 'approved' && $user->status !== 'verified') {
            return back()->withErrors([
                'login_error' => 'Your account is not active.',
            ])->withInput($request->only('email', 'role'));
        }

        // Complete Login
        $remember = $request->has('remember');
        Auth::login($user, $remember);
        $request->session()->regenerate();

        return $this->redirectUserByRole($user);
    }

    protected function redirectUserByRole(User $user)
    {
        return match ($user->role) {
            'admin' => redirect()->route('admin.dashboard'),
            'manufacturer' => redirect()->route('manufacturer.dashboard'),
            'distributor_pharmacy' => redirect()->route('distributor.dashboard'),
            default => redirect()->route('login'),
        };
    }
}
