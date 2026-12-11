@extends('layouts.admin')
@section('title', 'Pemijahan')
@section('content')
<h5>{{ $item->exists ? 'Ubah' : 'Tambah' }} Data Pemijahan</h5>
<form method='POST' class='card card-body' action='{{ $item->exists ? route('pemijahan.update', $item) : route('pemijahan.store') }}'>
    @csrf
    @if($item->exists) @method('PUT') @endif

    <label class='form-label'>Tanggal</label>
    <input type='date' name='tanggal_kegiatan' max='{{ now()->toDateString() }}' value='{{ old('tanggal_kegiatan', optional($item->tanggal_kegiatan)->format('Y-m-d')) }}' class='form-control mb-1'>
    @error('tanggal_kegiatan') <div class='text-danger small'>{{ $message }}</div>@enderror

    <label class='form-label mt-3'>Jenis Ikan</label>
    <select name='jenis_ikan_id' class='form-select'>
        <option value=''>Pilih Jenis Ikan</option>
        @foreach($ikan as $i)
        <option value='{{ $i->id }}' @selected(old('jenis_ikan_id', $item->jenis_ikan_id) == $i->id)>{{ $i->nama_ikan }}</option>
        @endforeach
    </select>
    @error('jenis_ikan_id') <div class='text-danger small'>{{ $message }}</div>@enderror

    <label class='form-label mt-3'>Jumlah (induk yang dipijahkan)</label>
    <input type='number' name='jumlah' value='{{ old('jumlah', $item->jumlah) }}' class='form-control mb-1' placeholder='Contoh: 10'>
    @error('jumlah') <div class='text-danger small'>{{ $message }}</div>@enderror

    <label class='form-label mt-3'>Hasil</label>
    <select name='hasil' class='form-select'>
        <option value=''>Pilih Hasil</option>
        @foreach(['Berhasil', 'Tidak Berhasil'] as $h)
        <option value='{{ $h }}' @selected(old('hasil', $item->hasil) == $h)>{{ $h }}</option>
        @endforeach
    </select>
    @error('hasil') <div class='text-danger small'>{{ $message }}</div>@enderror

    <label class='form-label mt-3'>Keterangan</label>
    <textarea name='keterangan' class='form-control' rows='3'>{{ old('keterangan', $item->keterangan) }}</textarea>

    <div class='mt-4 d-flex justify-content-between'>
        <a href='{{ route('pemijahan.index') }}' class='btn btn-outline-secondary'>Batal</a>
        <button class='btn btn-primary'>Simpan</button>
    </div>
</form>
@endsection