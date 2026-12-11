@extends('layouts.admin')
@section('title','Dashboard')
@section('content')
<div class="d-flex justify-content-between mb-3">
    <h4>Dashboard</h4>
    <form>
        <select name="tahun" class="form-select form-select-sm" onchange="this.form.submit()">
            @foreach(range(now()->year, now()->year - 4) as $th)
            <option value="{{ $th }}" @selected($th == $tahun)>{{ $th }}</option>
            @endforeach
        </select>
    </form>
</div>

<div class="row g-3 mb-4">
    @foreach($kartu as $nama => $jml)
    <div class="col-md-3">
        <div class="card card-body">
            <div class="text-muted">{{ $nama }}</div>
            <div class="fs-5 fw-semibold">{{ $jml }} kegiatan</div>
        </div>
    </div>
    @endforeach
</div>

<div class="row g-3">
    <div class="col-lg-8">
        <div class="card card-body">
            <h6>Grafik Produksi Benih ({{ $tahun }})</h6>
            <canvas id="grafik" height="110"></canvas>
        </div>
    </div>
    <div class="col-lg-4">
        <div class="card card-body">
            <h6>Kegiatan Terbaru</h6>
            @forelse($terbaru as $t)
            <div class="border-bottom py-2 small">
                <strong>{{ $t->kegiatan }}</strong> - {{ $t->ikan }}<br>
                <span class="text-muted">{{ $t->tanggal->format('d-m-Y') }}, oleh {{ $t->oleh ?? '-' }}</span>
            </div>
            @empty
            <div class="text-muted">Belum ada kegiatan</div>
            @endforelse
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.3/dist/chart.umd.min.js"></script>
<script>
    const warna = ['#475f7a', '#7c93ab', '#a9b8c8', '#d0d9e2'];
    const g = @json($grafik);
    new Chart(document.getElementById('grafik'), {
        type: 'bar',
        data: {
            labels: ['Jan','Feb','Mar','Apr','Mei','Jun','Jul','Agu','Sep','Okt','Nov','Des'],
            datasets: Object.keys(g).map((k, i) => ({ label: k, data: g[k], backgroundColor: warna[i] }))
        }
    });
</script>
@endpush