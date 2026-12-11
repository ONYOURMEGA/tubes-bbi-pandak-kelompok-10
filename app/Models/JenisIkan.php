<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class JenisIkan extends Model
{
    protected $table = 'jenis_ikan';
    protected $guarded = [];
    public function dipakai(): bool
    {
        return SeleksiInduk::where('jenis_ikan_id', $this->id)->exists()
            || Pemijahan::where('jenis_ikan_id', $this->id)->exists()
            || Pemeliharaan::where('jenis_ikan_id', $this->id)->exists()
            || Panen::where('jenis_ikan_id', $this->id)->exists();
    }
}
