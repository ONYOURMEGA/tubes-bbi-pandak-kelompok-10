@extends('layouts.admin')
@section('title','Jenis Ikan')
@section('content')
<h5>{{ $item->exists ? 'Ubah' : 'Tambah' }} Data Jenis Ikan</h5>
<form method="POST" class="card card-body" action="{{ $item->exists ? route('jenis-ikan.update', $item) : route('jenis-ikan.store') }}">
    @csrf
    @if($item->exists) @method('PUT') @endif
    <label class="form-label">Nama Jenis Ikan</label>
    <input name="nama_ikan" value="{{ old('nama_ikan', $item->nama_ikan) }}" class="form-control mb-1">
    @error('nama_ikan')<div class="text-danger small">{{ $message }}</div>@enderror
    <label class="form-label mt-3">Keterangan</label>
    <textarea name="keterangan" class="form-control" rows="3">{{ old('keterangan', $item->keterangan) }}</textarea>
    <div class="mt-4 d-flex justify-content-between">
        <a href="{{ route('jenis-ikan.index') }}" class="btn btn-outline-secondary">Batal</a>
        <button class="btn btn-primary">Simpan</button>
    </div>
</form>
@endsection