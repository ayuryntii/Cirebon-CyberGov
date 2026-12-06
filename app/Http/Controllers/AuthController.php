<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;

class AuthController extends Controller
{
    public function showLoginForm()
    {
        if (Auth::check()) {
            return redirect()->route('dashboard');
        }
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        if (Auth::attempt($credentials, $request->boolean('remember'))) {
            $request->session()->regenerate();

            // Set role session for compatibility
            $user = Auth::user();
            session([
                'user_role' => $user->role,
                'user_role_name' => $user->role_label,
            ]);

            return redirect()->intended(route('dashboard'))
                ->with('success', "Selamat datang kembali, {$user->name} ({$user->role_label})!");
        }

        return back()->withErrors([
            'email' => 'Kombinasi email dan kata sandi tidak cocok dengan data personel terdaftar.',
        ])->onlyInput('email');
    }

    public function quickLogin($role)
    {
        $user = User::where('role', $role)->first();
        if ($user) {
            Auth::login($user);
            session([
                'user_role' => $user->role,
                'user_role_name' => $user->role_label,
            ]);
            return redirect()->route('dashboard')
                ->with('success', "Berhasil masuk sebagai: {$user->name} ({$user->role_label})");
        }

        return redirect()->route('login')->with('error', 'Akun simulasi peran tidak ditemukan.');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')->with('success', 'Anda telah berhasil keluar dari sistem keamanan cyber.');
    }
}
