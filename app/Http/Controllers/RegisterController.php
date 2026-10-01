<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Registration;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class RegisterController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Show Registration Page
    |--------------------------------------------------------------------------
    */

    public function showRegistration()
    {
        return view('auth.register');
    }


    /*
    |--------------------------------------------------------------------------
    | Register Student
    |--------------------------------------------------------------------------
    */

    public function register(Request $request)
    {
        $validated = $request->validate([
            'name' => [
                'required',
                'string',
                'min:3',
                'max:100',
            ],

            'email' => [
                'required',
                'email',
                'max:255',
                'unique:users,email',
            ],

            'image' => [
                'nullable',
                'image',
                'mimes:jpeg,png,jpg,gif,svg,webp',
                'max:2048',
            ],

            'password' => [
                'required',
                'min:8',
                'confirmed',
            ],
            'terms' => [
                'accepted',
            ],

            'role' => [
                'nullable',
                'in:student,faculty,admin',
            ],
        ], [

            'name.required' =>
                'Please enter your full name.',

            'name.min' =>
                'Name must contain at least 3 characters.',

            'email.required' =>
                'Please enter your email address.',

            'email.email' =>
                'Please enter a valid email address.',

            'email.unique' =>
                'An account with this email already exists.',

            'image.image' =>
                'The uploaded file must be an image.',

            'image.mimes' =>
                'Supported image formats are jpeg, png, jpg, gif, svg, and webp.',

            'image.max' =>
                'Profile image size cannot exceed 2MB.',

            'password.required' =>
                'Please create a password.',

            'password.min' =>
                'Password must contain at least 8 characters.',

            'password.confirmed' =>
                'Passwords do not match.',

            'terms.accepted' =>
                'You must accept the terms and conditions.',
        ]);


        /*
        |--------------------------------------------------------------------------
        | Handle Image Upload
        |--------------------------------------------------------------------------
        */

        $imagePath = null;
        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('profile_images', 'public');
        }

        $selectedRole = $request->input('role', 'student');


        /*
        |--------------------------------------------------------------------------
        | Create User & Record in Registration Table
        |--------------------------------------------------------------------------
        */

        $user = User::create([
            'name' => $validated['name'],

            'email' => $validated['email'],

            'image' => $imagePath,

            'password' => $validated['password'],

            'role' => $selectedRole,
        ]);

        Registration::create([
            'name' => $validated['name'],

            'email' => $validated['email'],

            'image' => $imagePath,

            'role' => $selectedRole,

            'password' => $validated['password'],
        ]);


        /*
        |--------------------------------------------------------------------------
        | Login After Registration
        |--------------------------------------------------------------------------
        */

        Auth::login($user);

        $request->session()->regenerate();


        /*
        |--------------------------------------------------------------------------
        | Redirect User according to role
        |--------------------------------------------------------------------------
        */

        $redirectRoute = match ($user->role) {
            'admin' => 'admin.dashboard',
            'faculty' => 'faculty.dashboard',
            default => 'student.dashboard',
        };

        return redirect()
            ->route($redirectRoute)
            ->with(
                'success',
                'Your account has been created successfully.'
            );
    }
}