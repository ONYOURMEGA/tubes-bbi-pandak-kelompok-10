@extends('layouts.admin')

@section('title', 'Pengaturan Akun')

@section('content')
    @php
        $tab = ($errors->hasBag('password') || session('tab') === 'password') ? 'password' : 'profil';
    @endphp

    <h5 class="mb-3">Pengaturan Akun</h5>

    <ul class="nav nav-tabs mb-3">
        <li class="nav-item">
            <button type="button" class="nav-link {{ $tab === 'profil' ? 'active' : '' }}" data-bs-toggle="tab" data-bs-target="#tab-profil">
                Profil
            </button>
        </li>
        <li class="nav-item">
            <button type="button" class="nav-link {{ $tab === 'password' ? 'active' : '' }}" data-bs-toggle="tab" data-bs-target="#tab-password">
                Ubah Password
            </button>
        </li>
    </ul>

    <div class="tab-content">
        <div class="tab-pane {{ $tab === 'profil' ? 'show active' : '' }}" id="tab-profil">
            <form method="POST" action="{{ route('akun.profil') }}" class="card card-body">
                @csrf
                @method('PUT')

                <label class="form-label">Nama Lengkap</label>
                <input name="nama_lengkap" value="{{ old('nama_lengkap', $user->nama_lengkap) }}" class="form-control mb-1">
                @error('nama_lengkap')
                    <div class="text-danger small">{{ $message }}</div>
                @enderror

                <label class="form-label mt-3">Username</label>
                <input value="{{ $user->username }}" class="form-control" disabled>

                <label class="form-label mt-3">Role</label>
                <input value="{{ $user->role }}" class="form-control" disabled>

                <div class="mt-4 text-end">
                    <button class="btn btn-primary">Simpan</button>
                </div>
            </form>
        </div>

        <div class="tab-pane {{ $tab === 'password' ? 'show active' : '' }}" id="tab-password">
            <form method="POST" action="{{ route('akun.password') }}" class="card card-body">
                @csrf
                @method('PUT')

                <label class="form-label">Password Lama</label>
                <input type="password" name="password_lama" class="form-control mb-1">
                @error('password_lama', 'password')
                    <div class="text-danger small">{{ $message }}</div>
                @enderror

                <label class="form-label mt-3">Password Baru</label>
                <input type="password" name="password" class="form-control mb-1">
                @error('password', 'password')
                    <div class="text-danger small">{{ $message }}</div>
                @enderror

                <label class="form-label mt-3">Konfirmasi Password Baru</label>
                <input type="password" name="password_confirmation" class="form-control">

                <div class="mt-4 text-end">
                    <button class="btn btn-primary">Simpan</button>
                </div>
            </form>
        </div>
    </div>
@endsection