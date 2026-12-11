@extends('layouts.admin')
@section('title','Pengguna')
@section('content')
<div class="d-flex justify-content-between mb-3">
    <h5>Data Pengguna</h5>
    <a href="{{ route('pengguna.create') }}" class="btn btn-primary btn-sm">+ Tambah Akun</a>
</div>
<form class="mb-3"><input name="q" value="{{ request('q') }}" class="form-control" placeholder="Cari nama atau username..."></form>
<table class="table table-bordered bg-white align-middle">
    <tr><th>No</th><th>Nama Lengkap</th><th>Username</th><th>Role</th><th>Status</th><th>Aksi</th></tr>
    @forelse($data as $d)
    <tr>
        <td>{{ $data->firstItem() + $loop->index }}</td>
        <td>{{ $d->nama_lengkap }}</td>
        <td>{{ $d->username }}</td>
        <td>{{ ucfirst($d->role) }}</td>
        <td>
            @if($d->aktif)
                <span class="badge text-bg-success">Aktif</span>
            @else
                <span class="badge text-bg-secondary">Nonaktif</span>
            @endif
        </td>
        <td>
            <a href="{{ route('pengguna.edit', $d) }}" class="btn btn-sm btn-warning">Ubah</a>
            <a href="{{ route('pengguna.reset', $d) }}" class="btn btn-sm btn-info">Reset Password</a>
            <form method="POST" action="{{ route('pengguna.status', $d) }}" class="d-inline">
                @csrf @method('PATCH')
                <button class="btn btn-sm {{ $d->aktif ? 'btn-outline-danger' : 'btn-outline-success' }}">{{ $d->aktif ? 'Nonaktifkan' : 'Aktifkan' }}</button>
            </form>
        </td>
    </tr>
    @empty
    <tr><td colspan="6" class="text-center text-muted">Belum ada data</td></tr>
    @endforelse
</table>
{{ $data->links() }}
@endsection