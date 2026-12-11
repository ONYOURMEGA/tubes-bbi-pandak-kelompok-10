@extends('layouts.admin')
@section('title','Pengguna')
@section('content')
<h5>{{ $item->exists ? 'Ubah' : 'Tambah' }} Akun Pengguna</h5>
<form method="POST" class="card card-body" action="{{ $item->exists ? route('pengguna.update', $item) : route('pengguna.store') }}">
    @csrf
    @if($item->exists) @method('PUT') @endif

    <label class="form-label">Nama Lengkap</label>
    <input name="nama_lengkap" value="{{ old('nama_lengkap', $item->nama_lengkap) }}" class="form-control mb-1">
    @error('nama_lengkap')<div class="text-danger small">{{ $message }}</div>@enderror

    <label class="form-label mt-3">Username</label>
    <input name="username" value="{{ old('username', $item->username) }}" class="form-control mb-1" @disabled($item->exists)>
    @error('username')<div class="text-danger small">{{ $message }}</div>@enderror

    @unless($item->exists)
        <label class="form-label mt-3">Password</label>
        <input type="password" name="password" class="form-control mb-1">
        <div class="form-text">Minimal 8 karakter, mengandung huruf dan angka.</div>
        @error('password')<div class="text-danger small">{{ $message }}</div>@enderror
    @endunless

    <label class="form-label mt-3">Role</label>
    <select name="role" class="form-select">
        <option value="">Pilih Role</option>
        @foreach(['admin' => 'Admin', 'petugas' => 'Petugas'] as $nilai => $label)
        <option value="{{ $nilai }}" @selected(old('role', $item->role) == $nilai)>{{ $label }}</option>
        @endforeach
    </select>
    @error('role')<div class="text-danger small">{{ $message }}</div>@enderror

    <div class="mt-4 d-flex justify-content-between">
        <a href="{{ route('pengguna.index') }}" class="btn btn-outline-secondary">Batal</a>
        <button class="btn btn-primary">Simpan</button>
    </div>
</form>
@endsection