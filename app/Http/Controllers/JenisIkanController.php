<?php

namespace App\Http\Controllers;

use App\Models\JenisIkan;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class JenisIkanController extends Controller
{
    public function index(Request $r)
    {
        $data = JenisIkan::when($r->q, fn($q, $s) => $q->where('nama_ikan', 'like', '%'.$s.'%'))
            ->orderBy('nama_ikan')->paginate(10)->withQueryString();
        return view('jenis-ikan.index', compact('data'));
    }

    public function create() { return view('jenis-ikan.form', ['item' => new JenisIkan]); }

    public function store(Request $r)
    {
        JenisIkan::create($this->validasi($r));
        return redirect()->route('jenis-ikan.index')->with('success', 'Data berhasil disimpan');
    }

    public function edit(JenisIkan $jenis_ikan) { return view('jenis-ikan.form', ['item' => $jenis_ikan]); }

    public function update(Request $r, JenisIkan $jenis_ikan)
    {
        $jenis_ikan->update($this->validasi($r, $jenis_ikan->id));
        return redirect()->route('jenis-ikan.index')->with('success', 'Data berhasil diubah');
    }

    public function destroy(JenisIkan $jenis_ikan)
    {
        if ($jenis_ikan->dipakai()) {
            return back()->with('warning', 'Jenis ikan tidak bisa dihapus karena sudah dipakai pada data kegiatan');
        }
        $jenis_ikan->delete();
        return back()->with('success', 'Data berhasil dihapus');
    }

    private function validasi(Request $r, $id = null): array
    {
        return $r->validate([
            'nama_ikan' => ['required', 'max:100', Rule::unique('jenis_ikan', 'nama_ikan')->ignore($id)],
            'keterangan' => 'nullable',
        ], [
            'nama_ikan.required' => 'Nama jenis ikan wajib diisi',
            'nama_ikan.unique' => 'Nama jenis ikan sudah terdaftar',
        ]);
    }
}