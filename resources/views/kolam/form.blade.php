@extends('layouts.admin')
@section('title','Kolam')
@section('content')
<h5>{{ $item->exists ? 'Ubah' : 'Tambah' }} Data Kolam</h5>
<form method="POST" class="card card-body" action="{{ $item->exists ? route('kolam.update', $item) : route('kolam.store') }}">
    @csrf
    @if($item->exists) @method('PUT') @endif
    <label class="form-label">Nama Kolam</label>
    <input name="nama_kolam" value="{{ old('nama_kolam', $item->nama_kolam) }}" class="form-control mb-1">
    @error('nama_kolam')<div class="text-danger small">{{ $message }}</div>@enderror
    <label class="form-label mt-3">Jenis Kolam</label>
    <select name="jenis_kolam" class="form-select">
        <option value="">Pilih Jenis Kolam</option>
        @foreach(['Tanah', 'Beton', 'Terpal'] as $j)
        <option @selected(old('jenis_kolam', $item->jenis_kolam) == $j)>{{ $j }}</option>
        @endforeach
    </select>
    @error('jenis_kolam')<div class="text-danger small">{{ $message }}</div>@enderror
    <label class="form-label mt-3">Keterangan</label>
    <textarea name="keterangan" class="form-control" rows="3">{{ old('keterangan', $item->keterangan) }}</textarea>
    <div class="mt-4 d-flex justify-content-between">
        <a href="{{ route('kolam.index') }}" class="btn btn-outline-secondary">Batal</a>
        <button class="btn btn-primary">Simpan</button>
    </div>
</form>
@endsection