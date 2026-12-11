<?php

namespace App\Http\Controllers;

use App\Models\Pemeliharaan;
use App\Models\JenisIkan;
use App\Models\Kolam;
use Illuminate\Http\Request;

class PemeliharaanController extends Controller
{
    public function index(Request $request)
    {
        $data = Pemeliharaan::with([
            'jenisIkan',
            'kolam',
            'pencatat'
        ])
            ->cari($request->cari)
            ->urutkan(
                $request->urut ?? 'tanggal_kegiatan',
                $request->arah ?? 'desc'
            )
            ->paginate(10)
            ->withQueryString();

        return view('pemeliharaan.index', compact('data'));
    }

    public function create()
    {
        return $this->form(new Pemeliharaan());
    }

    public function store(Request $request)
    {
        $valid = $request->validate([
            'tanggal_kegiatan' => 'required|date|before_or_equal:today',
            'jenis_ikan_id' => 'required|exists:jenis_ikan,id',
            'kolam_id' => 'required|exists:kolam,id',
            'jumlah' => 'required|integer|min:1',
            'kondisi' => 'required|in:Baik,Cukup,Kurang',
            'keterangan' => 'nullable|string',
        ]);

        Pemeliharaan::create($valid);

        return redirect()
            ->route('pemeliharaan.index')
            ->with('success', 'Data pemeliharaan berhasil ditambahkan.');
    }

    public function edit(Pemeliharaan $pemeliharaan)
    {
        return $this->form($pemeliharaan);
    }

    public function update(Request $request, Pemeliharaan $pemeliharaan)
    {
        $valid = $request->validate([
            'tanggal_kegiatan' => 'required|date|before_or_equal:today',
            'jenis_ikan_id' => 'required|exists:jenis_ikan,id',
            'kolam_id' => 'required|exists:kolam,id',
            'jumlah' => 'required|integer|min:1',
            'kondisi' => 'required|in:Baik,Cukup,Kurang',
            'keterangan' => 'nullable|string',
        ]);

        $pemeliharaan->update($valid);

        return redirect()
            ->route('pemeliharaan.index')
            ->with('success', 'Data pemeliharaan berhasil diperbarui.');
    }

    public function destroy(Pemeliharaan $pemeliharaan)
    {
        $pemeliharaan->delete();

        return redirect()
            ->route('pemeliharaan.index')
            ->with('success', 'Data pemeliharaan berhasil dihapus.');
    }

    private function form(Pemeliharaan $item)
    {
        return view('pemeliharaan.form', [
            'item' => $item,
            'ikan' => JenisIkan::orderBy('nama_ikan')->get(),
            'kolam' => Kolam::orderBy('nama_kolam')->get(),
        ]);
    }
}
