<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class AuthController extends Controller
{
    public function showLogin()
    {
        return view('auth.login');
    }

    public function login(Request $r)
    {
        $cred = $r->validate(
            [
                'username' => 'required',
                'password' => 'required',
            ],
            [
                'username.required' => 'Username wajib diisi',
                'password.required' => 'Password wajib diisi',
            ]
        );

        if (Auth::attempt($cred + ['aktif' => 1])) {
            $r->session()->regenerate();

            return redirect()->intended('/dashboard');
        }

        $user = User::where('username', $cred['username'])->first();

        $pesan = ($user && !$user->aktif && Hash::check($cred['password'], $user->password))
            ? 'Akun Anda dinonaktifkan. Hubungi Admin.'
            : 'Username atau password salah';

        return back()
            ->withErrors(['username' => $pesan])
            ->onlyInput('username');
    }

    public function logout(Request $r)
    {
        Auth::logout();
        $r->session()->invalidate();
        $r->session()->regenerateToken();

        return redirect('/login');
    }
}
