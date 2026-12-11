<?php

namespace App\Http\Controllers;

use App\Models\JenisIkan;
use App\Models\Pemijahan;
use Illuminate\Http\Request;

class PemijahanController extends Controller
{
    private array $nama = [
        'tanggal_kegiatan' => 'tanggal kegiatan',
        'jenis_ikan_id' => 'jenis ikan',
        'jumlah' => 'jumlah induk yang dipijahkan',
        'hasil' => 'hasil',
    ];

    private function aturan(): array
    {
        return [
            'tanggal_kegiatan' => 'required|date|before_or_equal:today',
            'jenis_ikan_id' => 'required|exists:jenis_ikan,id',
            'jumlah' => 'required|integer|min:1',
            'hasil' => 'required|in:Berhasil,Tidak Berhasil',
            'keterangan' => 'nullable|max:500',
        ];
    }

    private function form(Pemijahan $item)
    {
        return view('pemijahan.form', [
            'item' => $item,
            'ikan' => JenisIkan::orderBy('nama_ikan')->get(),
        ]);
    }

    public function index(Request $r)
    {
        $data = Pemijahan::with(['jenisIkan', 'pencatat'])
            ->cari($r->q)
            ->urutkan($r->urut, $r->arah)
            ->paginate(10)
            ->withQueryString();

        return view('pemijahan.index', compact('data'));
    }

    public function create()
    {
        return $this->form(new Pemijahan);
    }

    public function edit(Pemijahan $pemijahan)
    {
        return $this->form($pemijahan);
    }

    public function store(Request $r)
    {
        Pemijahan::create($r->validate($this->aturan(), [], $this->nama));

        return redirect()->route('pemijahan.index')->with('success', 'Data pemijahan berhasil disimpan');
    }

    public function update(Request $r, Pemijahan $pemijahan)
    {
        $pemijahan->update($r->validate($this->aturan(), [], $this->nama));

        return redirect()->route('pemijahan.index')->with('success', 'Data pemijahan berhasil diubah');
    }

    public function destroy(Pemijahan $pemijahan)
    {
        $pemijahan->delete();

        return back()->with('success', 'Data pemijahan berhasil dihapus');
    }
}