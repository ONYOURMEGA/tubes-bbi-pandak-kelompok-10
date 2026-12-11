<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pemijahan extends KegiatanProduksi
{
    protected $table = 'pemijahan';
    public static array $kolomUrut = ['jumlah', 'hasil'];
}
