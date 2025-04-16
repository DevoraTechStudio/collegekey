<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class LoginController extends Controller
{
    // Show the login form
    public function showLoginForm()
    {
        return view('login.login'); // Your custom login view
    }

    // Handle the login logic 
    public function login(Request $request)
    {


        // Find the user by email
        $user = User::where('email', $request->email)->first();

        // Check if the user exists and the password is correct
        if ($user && Hash::check($request->password, $user->password)) {

            // Log the user in
            Auth::login($user);
            session(['user' => $user]);
            // Redirect to the intended page after login (usually dashboard)
            return redirect()->intended('/'); // or any route
        }

        // If credentials are incorrect, redirect back with an error message
        return back()
            ->withErrors([
                'email' => 'The provided credentials are incorrect.',
            ])
            ->with('toast_message', 'Your login attempt was unsuccessful. Please try again.');
    }

    // Handle logout logic
    public function logout()
    {
        Auth::logout(); // Log the user out
        return redirect()->route('login'); // Redirect to login page
    }
}
