<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Str;

class AuthController extends Controller
{
    public function showLogin()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'string', 'max:255'], // staff may type their username instead
            'password' => ['required', 'string'],
        ]);
        $login = [str_contains($credentials['email'], '@') ? 'email' : 'username' => $credentials['email'], 'password' => $credentials['password']];

        if (! Auth::attemptWhen($login, fn ($user) => $user->status === 'Active', $request->boolean('remember'))) {
            return back()->withErrors(['email' => 'Email or password is incorrect.'])->onlyInput('email');
        }

        $request->session()->regenerate();

        // Role-based redirect; intended() could send a teacher to a stored /admin URL.
        return redirect(Auth::user()->isStaff() ? route('admin.dashboard') : route('teacher.dashboard'));
    }

    public function showForgot()
    {
        return view('auth.forgot-password');
    }

    public function sendResetLink(Request $request)
    {
        Password::sendResetLink($request->validate(['email' => ['required', 'email']]));

        // Same reply either way, so nobody can test which emails have an account.
        return back()->with('ok', 'If this email has an account, we have sent a link to reset the password.');
    }

    public function showReset(Request $request, string $token)
    {
        return view('auth.reset-password', ['token' => $token, 'email' => $request->query('email')]);
    }

    public function resetPassword(Request $request)
    {
        $data = $request->validate([
            'token' => ['required'],
            'email' => ['required', 'email'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        $status = Password::reset($data, function ($user, string $password) {
            $user->forceFill(['password' => $password, 'remember_token' => Str::random(60)])->save(); // the model hashes it
        });

        return $status === Password::PasswordReset
            ? redirect()->route('login')->with('ok', 'Password changed. Please log in.')
            : back()->withErrors(['email' => 'This reset link is invalid or has expired. Please request a new one.']);
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home');
    }
}
