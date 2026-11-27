<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

/**
 * ====================================================================
 * 315 COMP - Web Programming | Mini Project 2: Online Bookstore
 * College of Engineering & Computer Science - Jazan University
 * ====================================================================
 * Controller: AuthController
 * Handles customer/manager Login, Customer Registration, and Logout.
 * Uses Laravel Auth sessions, session regeneration, and Bcrypt hashing.
 * ====================================================================
 */
class AuthController extends Controller
{
    /**
     * Show the Login form.
     */
    public function showLogin()
    {
        return view('auth.login');
    }

    /**
     * Authenticate a Manager or Customer account.
     */
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required|string',
        ], [
            'email.required' => 'Please enter your email address.',
            'email.email' => 'Please enter a valid email address.',
            'password.required' => 'Please enter your password.',
        ]);

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();

            $user = Auth::user();
            $defaultTarget = $user->isManager()
                ? route('books.manage')
                : route('books.index');

            return redirect()->intended($defaultTarget);
        }

        return back()
            ->withInput($request->only('email'))
            ->withErrors(['email' => 'Invalid email address or password. Please try again.']);
    }

    /**
     * Show the Customer Registration form.
     */
    public function showRegister()
    {
        return view('auth.register');
    }

    /**
     * Register a new Customer account ('user' role) and auto-login.
     */
    public function register(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:150',
            'email' => 'required|string|email|max:150|unique:users,email',
            'password' => 'required|string|min:6|confirmed',
        ], [
            'name.required' => 'Full Name is required.',
            'email.required' => 'A valid email address is required.',
            'email.unique' => 'An account with this email address already exists. Please log in.',
            'password.min' => 'Password must be at least 6 characters long.',
            'password.confirmed' => 'Password and confirmation do not match.',
        ]);

        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => $validated['password'], // Automatically hashed via User casts
            'role' => 'user',
        ]);

        Auth::login($user);
        $request->session()->regenerate();

        return redirect()
            ->route('books.index')
            ->with('success', '🎉 Welcome to your new account! Start exploring textbooks below.');
    }

    /**
     * Log the user out and invalidate their session cleanly.
     */
    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()
            ->route('login')
            ->with('info', 'You have been logged out successfully.');
    }
}
