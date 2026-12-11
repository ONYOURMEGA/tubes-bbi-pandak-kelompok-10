@extends('layouts.admin')
@section('title', 'Pemijahan')
@section('content')
<div class='d-flex justify-content-between mb-3'>
    <h5>Data Pemijahan</h5>
    <a href='{{ route('pemijahan.create') }}' class='btn btn-primary btn-sm'>+ Tambah Data</a>
</div>
<form class='mb-3'>
    <input name='q' value='{{ request('q') }}' class='form-control' placeholder='Cari berdasarkan jenis ikan...'>
</form>
<table class='table table-bordered bg-white align-middle'>
    <tr>
        <th>No</th>
        <x-th-urut kolom='tanggal_kegiatan' label='Tanggal'/>
        <th>Jenis Ikan</th>
        <x-th-urut kolom='jumlah' label='Jumlah'/>
        <x-th-urut kolom='hasil' label='Hasil'/>
        <th>Dicatat Oleh</th>
        <th>Waktu Input</th>
        <th>Aksi</th>
    </tr>
    @forelse($data as $d)
    <tr>
        <td>{{ $data->firstItem() + $loop->index }}</td>
        <td>{{ $d->tanggal_kegiatan->format('d-m-Y') }}</td>
        <td>{{ $d->jenisIkan->nama_ikan }}</td>
        <td>{{ $d->jumlah }} ekor</td>
        <td>
            <span class='{{ $d->hasil == 'Berhasil' ? 'text-success' : 'text-danger' }}'>{{ $d->hasil }}</span>
        </td>
        <td>{{ $d->pencatat->nama_lengkap ?? '-' }}</td>
        <td>{{ $d->created_at->format('d-m-Y H:i') }}</td>
        <td>
            <a href='{{ route('pemijahan.edit', $d) }}' class='btn btn-sm btn-warning'>Ubah</a>
            <form method='POST' action='{{ route('pemijahan.destroy', $d) }}' class='d-inline' onsubmit='return confirm(`Hapus data ini?`)'>
                @csrf @method('DELETE')
                <button class='btn btn-sm btn-danger'>Hapus</button>
            </form>
        </td>
    </tr>
    @empty
    <tr><td colspan='8' class='text-center text-muted'>Belum ada data</td></tr>
    @endforelse
</table>
{{ $data->links() }}
@endsection