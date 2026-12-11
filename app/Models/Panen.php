<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Panen extends KegiatanProduksi
{
    protected $table = 'panen';
    public static array $kolomUrut = ['jumlah'];
    public function kolam() {
        return
        $this->belongsTo(Kolam::class);
    }
}
