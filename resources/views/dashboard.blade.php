@extends('layouts.admin')
@section('title','Dashboard')
@section('content')
<style>
    .dash { color: #3d3630; }
    .dash h4, .dash h6 { font-weight: 600; }
    .dash h4 { border-left: 4px solid #FF933E; padding-left: .75rem; }
    .dash h6 { margin-bottom: 1rem; }
    .dash .card { border: 1px solid #eee8e0; border-radius: 10px; box-shadow: none; }
    .dash .stat { border-top: 3px solid #FFCB56; }
    .dash .redup { color: #8c837a; }
    .dash .angka { font-size: 1.5rem; font-weight: 600; }
    .dash .form-select:focus { border-color: #FF933E; box-shadow: 0 0 0 .2rem #FFE9A9; }
    .dash .grafik-wrap { position: relative; height: 300px; }
    .dash .daftar { max-height: 300px; overflow-y: auto; }
    .dash .item { border-bottom: 1px solid #f2eee8; }
    .dash .item:last-child { border-bottom: 0; }
</style>

<div class="dash">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h4 class="mb-0">Dashboard</h4>
        <form>
            <select name="tahun" class="form-select form-select-sm" aria-label="Pilih tahun" onchange="this.form.submit()">
                @foreach(range(now()->year, now()->year - 4) as $th)
                <option value="{{ $th }}" @selected($th == $tahun)>{{ $th }}</option>
                @endforeach
            </select>
        </form>
    </div>

    <div class="row g-3 mb-3">
        @foreach($kartu as $nama => $jml)
        <div class="col-sm-6 col-lg-3">
            <div class="card card-body stat h-100">
                <div class="small redup">{{ $nama }}</div>
                <div><span class="angka">{{ $jml }}</span> <span class="small redup">kegiatan</span></div>
            </div>
        </div>
        @endforeach
    </div>

    <div class="row g-3">
        <div class="col-lg-8">
            <div class="card card-body h-100">
                <h6>Grafik Produksi Benih ({{ $tahun }})</h6>
                <div class="grafik-wrap">
                    <canvas id="grafik"></canvas>
                </div>
            </div>
        </div>
        <div class="col-lg-4">
            <div class="card card-body h-100">
                <h6>Kegiatan Terbaru</h6>
                <div class="daftar">
                    @forelse($terbaru as $t)
                    <div class="item py-2 small">
                        <strong>{{ $t->kegiatan }}</strong> - {{ $t->ikan }}<br>
                        <span class="redup">{{ $t->tanggal->format('d-m-Y') }}, oleh {{ $t->oleh ?? '-' }}</span>
                    </div>
                    @empty
                    <div class="redup">Belum ada kegiatan</div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.3/dist/chart.umd.min.js"></script>
<script>
    const warna = ['#FF933E', '#FFCB56', '#FFE9A9', '#C2621A'];
    const g = @json($grafik);
    new Chart(document.getElementById('grafik'), {
        type: 'bar',
        data: {
            labels: ['Jan','Feb','Mar','Apr','Mei','Jun','Jul','Agu','Sep','Okt','Nov','Des'],
            datasets: Object.keys(g).map((k, i) => ({
                label: k,
                data: g[k],
                backgroundColor: warna[i % warna.length],
                borderRadius: 3
            }))
        },
        options: {
            maintainAspectRatio: false,
            plugins: {
                legend: { position: 'bottom', labels: { boxWidth: 12 } }
            },
            scales: {
                x: { grid: { display: false } },
                y: { beginAtZero: true, grid: { color: '#f2eee8' }, ticks: { precision: 0 } }
            }
        }
    });
</script>
@endpush
