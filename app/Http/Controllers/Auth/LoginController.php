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
            'first_name' => ['required', 'string', 'max:120'],
            'last_name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ], [
            'role.required' => 'Please select a login role.',
            'role.in' => 'Selected role is invalid.',
            'first_name.required' => 'Please enter your first name.',
            'last_name.required' => 'Please enter your last name.',
            'email.required' => 'Please enter your email address.',
            'email.email' => 'Please enter a valid email address.',
            'password.required' => 'Please enter your password.',
        ]);

        $user = User::where('email', $request->email)->first();

        // 1. Email check & Password check
        if (!$user || !Auth::validate(['email' => $request->email, 'password' => $request->password])) {
            return back()->withErrors([
                'login_error' => 'Invalid credentials or selected role.',
            ])->withInput($request->only('email', 'role', 'first_name', 'last_name'));
        }

        // 2. First name and last name check
        $reqFirst = strtolower(trim($request->first_name));
        $reqLast  = strtolower(trim($request->last_name));
        $userFirst = strtolower(trim($user->first_name ?? ''));
        $userLast  = strtolower(trim($user->last_name ?? ''));

        $nameMatches = false;
        if (!empty($userFirst) && !empty($userLast)) {
            if ($reqFirst === $userFirst && $reqLast === $userLast) {
                $nameMatches = true;
            }
        } elseif (!empty($userFirst)) {
            if ($reqFirst === $userFirst) {
                $nameMatches = true;
            }
        }

        if (!$nameMatches) {
            $fullNameLower = strtolower(trim($user->name ?? ''));
            if (str_contains($fullNameLower, $reqFirst) && (empty($reqLast) || str_contains($fullNameLower, $reqLast))) {
                $nameMatches = true;
            }
        }

        if (!$nameMatches) {
            return back()->withErrors([
                'login_error' => 'The provided first name and last name do not match our records for this account.',
            ])->withInput($request->only('email', 'role', 'first_name', 'last_name'));
        }

        // If first_name or last_name were not persisted yet, update them
        if (empty($user->getRawOriginal('first_name')) || empty($user->getRawOriginal('last_name'))) {
            $user->update([
                'first_name' => $request->first_name,
                'last_name' => $request->last_name,
            ]);
        }

        // 3. Selected role matches actual role
        $checkRole = in_array($request->role, ['distributor', 'pharmacy']) ? 'distributor_pharmacy' : $request->role;
        if ($user->role !== $checkRole) {
            return back()->withErrors([
                'login_error' => 'Invalid credentials or selected role.',
            ])->withInput($request->only('email', 'role', 'first_name', 'last_name'));
        }

        // 4. Status checks
        if ($user->status === 'pending') {
            return back()->withErrors([
                'login_error' => 'Your account is waiting for administrator approval.',
            ])->withInput($request->only('email', 'role', 'first_name', 'last_name'));
        }

        if ($user->status === 'under_review') {
            return back()->withErrors([
                'login_error' => 'Your organization account is currently under regulatory review.',
            ])->withInput($request->only('email', 'role', 'first_name', 'last_name'));
        }

        if ($user->status === 'rejected') {
            return back()->withErrors([
                'login_error' => 'Your account registration has been rejected.',
            ])->withInput($request->only('email', 'role', 'first_name', 'last_name'));
        }

        if ($user->status === 'suspended') {
            return back()->withErrors([
                'login_error' => 'Your account has been suspended.',
            ])->withInput($request->only('email', 'role', 'first_name', 'last_name'));
        }

        if ($user->status === 'expired') {
            return back()->withErrors([
                'login_error' => 'Your organization license / registration has expired. Please contact administration.',
            ])->withInput($request->only('email', 'role', 'first_name', 'last_name'));
        }

        if ($user->status !== 'approved' && $user->status !== 'verified') {
            return back()->withErrors([
                'login_error' => 'Your account is not active.',
            ])->withInput($request->only('email', 'role', 'first_name', 'last_name'));
        }

        // Complete Login
        $remember = $request->has('remember');
        Auth::login($user, $remember);
        $request->session()->regenerate();

        return $this->redirectUserByRole($user);
    }

    protected function redirectUserByRole(User $user)
    {
        if ($user->isAdmin()) {
            return redirect()->route('admin.dashboard');
        }
        if ($user->isManufacturer()) {
            return redirect()->route('manufacturer.dashboard');
        }
        if ($user->isPharmacy()) {
            return redirect()->route('pharmacy.dashboard');
        }
        if ($user->isDistributor()) {
            return redirect()->route('distributor.dashboard');
        }

        return match ($user->role) {
            'admin' => redirect()->route('admin.dashboard'),
            'manufacturer' => redirect()->route('manufacturer.dashboard'),
            'distributor_pharmacy' => redirect()->route('distributor.dashboard'),
            'pharmacy' => redirect()->route('pharmacy.dashboard'),
            default => redirect()->route('login'),
        };
    }
}
