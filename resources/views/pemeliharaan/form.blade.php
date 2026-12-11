@extends('layouts.admin')

@section('title', $item->exists ? 'Edit Pemeliharaan' : 'Tambah Pemeliharaan')

@section('content')
<div class="container-fluid">
    <h4 class="mb-4">
        {{ $item->exists ? 'Edit Data Pemeliharaan' : 'Tambah Data Pemeliharaan' }}
    </h4>

    <div class="card">
        <div class="card-body">
            <form action="{{ $item->exists
                ? route('pemeliharaan.update', $item)
                : route('pemeliharaan.store') }}" method="POST">

                @csrf
                @if($item->exists)
                    @method('PUT')
                @endif

                <div class="mb-3">
                    <label class="form-label">Tanggal Pemeliharaan</label>
                    <input type="date" name="tanggal_kegiatan"
                        class="form-control @error('tanggal_kegiatan') is-invalid @enderror"
                        value="{{ old('tanggal_kegiatan', $item->tanggal_kegiatan?->format('Y-m-d')) }}"
                        max="{{ date('Y-m-d') }}" required>
                    @error('tanggal_kegiatan')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Jenis Ikan</label>
                    <select name="jenis_ikan_id"
                        class="form-select @error('jenis_ikan_id') is-invalid @enderror" required>
                        <option value="">Pilih Jenis Ikan</option>
                        @foreach($ikan as $i)
                            <option value="{{ $i->id }}"
                                @selected(old('jenis_ikan_id', $item->jenis_ikan_id) == $i->id)>
                                {{ $i->nama_ikan }}
                            </option>
                        @endforeach
                    </select>
                    @error('jenis_ikan_id')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Kolam</label>
                    <select name="kolam_id"
                        class="form-select @error('kolam_id') is-invalid @enderror" required>
                        <option value="">Pilih Kolam</option>
                        @foreach($kolam as $k)
                            <option value="{{ $k->id }}"
                                @selected(old('kolam_id', $item->kolam_id) == $k->id)>
                                {{ $k->nama_kolam }}
                            </option>
                        @endforeach
                    </select>
                    @error('kolam_id')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Jumlah Benih</label>
                    <input type="number" name="jumlah" min="1"
                        class="form-control @error('jumlah') is-invalid @enderror"
                        value="{{ old('jumlah', $item->jumlah) }}" required>
                    @error('jumlah')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Kondisi Benih</label>
                    <select name="kondisi"
                        class="form-select @error('kondisi') is-invalid @enderror" required>
                        <option value="">Pilih Kondisi</option>
                        @foreach(['Baik', 'Cukup', 'Kurang'] as $kondisi)
                            <option value="{{ $kondisi }}"
                                @selected(old('kondisi', $item->kondisi) == $kondisi)>
                                {{ $kondisi }}
                            </option>
                        @endforeach
                    </select>
                    @error('kondisi')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Keterangan</label>
                    <textarea name="keterangan" rows="3" class="form-control">{{ old('keterangan', $item->keterangan) }}</textarea>
                </div>

                <button type="submit" class="btn btn-primary">Simpan</button>
                <a href="{{ route('pemeliharaan.index') }}" class="btn btn-secondary">Kembali</a>
            </form>
        </div>
    </div>
</div>
@endsection
