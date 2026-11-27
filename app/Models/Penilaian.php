<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Karyawan;

class Penilaian extends Model
{
    protected $table = 'penilaian';

    protected $fillable = [
        'karyawan_id',
        'periode',
        'c1',
        'c2',
        'c3',
        'c4',
        'c5',
    ];

    public function karyawan()
    {
        return $this->belongsTo(Karyawan::class);
    }
}
