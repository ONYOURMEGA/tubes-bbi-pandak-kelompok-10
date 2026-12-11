<?php

namespace App\Http\Controllers;

use App\Models\JenisIkan;
use App\Models\SeleksiInduk;
use Illuminate\Http\Request;

class SeleksiIndukController extends Controller
{
    private array $nama = [
        'tanggal_kegiatan' => 'tanggal kegiatan',
        'jenis_ikan_id' => 'jenis ikan',
        'jumlah_induk' => 'jumlah induk',
        'kondisi_induk' => 'kondisi induk',
    ];

    private function aturan(): array
    {
        return [
            'tanggal_kegiatan' => 'required|date|before_or_equal:today',
            'jenis_ikan_id' => 'required|exists:jenis_ikan,id',
            'jumlah_induk' => 'required|integer|min:1',
            'kondisi_induk' => 'required|in:Baik,Cukup,Kurang',
            'keterangan' => 'nullable|max:500',
        ];
    }

    private function form(SeleksiInduk $item)
    {
        return view('seleksi-induk.form', [
            'item' => $item,
            'ikan' => JenisIkan::orderBy('nama_ikan')->get(),
        ]);
    }

    public function index(Request $r)
    {
        $data = SeleksiInduk::with(['jenisIkan', 'pencatat'])
            ->cari($r->q)
            ->urutkan($r->urut, $r->arah)
            ->paginate(10)
            ->withQueryString();

        return view('seleksi-induk.index', compact('data'));
    }

    public function create()
    {
        return $this->form(new SeleksiInduk);
    }

    public function edit(SeleksiInduk $seleksi_induk)
    {
        return $this->form($seleksi_induk);
    }

    public function store(Request $r)
    {
        SeleksiInduk::create($r->validate($this->aturan(), [], $this->nama));

        return redirect()->route('seleksi-induk.index')->with('success', 'Data seleksi induk berhasil disimpan');
    }

    public function update(Request $r, SeleksiInduk $seleksi_induk)
    {
        $seleksi_induk->update($r->validate($this->aturan(), [], $this->nama));

        return redirect()->route('seleksi-induk.index')->with('success', 'Data seleksi induk berhasil diubah');
    }

    public function destroy(SeleksiInduk $seleksi_induk)
    {
        $seleksi_induk->delete();

        return back()->with('success', 'Data seleksi induk berhasil dihapus');
    }
}