<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Helpers\ActivityLogger;

class AuthController extends Controller
{
    // Display login page
    public function showLogin()
    {
        return view('component.login');
    }

    // Login user
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        if (Auth::attempt($credentials, $request->boolean('remember'))) {

            $request->session()->regenerate();

            $user = Auth::user();

            // Check user role
            if ($user->role === 'admin') {

                ActivityLogger::log(
                    $user->name,
                    $user->role,
                    'Login',
                    'Administrator logged into the system.'
                );

                return redirect('/admin/dashboard');
            }

            if ($user->role === 'social_worker') {

                ActivityLogger::log(
                    $user->name,
                    $user->role,
                    'Login',
                    'Social Worker logged into the system.'
                );

                return redirect('/social-worker/dashboard');
            }

            if ($user->role === 'client') {

                ActivityLogger::log(
                    $user->name,
                    $user->role,
                    'Login',
                    'Client logged into the system.'
                );

                return redirect('/client/dashboard');
            }

            // Invalid role
            Auth::logout();

            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return redirect('/login')
                ->withErrors([
                    'email' => 'Your account has an invalid role.'
                ]);
        }

        return back()->withErrors([
            'email' => 'Incorrect email or password.'
        ])->onlyInput('email');
    }

    // Logout user
    public function logout(Request $request)
    {
        $user = Auth::user();

        // Record logout activity before ending the session
        if ($user) {

            ActivityLogger::log(
                $user->name,
                $user->role,
                'Logout',
                ucfirst(str_replace('_', ' ', $user->role)) .
                ' logged out of the system.'
            );
        }

        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/login');
    }
}
