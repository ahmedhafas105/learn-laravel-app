<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;

class AuthController extends Controller
{
    public function loginView()
    {
        return view('login');
    }

    public function registerView()
    {
        return view('register');
    }

    public function registerPost(Request $request)
    {
        // 1. Validate the incoming data with more specific rules
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:50|unique:users,email', // Specify the table for unique check
            'password' => [
                'required',
                'confirmed', // This checks against 'password_confirmation' field
                Password::min(8) // Enforce a minimum of 8 characters
                    ->mixedCase() // Must have uppercase and lowercase letters
                    ->numbers()   // Must have at least one number
                    ->symbols(),  // Must have at least one special character
            ],
            // You don't need a separate rule for password_confirmation,
            // the 'confirmed' rule on 'password' handles it.
        ]);

        // 2. Create the user
        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
        ]);

        return redirect()->route('user.login')->with('success', 'Registration successful! Please log in.');
    }

    public function loginPost(Request $request) {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required'
        ]);

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();
            return redirect()->route('home')->with('success', 'You have logged in successfully!');
        }

        return back()->withErrors([
            'email' => 'The provided credentials do not match our records.'
        ])->onlyInput('email');
    }

    public function logout(Request $request) {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('home')->with('warning', 'You have logged out successfully!');
    }
}
