<?php

namespace App\Http\Controllers;

use App\Models\Kolam;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class KolamController extends Controller
{
    public function index(Request $r)
    {
        $data = Kolam::when($r->q, fn($q, $s) => $q->where('nama_kolam', 'like', '%'.$s.'%'))
            ->orderBy('nama_kolam')->paginate(10)->withQueryString();
        return view('kolam.index', compact('data'));
    }

    public function create() { return view('kolam.form', ['item' => new Kolam]); }

    public function store(Request $r)
    {
        Kolam::create($this->validasi($r));
        return redirect()->route('kolam.index')->with('success', 'Data berhasil disimpan');
    }

    public function edit(Kolam $kolam) { return view('kolam.form', ['item' => $kolam]); }

    public function update(Request $r, Kolam $kolam)
    {
        $kolam->update($this->validasi($r, $kolam->id));
        return redirect()->route('kolam.index')->with('success', 'Data berhasil diubah');
    }

    public function destroy(Kolam $kolam)
    {
        if ($kolam->dipakai()) {
            return back()->with('warning', 'Kolam tidak bisa dihapus karena sudah dipakai pada data kegiatan');
        }
        $kolam->delete();
        return back()->with('success', 'Data berhasil dihapus');
    }

    private function validasi(Request $r, $id = null): array
    {
        return $r->validate([
            'nama_kolam' => ['required', 'max:100', Rule::unique('kolam', 'nama_kolam')->ignore($id)],
            'jenis_kolam' => 'nullable|in:Tanah,Beton,Terpal',
            'keterangan' => 'nullable',
        ], [
            'nama_kolam.required' => 'Nama kolam wajib diisi',
            'nama_kolam.unique' => 'Nama kolam sudah terdaftar',
        ]);
    }
}