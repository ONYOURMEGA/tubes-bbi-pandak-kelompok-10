<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SeleksiInduk extends KegiatanProduksi
{
    protected $table = 'seleksi_induk';
    public static array $kolomUrut = ['jumlah_induk', 'kondisi_induk'];
}
