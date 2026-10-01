<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\AuditLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Carbon\Carbon;

class ForgotPasswordController extends Controller
{
    /**
     * Display the form to request a password reset link.
     */
    public function showLinkRequestForm()
    {
        return view('auth.forgot-password');
    }

    /**
     * Handle sending a password reset link / token.
     */
    public function sendResetLinkEmail(Request $request)
    {
        $request->validate([
            'email' => ['required', 'email'],
        ], [
            'email.required' => 'Please enter your registered email address.',
            'email.email' => 'Please enter a valid email address.',
        ]);

        $user = User::where('email', $request->email)->first();

        if (!$user) {
            return back()->withErrors([
                'email' => 'We could not find an account associated with that email address.',
            ])->withInput();
        }

        // Generate a secure random token
        $token = Str::random(64);

        // Store or update in password_reset_tokens table
        DB::table('password_reset_tokens')->updateOrInsert(
            ['email' => $request->email],
            [
                'token' => Hash::make($token),
                'created_at' => Carbon::now(),
            ]
        );

        $resetUrl = route('password.reset', ['token' => $token, 'email' => $request->email]);

        AuditLog::create([
            'user_id' => $user->id,
            'action' => 'PASSWORD_RESET_REQUESTED',
            'category' => 'security',
            'entity_type' => 'User',
            'entity_id' => $user->id,
            'details' => "Password reset link generated for email {$user->email}.",
            'ip_address' => $request->ip(),
        ]);

        return back()->with('status', 'A password reset authorization link has been generated for your account.')->with('reset_url', $resetUrl);
    }

    /**
     * Display the password reset form.
     */
    public function showResetForm(Request $request, $token = null)
    {
        $email = $request->email;
        return view('auth.reset-password', compact('token', 'email'));
    }

    /**
     * Handle updating the user's password using the reset token.
     */
    public function resetPassword(Request $request)
    {
        $request->validate([
            'token' => ['required'],
            'email' => ['required', 'email'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ], [
            'password.required' => 'Please enter your new password.',
            'password.min' => 'Password must be at least 8 characters long.',
            'password.confirmed' => 'Password confirmation does not match.',
        ]);

        $record = DB::table('password_reset_tokens')->where('email', $request->email)->first();

        if (!$record || !Hash::check($request->token, $record->token)) {
            return back()->withErrors([
                'email' => 'This password reset token is invalid or has expired.',
            ])->withInput();
        }

        // Token validity duration (e.g. 60 minutes)
        if (Carbon::parse($record->created_at)->addMinutes(60)->isPast()) {
            DB::table('password_reset_tokens')->where('email', $request->email)->delete();
            return back()->withErrors([
                'email' => 'This password reset link has expired. Please request a new one.',
            ])->withInput();
        }

        $user = User::where('email', $request->email)->first();

        if (!$user) {
            return back()->withErrors([
                'email' => 'User account not found.',
            ])->withInput();
        }

        // Update user password
        $user->update([
            'password' => Hash::make($request->password),
        ]);

        // Remove token after successful password reset
        DB::table('password_reset_tokens')->where('email', $request->email)->delete();

        AuditLog::create([
            'user_id' => $user->id,
            'action' => 'PASSWORD_RESET_SUCCESSFUL',
            'category' => 'security',
            'entity_type' => 'User',
            'entity_id' => $user->id,
            'details' => "Password successfully reset for account {$user->email}.",
            'ip_address' => $request->ip(),
        ]);

        return redirect()->route('login')->with('success_message', 'Your password has been reset successfully! You can now log in with your new credentials.');
    }
}
