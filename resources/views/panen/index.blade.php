@extends('layouts.admin')

@section('title', 'Data Panen')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h4>Data Panen Benih</h4>
        <a href="{{ route('panen.create') }}" class="btn btn-primary">
            + Tambah Panen
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="card">
        <div class="card-body">
            <form method="GET" action="{{ route('panen.index') }}" class="row g-2 mb-3">
                <div class="col-md-5">
                    <input type="text" name="cari" class="form-control"
                        placeholder="Cari berdasarkan nama ikan..."
                        value="{{ request('cari') }}">
                </div>
                <div class="col-md-auto">
                    <button class="btn btn-primary">Cari</button>
                    <a href="{{ route('panen.index') }}" class="btn btn-secondary">Reset</a>
                </div>
            </form>

            <div class="table-responsive">
                <table class="table table-bordered table-striped align-middle">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Tanggal</th>
                            <th>Jenis Ikan</th>
                            <th>Kolam</th>
                            <th>Jumlah</th>
                            <th>Dicatat Oleh</th>
                            <th>Waktu Input</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($data as $item)
                            <tr>
                                <td>{{ $data->firstItem() + $loop->index }}</td>
                                <td>{{ $item->tanggal_kegiatan->format('d-m-Y') }}</td>
                                <td>{{ $item->jenisIkan?->nama_ikan ?? '-' }}</td>
                                <td>{{ $item->kolam?->nama_kolam ?? '-' }}</td>
                                <td>{{ number_format($item->jumlah, 0, ',', '.') }}</td>
                                <td>{{ $item->pencatat?->nama_lengkap ?? '-' }}</td>
                                <td>{{ $item->created_at?->format('d-m-Y H:i') }}</td>
                                <td>
                                    <a href="{{ route('panen.edit', $item) }}"
                                        class="btn btn-sm btn-warning">Edit</a>

                                    <form action="{{ route('panen.destroy', $item) }}"
                                        method="POST" class="d-inline"
                                        onsubmit="return confirm('Yakin ingin menghapus data ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button class="btn btn-sm btn-danger">Hapus</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="text-center">
                                    Belum ada data panen.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{ $data->links() }}
        </div>
    </div>
</div>
@endsection
