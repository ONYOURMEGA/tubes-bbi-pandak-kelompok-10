@extends('layouts.admin')
@section('title','Jenis Ikan')
@section('content')
<div class="d-flex justify-content-between mb-3">
    <h5>Data Jenis Ikan</h5>
    <a href="{{ route('jenis-ikan.create') }}" class="btn btn-primary btn-sm">+ Tambah Data</a>
</div>
<form class="mb-3"><input name="q" value="{{ request('q') }}" class="form-control" placeholder="Cari jenis ikan..."></form>
<table class="table table-bordered bg-white align-middle">
    <tr><th>No</th><th>Nama Jenis Ikan</th><th>Keterangan</th><th>Aksi</th></tr>
    @forelse($data as $d)
    <tr>
        <td>{{ $data->firstItem() + $loop->index }}</td>
        <td>{{ $d->nama_ikan }}</td>
        <td>{{ $d->keterangan ?? '-' }}</td>
        <td>
            <a href="{{ route('jenis-ikan.edit', $d) }}" class="btn btn-sm btn-warning">Ubah</a>
            <form method="POST" action="{{ route('jenis-ikan.destroy', $d) }}" class="d-inline" onsubmit="return confirm('Hapus data ini?')">
                @csrf @method('DELETE')<button class="btn btn-sm btn-danger">Hapus</button>
            </form>
        </td>
    </tr>
    @empty
    <tr><td colspan="4" class="text-center text-muted">Belum ada data</td></tr>
    @endforelse
</table>
{{ $data->links() }}
@endsection