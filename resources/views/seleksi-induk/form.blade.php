@extends('layouts.admin')
@section('title','Seleksi Induk')
@section('content')
<h5>{{ $item->exists ? 'Ubah' : 'Tambah' }} Data Seleksi dan Persiapan Induk</h5>
<form method='POST' class='card card-body' action='{{ $item->exists ? route('seleksi-induk.update', $item) : route('seleksi-induk.store') }}'>
  @csrf
  @if($item->exists) @method('PUT') @endif

  <label class='form-label'>Tanggal Kegiatan</label>
  <input type='date' name='tanggal_kegiatan' max='{{ now()->toDateString() }}' value='{{ old('tanggal_kegiatan', optional($item->tanggal_kegiatan)->format('Y-m-d')) }}' class='form-control mb-1'>
  @error('tanggal_kegiatan')<div class='text-danger small'>{{ $message }}</div>@enderror

  <label class='form-label mt-3'>Jenis Ikan</label>
  <select name='jenis_ikan_id' class='form-select'>
    <option value=''>Pilih Jenis Ikan</option>
    @foreach($ikan as $i)
      <option value='{{ $i->id }}' @selected(old('jenis_ikan_id', $item->jenis_ikan_id) == $i->id)>{{ $i->nama_ikan }}</option>
    @endforeach
  </select>
  @error('jenis_ikan_id')<div class='text-danger small'>{{ $message }}</div>@enderror

  <label class='form-label mt-3'>Jumlah Induk (ekor)</label>
  <input type='number' name='jumlah_induk' value='{{ old('jumlah_induk', $item->jumlah_induk) }}' class='form-control mb-1' placeholder='Contoh: 10'>
  @error('jumlah_induk')<div class='text-danger small'>{{ $message }}</div>@enderror

  <label class='form-label mt-3'>Kondisi Induk</label>
  <select name='kondisi_induk' class='form-select'>
    <option value=''>Pilih Kondisi</option>
    @foreach(['Baik', 'Cukup', 'Kurang'] as $k)
      <option @selected(old('kondisi_induk', $item->kondisi_induk) == $k)>{{ $k }}</option>
    @endforeach
  </select>
  @error('kondisi_induk')<div class='text-danger small'>{{ $message }}</div>@enderror

  <label class='form-label mt-3'>Keterangan</label>
  <textarea name='keterangan' class='form-control' rows='3'>{{ old('keterangan', $item->keterangan) }}</textarea>

  <div class='mt-4 d-flex justify-content-between'>
    <a href='{{ route('seleksi-induk.index') }}' class='btn btn-outline-secondary'>Batal</a>
    <button class='btn btn-primary'>Simpan</button>
  </div>
</form>
@endsection