<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;

class AuthController extends Controller
{
    public function showLogin()
    {
        return view('auth.login');
    }

    public function login(Request $r)
    {
        $cred = $r->validate(
            ['username' => 'required', 'password' => 'required'],
            ['username.required' => 'Username wajib diisi', 'password.required' => 'Password wajib diisi']
        );

        if (Auth::attempt($cred + ['aktif' => 1])) {
            $r->session()->regenerate();

            return redirect()->intended('/dashboard');
        }

        $user = User::where('username', $cred['username'])->first();
        $pesan = ($user && ! $user->aktif && Hash::check($cred['password'], $user->password))
            ? 'Akun Anda dinonaktifkan. Hubungi Admin.'
            : 'Username atau password salah';

        return back()->withErrors(['username' => $pesan])->onlyInput('username');
    }

    public function logout(Request $r)
    {
        Auth::logout();
        $r->session()->invalidate();
        $r->session()->regenerateToken();

        return redirect('/login');
    }

    public function showRegister()
    {
        return view('auth.register');
    }

    public function register(Request $r)
    {
        $data = $r->validate([
            'nama_lengkap' => ['required', 'max:100'],
            'username' => ['required', 'alpha_dash', 'max:50', 'unique:users,username'],
            'password' => ['required', 'confirmed', Password::min(8)->letters()->numbers()],
        ], [
            'nama_lengkap.required' => 'Nama lengkap wajib diisi',
            'username.required' => 'Username wajib diisi',
            'username.unique' => 'Username sudah dipakai',
            'password.required' => 'Password wajib diisi',
            'password.confirmed' => 'Konfirmasi password tidak sama',
        ]);

        $user = User::create([
            'nama_lengkap' => $data['nama_lengkap'],
            'username' => $data['username'],
            'password' => $data['password'],
            'role' => 'petugas',
            'aktif' => true,
        ]);

        Auth::login($user);
        $r->session()->regenerate();

        return redirect()->intended('/dashboard');
    }
}