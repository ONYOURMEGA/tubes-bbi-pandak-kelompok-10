<?php

namespace App\Http\Controllers;

use App\Models\Panen;
use App\Models\JenisIkan;
use App\Models\Kolam;
use Illuminate\Http\Request;

class PanenController extends Controller
{
    public function index(Request $request)
    {
        $data = Panen::with([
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

        return view('panen.index', compact('data'));
    }

    public function create()
    {
        return $this->form(new Panen());
    }

    public function store(Request $request)
    {
        $valid = $request->validate([
            'tanggal_kegiatan' => 'required|date|before_or_equal:today',
            'jenis_ikan_id' => 'required|exists:jenis_ikan,id',
            'kolam_id' => 'required|exists:kolam,id',
            'jumlah' => 'required|integer|min:1',
            'keterangan' => 'nullable|string',
        ]);

        Panen::create($valid);

        return redirect()
            ->route('panen.index')
            ->with('success', 'Data panen berhasil ditambahkan.');
    }

    public function edit(Panen $panen)
    {
        return $this->form($panen);
    }

    public function update(Request $request, Panen $panen)
    {
        $valid = $request->validate([
            'tanggal_kegiatan' => 'required|date|before_or_equal:today',
            'jenis_ikan_id' => 'required|exists:jenis_ikan,id',
            'kolam_id' => 'required|exists:kolam,id',
            'jumlah' => 'required|integer|min:1',
            'keterangan' => 'nullable|string',
        ]);

        $panen->update($valid);

        return redirect()
            ->route('panen.index')
            ->with('success', 'Data panen berhasil diperbarui.');
    }

    public function destroy(Panen $panen)
    {
        $panen->delete();

        return redirect()
            ->route('panen.index')
            ->with('success', 'Data panen berhasil dihapus.');
    }

    private function form(Panen $item)
    {
        return view('panen.form', [
            'item' => $item,
            'ikan' => JenisIkan::orderBy('nama_ikan')->get(),
            'kolam' => Kolam::orderBy('nama_kolam')->get(),
        ]);
    }
}
