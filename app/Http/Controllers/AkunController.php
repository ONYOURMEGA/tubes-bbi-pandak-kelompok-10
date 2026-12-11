<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Validation\Rules\Password;

class AkunController extends Controller
{
    public function edit()
    {
        return view('akun.edit', [
            'user' => auth()->user(),
        ]);
    }

    public function updateProfil(Request $r)
    {
        $d = $r->validate(
            [
                'nama_lengkap' => 'required|max:100',
            ],
            [
                'nama_lengkap.required' => 'Nama lengkap tidak boleh kosong',
            ]
        );

        $r->user()->update($d);

        return back()->with('success', 'Profil berhasil diperbarui');
    }

    public function updatePassword(Request $r)
    {
        $r->validateWithBag(
            'password',
            [
                'password_lama' => ['required', 'current_password'],
                'password' => ['required', 'confirmed', Password::min(8)->letters()->numbers()],
            ],
            [
                'password_lama.current_password' => 'Password lama salah',
                'password.confirmed' => 'Konfirmasi password baru tidak sama',
            ]
        );

        $r->user()->update([
            'password' => $r->password,
        ]);

        return back()
            ->with('success', 'Password berhasil diubah')
            ->with('tab', 'password');
    }
}