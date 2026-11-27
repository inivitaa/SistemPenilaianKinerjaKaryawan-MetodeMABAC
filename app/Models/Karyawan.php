<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use App\Models\Penilaian;

class Karyawan extends Model
{
    protected $table = 'karyawan';

    protected $fillable = [
        'nama_karyawan',
        'alamat',
        'nomor_hp',
    ];
public function penilaian(): HasMany
{
    return $this->hasMany(Penilaian::class);
}
}
