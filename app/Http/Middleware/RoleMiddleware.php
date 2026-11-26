<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class RoleMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next, string $role): Response
    {
        if (!Auth::check()) {
            return redirect()->route('login');
        }

        $user = Auth::user();

        $hasAccess = match ($role) {
            'pharmacy' => $user->isPharmacy() || $user->role === 'pharmacy',
            'distributor' => $user->isDistributor() || $user->role === 'distributor',
            'distributor_pharmacy' => in_array($user->role, ['distributor', 'pharmacy', 'distributor_pharmacy']),
            default => ($user->role === $role),
        };

        if (!$hasAccess) {
            abort(403, 'Unauthorized. Access restricted for your assigned role.');
        }

        if ($user->status !== 'approved' && $user->status !== 'verified') {
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            $statusMsg = match($user->status) {
                'pending' => 'Your account is waiting for administrator approval.',
                'under_review' => 'Your organization account is currently under regulatory review.',
                'rejected' => 'Your organization registration has been rejected.',
                'suspended' => 'Your organization account has been suspended.',
                'expired' => 'Your organization license / registration has expired. Please contact administration.',
                default => 'Your account status does not allow login access.',
            };

            return redirect()->route('login')->withErrors([
                'email' => $statusMsg,
            ]);
        }

        return $next($request);
    }
}
