<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Kolam extends Model
{
    protected $table = 'kolam';
    protected $guarded = [];
    public function dipakai(): bool
    {
        return Pemeliharaan::where('jenis_ikan_id', $this->id)->exists()
            || Panen::where('jenis_ikan_id', $this->id)->exists();
    }
}
