<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function showLogin()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ], [
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'password.required' => 'Password wajib diisi.',
        ]);

        $user = User::where('email', $credentials['email'])->first();

        if (
            !$user ||
            !Hash::check($credentials['password'], $user->password) ||
            strtolower(trim($user->role ?? '')) !== 'admin'
        ) {
            return back()
                ->withErrors(['email' => 'Email atau password salah, atau akun bukan admin.'])
                ->onlyInput('email');
        }

        $request->session()->regenerate();

        $request->session()->put('admin_id', $user->id);

        return redirect('/admin')
            ->with('success', 'Selamat datang di Dashboard Pokémon Store.');
    }

    public function logout(Request $request)
    {
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')
            ->with('success', 'Kamu berhasil logout.');
    }
}