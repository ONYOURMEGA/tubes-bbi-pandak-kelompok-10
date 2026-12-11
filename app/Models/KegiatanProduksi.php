<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

abstract class KegiatanProduksi extends Model
{
    protected $guarded = [];

    protected $casts = [
        'tanggal_kegiatan' => 'date',
    ];

    public static array $kolomUrut = [];

    protected static function booted(): void
    {
        static::creating(fn ($m) => $m->created_by ??= auth()->id());
        static::saving(fn ($m) => $m->updated_by = auth()->id());
    }

    public function jenisIkan()
    {
        return $this->belongsTo(JenisIkan::class);
    }

    public function pencatat()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function scopeCari($q, $kata)
    {
        return $kata
            ? $q->whereHas('jenisIkan', fn ($j) => $j->where('nama_ikan', 'like', '%' . $kata . '%'))
            : $q;
    }

    public function scopeUrutkan($q, $kolom, $arah)
    {
        $boleh = array_merge(['tanggal_kegiatan'], static::$kolomUrut);
        $kolom = in_array($kolom, $boleh) ? $kolom : 'tanggal_kegiatan';

        return $q->orderBy($kolom, $arah === 'asc' ? 'asc' : 'desc');
    }
}