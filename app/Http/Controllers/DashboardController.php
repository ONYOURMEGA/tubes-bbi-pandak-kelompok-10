<?php

namespace App\Http\Controllers;

use App\Models\Panen;
use App\Models\Pemeliharaan;
use App\Models\Pemijahan;
use App\Models\SeleksiInduk;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    private function perBulan(string $model, int $tahun)
    {
        $hasil = $model::whereYear('tanggal_kegiatan', $tahun)
            ->selectRaw('MONTH(tanggal_kegiatan) as bulan, COUNT(*) as total')
            ->groupBy('bulan')->pluck('total', 'bulan');

        return collect(range(1, 12))->map(fn($b) => (int) ($hasil[$b] ?? 0))->values();
    }

    public function index(Request $r)
    {
        $tahun = (int) $r->get('tahun', now()->year);

        $sumber = [
            'Seleksi Induk' => SeleksiInduk::class,
            'Pemijahan' => Pemijahan::class,
            'Pemeliharaan' => Pemeliharaan::class,
            'Panen' => Panen::class,
        ];

        $kartu = collect($sumber)->map(fn($m) => $m::whereYear('tanggal_kegiatan', $tahun)->count());
        $grafik = collect($sumber)->map(fn($m) => $this->perBulan($m, $tahun));

        $terbaru = collect();
        foreach ($sumber as $nama => $m) {
            $m::with(['jenisIkan', 'pencatat'])->latest()->take(5)->get()->each(fn($x) => $terbaru->push((object) [
                'kegiatan' => $nama,
                'ikan' => $x->jenisIkan->nama_ikan,
                'tanggal' => $x->tanggal_kegiatan,
                'oleh' => $x->pencatat?->nama_lengkap,
                'waktu' => $x->created_at,
            ]));
        }
        $terbaru = $terbaru->sortByDesc('waktu')->take(5);

        return view('dashboard', compact('tahun', 'kartu', 'grafik', 'terbaru'));
    }
}