@extends('layouts.admin')
@section('title','Kolam')
@section('content')
<div class="d-flex justify-content-between mb-3">
    <h5>Data Kolam</h5>
    <a href="{{ route('kolam.create') }}" class="btn btn-primary btn-sm">+ Tambah Data</a>
</div>
<form class="mb-3"><input name="q" value="{{ request('q') }}" class="form-control" placeholder="Cari kolam..."></form>
<table class="table table-bordered bg-white align-middle">
    <tr><th>No</th><th>Nama Kolam</th><th>Jenis Kolam</th><th>Keterangan</th><th>Aksi</th></tr>
    @forelse($data as $d)
    <tr>
        <td>{{ $data->firstItem() + $loop->index }}</td>
        <td>{{ $d->nama_kolam }}</td>
        <td>{{ $d->jenis_kolam ?? '-' }}</td>
        <td>{{ $d->keterangan ?? '-' }}</td>
        <td>
            <a href="{{ route('kolam.edit', $d) }}" class="btn btn-sm btn-warning">Ubah</a>
            <form method="POST" action="{{ route('kolam.destroy', $d) }}" class="d-inline" onsubmit="return confirm('Hapus data ini?')">
                @csrf @method('DELETE')<button class="btn btn-sm btn-danger">Hapus</button>
            </form>
        </td>
    </tr>
    @empty
    <tr><td colspan="5" class="text-center text-muted">Belum ada data</td></tr>
    @endforelse
</table>
{{ $data->links() }}
@endsection