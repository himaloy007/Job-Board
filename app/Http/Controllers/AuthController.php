<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class AuthController extends Controller
{
    /**
     * Show the login form.
     */
    public function showLogin(): View
    {
        return view('auth.login');
    }

    /**
     * Handle an authentication attempt.
     */
    public function login(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();
            return redirect()->intended(route('jobs.index'));
        }

        return back()->withErrors([
            'email' => 'The provided credentials do not match our records.',
        ])->onlyInput('email');
    }

    /**
     * Show the registration form.
     */
    public function showRegister(): View
    {
        return view('auth.register');
    }

    /**
     * Handle registration.
     */
    public function register(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
            'profile_photo' => ['nullable', 'image', 'max:2048'], // 2MB max
            'bio' => ['required', 'string'],
        ]);

        $path = null;
        if ($request->hasFile('profile_photo')) {
            $path = $request->file('profile_photo')->store('profile-photos', 'public');
        }

        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'bio' => $validated['bio'],
            'profile_photo_path' => $path,
        ]);

        Auth::login($user);

        return redirect()->route('jobs.index')->with('status', 'Registration successful! Welcome.');
    }

    /**
     * Show form for guest bio.
     */
    public function showGuestBio(): View
    {
        return view('auth.guest-bio');
    }

    /**
     * Create a guest user (with bio) and login.
     */
    public function storeGuestBio(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'bio' => ['required', 'string', 'min:10'],
        ]);

        // Create a unique guest entry
        $guestUser = User::create([
            'name' => 'Guest ' . rand(1000, 9999),
            'email' => 'guest' . uniqid() . '@example.com',
            'password' => Hash::make(uniqid()), // Random password
            'bio' => $validated['bio'],
        ]);

        Auth::login($guestUser);

        return redirect()->intended(route('jobs.create'))->with('status', 'Guest profile created! You can now post jobs.');
    }

    /**
     * Log the user out of the application.
     */
    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}
