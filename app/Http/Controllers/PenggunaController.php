<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\Rules\Password;

class PenggunaController extends Controller
{
    public function index(Request $r)
    {
        $data = User::when($r->q, fn($q, $s) => $q->where(fn($w) => $w
                ->where('nama_lengkap', 'like', '%'.$s.'%')
                ->orWhere('username', 'like', '%'.$s.'%')))
            ->orderBy('nama_lengkap')->paginate(10)->withQueryString();
        return view('pengguna.index', compact('data'));
    }

    public function create() { return view('pengguna.form', ['item' => new User]); }

    public function store(Request $r)
    {
        $d = $r->validate([
            'nama_lengkap' => 'required|max:100',
            'username' => 'required|alpha_dash|max:50|unique:users,username',
            'password' => ['required', Password::min(8)->letters()->numbers()],
            'role' => 'required|in:admin,petugas',
        ], ['username.unique' => 'Username sudah dipakai']);

        User::create($d + ['aktif' => true]);
        return redirect()->route('pengguna.index')->with('success', 'Akun berhasil dibuat');
    }

    public function edit(User $pengguna) { return view('pengguna.form', ['item' => $pengguna]); }

    public function update(Request $r, User $pengguna)
    {
        $d = $r->validate([
            'nama_lengkap' => 'required|max:100',
            'role' => 'required|in:admin,petugas',
        ]);

        if ($pengguna->id === auth()->id() && $d['role'] !== 'admin') {
            return back()->with('warning', 'Anda tidak dapat menurunkan role akun Anda sendiri');
        }

        $pengguna->update($d);
        return redirect()->route('pengguna.index')->with('success', 'Data akun berhasil diubah');
    }

    public function ubahStatus(User $pengguna)
    {
        if ($pengguna->id === auth()->id()) {
            return back()->with('warning', 'Anda tidak dapat menonaktifkan akun sendiri');
        }

        $pengguna->update(['aktif' => !$pengguna->aktif]);
        return back()->with('success', $pengguna->aktif ? 'Akun diaktifkan' : 'Akun dinonaktifkan');
    }

    public function formReset(User $pengguna) { return view('pengguna.reset', ['item' => $pengguna]); }

    public function reset(Request $r, User $pengguna)
    {
        $r->validate([
            'password' => ['required', 'confirmed', Password::min(8)->letters()->numbers()],
        ], ['password.confirmed' => 'Konfirmasi password tidak sama']);

        $pengguna->update(['password' => $r->password]);
        return redirect()->route('pengguna.index')->with('success', 'Password berhasil direset');
    }
}