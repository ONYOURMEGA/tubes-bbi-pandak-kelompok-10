@extends('layouts.admin')
@section('title','Reset Password')
@section('content')
<h5>Reset Password: {{ $item->nama_lengkap }}</h5>
<form method="POST" class="card card-body" action="{{ route('pengguna.reset.simpan', $item) }}">
    @csrf @method('PUT')

    <label class="form-label">Password Baru</label>
    <input type="password" name="password" class="form-control mb-1">
    @error('password')<div class="text-danger small">{{ $message }}</div>@enderror

    <label class="form-label mt-3">Konfirmasi Password Baru</label>
    <input type="password" name="password_confirmation" class="form-control">

    <div class="mt-4 d-flex justify-content-between">
        <a href="{{ route('pengguna.index') }}" class="btn btn-outline-secondary">Batal</a>
        <button class="btn btn-primary">Simpan</button>
    </div>
</form>
@endsection