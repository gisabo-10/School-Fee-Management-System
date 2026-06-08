<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\Notification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LoginController extends Controller
{
    protected $redirectTo = '/dashboard';

    public function showLoginForm()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|string|email',
            'password' => 'required|string',
        ]);

        // Check if remember me is checked
        $remember = $request->boolean('remember');

        if (Auth::attempt($credentials, $remember)) {
            $user = Auth::user();

            // Check if account is locked
            if ($user->isLocked()) {
                Auth::logout();
                return redirect()->route('login')
                    ->withErrors(['email' => 'Your account has been locked due to too many failed login attempts. Please try again after 30 minutes.']);
            }

            // Reset login attempts on successful login
            $user->update([
                'login_attempts' => 0,
                'locked_until' => null,
                'last_login_at' => now(),
                'last_login_ip' => $request->ip(),
            ]);

            ActivityLog::log('Logged in', 'Auth', "User {$user->name} logged in from {$request->ip()}");

            return redirect()->intended($this->redirectTo);
        }

        // Failed login attempt
        $user = \App\Models\User::where('email', $request->email)->first();

        if ($user) {
            $attempts = $user->login_attempts + 1;
            $user->update(['login_attempts' => $attempts]);

            if ($attempts >= 5) {
                $user->update([
                    'locked_until' => now()->addMinutes(30),
                ]);

                ActivityLog::log('Account locked', 'Auth', "User {$user->email} account locked due to {$attempts} failed attempts");

                Notification::create([
                    'title' => 'Account Locked',
                    'message' => "User {$user->name}'s account has been locked due to too many failed login attempts.",
                    'type' => 'danger',
                ]);
            }
        }

        return redirect()->back()
            ->withInput($request->only('email', 'remember'))
            ->withErrors([
                'email' => __('auth.failed'),
            ]);
    }

    public function logout(Request $request)
    {
        if (auth()->check()) {
            ActivityLog::log('Logged out', 'Auth', "User " . auth()->user()->name . " logged out");
        }

        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/');
    }

    protected function username()
    {
        return 'email';
    }
}
