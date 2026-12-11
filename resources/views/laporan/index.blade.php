@extends('layouts.admin')

@section('title', 'Laporan Produksi Benih')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="fw-bold mb-1">Laporan Produksi Benih</h4>
        <p class="text-muted mb-0">Rekap kegiatan produksi benih ikan BBI Pandak.</p>
    </div>
</div>

<div class="card border-0 shadow-sm mb-4">
    <div class="card-body">
        <form action="{{ route('laporan.index') }}" method="GET">
            <div class="row g-3 align-items-end">
                <div class="col-md-3">
                    <label class="form-label">Jenis Kegiatan</label>
                    <select name="jenis" class="form-select">
                        <option value="">Semua Kegiatan</option>
                        @foreach(['Seleksi Induk', 'Pemijahan', 'Pemeliharaan', 'Panen'] as $jenis)
                            <option value="{{ $jenis }}" {{ request('jenis') == $jenis ? 'selected' : '' }}>
                                {{ $jenis }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-3">
                    <label class="form-label">Tanggal Awal</label>
                    <input type="date" name="tanggal_awal" class="form-control"
                           value="{{ request('tanggal_awal') }}">
                </div>

                <div class="col-md-3">
                    <label class="form-label">Tanggal Akhir</label>
                    <input type="date" name="tanggal_akhir" class="form-control"
                           value="{{ request('tanggal_akhir') }}">
                </div>

                <div class="col-md-3 d-flex gap-2">
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-search"></i> Filter
                    </button>
                    <a href="{{ route('laporan.index') }}" class="btn btn-outline-secondary">
                        Reset
                    </a>
                </div>
            </div>
        </form>
    </div>
</div>

<div class="d-flex gap-2 mb-3">
    <a href="{{ route('laporan.pdf', request()->query()) }}" class="btn btn-danger">
        <i class="bi bi-file-pdf"></i> Export PDF
    </a>
    <a href="{{ route('laporan.excel', request()->query()) }}" class="btn btn-success">
        <i class="bi bi-file-earmark-excel"></i> Export Excel
    </a>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered table-hover align-middle">
                <thead class="table-light text-center">
                    <tr>
                        <th>No.</th>
                        <th>Tanggal</th>
                        <th>Kegiatan</th>
                        <th>Jenis Ikan</th>
                        <th>Kolam</th>
                        <th>Jumlah</th>
                        <th>Kondisi / Hasil</th>
                        <th>Keterangan</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($data as $index => $item)
                        <tr>
                            <td class="text-center">{{ $index + 1 }}</td>
                            <td>{{ $item['tanggal'] }}</td>
                            <td>{{ $item['kegiatan'] }}</td>
                            <td>{{ $item['jenis_ikan'] }}</td>
                            <td>{{ $item['kolam'] }}</td>
                            <td class="text-end">{{ number_format($item['jumlah']) }}</td>
                            <td>{{ $item['kondisi'] }}</td>
                            <td>{{ $item['keterangan'] }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="text-center text-muted py-4">
                                Belum ada data laporan.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="text-muted small">
            Total data: {{ $data->count() }} kegiatan
        </div>
    </div>
</div>
@endsection
