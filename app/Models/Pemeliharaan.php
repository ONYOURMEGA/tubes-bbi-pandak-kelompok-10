<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pemeliharaan extends KegiatanProduksi
{
    protected $table = 'pemeliharaan';
    public static array $kolomUrut = ['jumlah', 'kondisi'];
    public function kolam() {
        return 
        $this->belongsTO(Kolam::class);
    }
}
