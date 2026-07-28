<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class AuthController extends Controller
{
    public function showLogin()
    {
        return view('pages.auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        if (! Auth::attempt($credentials, $request->boolean('remember'))) {
            return back()
                ->withErrors(['email' => 'These credentials do not match our records.'])
                ->onlyInput('email');
        }

        $request->session()->regenerate();

        $name = Str::before(Auth::user()->name, ' ');

        return redirect()->intended(route('dashboard'))
            ->with('success', "Welcome back, {$name}! You're now logged in.");
    }

    public function showRegister()
    {
        return view('pages.auth.signup');
    }

    public function register(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'unique:users,email'],
            'password' => ['required', 'min:8', 'confirmed'],
            'phone' => ['nullable', 'string', 'max:30'],
        ]);

        $user = User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'phone' => $data['phone'] ?? null,
            'password' => Hash::make($data['password']),
        ]);

        Auth::login($user);
        $request->session()->regenerate();

        $first = Str::before($user->name, ' ');

        return redirect()->route('wizard.step', 1)
            ->with('success', "Account created — welcome to WedPod, {$first}! Let's set up your wedding profile.");
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home')->with('success', "You've been logged out. See you soon!");
    }

    public function showForgotPassword()
    {
        return view('pages.auth.forgot-password');
    }

    public function sendResetLink(Request $request)
    {
        $request->validate(['email' => 'required|email']);

        // In a full deployment this would dispatch Password::sendResetLink().
        // See resources/views/emails/reset-password.blade.php for the template.
        session(['password_reset_email' => $request->email]);

        return redirect()->route('password.check-email');
    }

    public function showCheckEmail()
    {
        return view('pages.auth.password-reset-sent', [
            'email' => session('password_reset_email'),
        ]);
    }

    public function resend(Request $request)
    {
        return back()->with('status', 'Email resent — check your inbox.');
    }

    public function showResetPassword(string $token, Request $request)
    {
        return view('pages.auth.update-password', [
            'token' => $token,
            'email' => $request->query('email'),
        ]);
    }

    public function resetPassword(Request $request)
    {
        $data = $request->validate([
            'token' => 'required',
            'email' => 'required|email',
            'password' => 'required|min:8|confirmed',
        ]);

        $user = User::where('email', $data['email'])->first();

        if ($user) {
            $user->update(['password' => Hash::make($data['password'])]);
        }

        return redirect()->route('login')->with('success', 'Password updated — please sign in.');
    }
}
