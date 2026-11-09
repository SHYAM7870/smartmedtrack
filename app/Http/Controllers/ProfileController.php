<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ProfileController extends Controller
{
    public function edit()
    {
        $user = Auth::user()->load(['manufacturerProfile', 'distributorProfile']);

        return view('profile.edit', compact('user'));
    }

    public function update(Request $request)
    {
        $user = Auth::user();

        $validated = $request->validate([
            'first_name' => ['required', 'string', 'max:120'],
            'last_name' => ['required', 'string', 'max:120'],
            'phone' => ['required', 'string', 'max:20'],
            'profile_image' => ['nullable', 'image', 'mimes:jpeg,png,jpg,gif,webp', 'max:2048'],
            'address' => ['nullable', 'string'],
            'city' => ['nullable', 'string', 'max:100'],
            'state' => ['nullable', 'string', 'max:100'],
            'pin_code' => ['nullable', 'string', 'max:20'],
        ], [
            'first_name.required' => 'First name is required.',
            'last_name.required' => 'Last name is required.',
            'profile_image.image' => 'The uploaded file must be an image.',
            'profile_image.mimes' => 'Supported formats are JPEG, PNG, JPG, GIF, and WEBP.',
            'profile_image.max' => 'Profile picture size cannot exceed 2MB.',
        ]);

        $userData = [
            'first_name' => $validated['first_name'],
            'last_name' => $validated['last_name'],
            'name' => trim($validated['first_name'] . ' ' . $validated['last_name']),
            'phone' => $validated['phone'],
        ];

        if ($request->hasFile('profile_image')) {
            $path = $request->file('profile_image')->store('profile_pictures', 'public');
            $userData['profile_image'] = $path;
        }

        $user->update($userData);

        if ($user->role === 'manufacturer' && $user->manufacturerProfile) {
            $user->manufacturerProfile->update([
                'address' => $validated['address'] ?? $user->manufacturerProfile->address,
                'city' => $validated['city'] ?? $user->manufacturerProfile->city,
                'state' => $validated['state'] ?? $user->manufacturerProfile->state,
                'pin_code' => $validated['pin_code'] ?? $user->manufacturerProfile->pin_code,
            ]);
        } elseif ($user->role === 'distributor_pharmacy' && $user->distributorProfile) {
            $user->distributorProfile->update([
                'address' => $validated['address'] ?? $user->distributorProfile->address,
                'city' => $validated['city'] ?? $user->distributorProfile->city,
                'state' => $validated['state'] ?? $user->distributorProfile->state,
                'pin_code' => $validated['pin_code'] ?? $user->distributorProfile->pin_code,
            ]);
        }

        return back()->with('success_message', 'Profile information updated successfully.');
    }

    public function updatePassword(Request $request)
    {
        $request->validate([
            'current_password' => ['required', 'current_password'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        $user = Auth::user();
        $user->update([
            'password' => \Illuminate\Support\Facades\Hash::make($request->password),
        ]);

        return back()->with('success_message', 'Your account password has been updated successfully.');
    }
}
