<?php

namespace App\Http\Controllers;

use App\Models\SeleksiInduk;
use App\Models\Pemijahan;
use App\Models\Pemeliharaan;
use App\Models\Panen;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\LaporanExport;

class LaporanController extends Controller
{
    public function index(Request $request)
    {
        $data = $this->ambilData($request);

        return view('laporan.index', compact('data'));
    }

    public function pdf(Request $request)
    {
        $data = $this->ambilData($request);

        $pdf = Pdf::loadView('laporan.pdf', compact('data'));

        return $pdf->download('laporan-produksi-benih.pdf');
    }

    public function excel(Request $request)
    {
        $data = $this->ambilData($request);

        return Excel::download(
            new LaporanExport($data),
            'laporan-produksi-benih.xlsx'
        );
    }

    private function ambilData(Request $request)
    {
        $jenis = $request->jenis;
        $tanggalAwal = $request->tanggal_awal;
        $tanggalAkhir = $request->tanggal_akhir;

        $laporan = collect();

        $model = [
            'Seleksi Induk' => SeleksiInduk::with('jenisIkan'),
            'Pemijahan' => Pemijahan::with('jenisIkan'),
            'Pemeliharaan' => Pemeliharaan::with(['jenisIkan', 'kolam']),
            'Panen' => Panen::with(['jenisIkan', 'kolam']),
        ];

        foreach ($model as $namaKegiatan => $query) {
            if ($jenis && $jenis !== $namaKegiatan) {
                continue;
            }

            if ($tanggalAwal) {
                $query->whereDate('tanggal_kegiatan', '>=', $tanggalAwal);
            }

            if ($tanggalAkhir) {
                $query->whereDate('tanggal_kegiatan', '<=', $tanggalAkhir);
            }

            foreach ($query->get() as $item) {
                $jumlah = $item->jumlah ?? $item->jumlah_induk ?? 0;

                $kondisi = $item->kondisi
                    ?? $item->kondisi_induk
                    ?? $item->hasil
                    ?? '-';

                $laporan->push([
                    '_tanggal_sort' => $item->tanggal_kegiatan?->format('Y-m-d'),
                    'tanggal' => $item->tanggal_kegiatan?->format('d-m-Y'),
                    'kegiatan' => $namaKegiatan,
                    'jenis_ikan' => $item->jenisIkan?->nama_ikan ?? '-',
                    'kolam' => $item->kolam?->nama_kolam ?? '-',
                    'jumlah' => $jumlah,
                    'kondisi' => $kondisi,
                    'keterangan' => $item->keterangan ?? '-',
                ]);
            }
        }

        return $laporan->sortBy('_tanggal_sort')
            ->map(function ($item) {
                unset($item['_tanggal_sort']);
                return $item;
            })
            ->values();
    }
}
