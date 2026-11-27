<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SkalaPenilaian extends Model
{
    protected $table = 'skala_penilaian';

    protected $fillable = [
        'kriteria_id',
        'nilai',
        'deskripsi',
    ];

    public function kriteria()
    {
        return $this->belongsTo(Kriteria::class);
    }
}
