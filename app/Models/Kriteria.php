<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Kriteria extends Model
{
    protected $table = 'kriteria';

    protected $fillable = [
        'kode',
        'nama_kriteria',
        'bobot',
        'jenis',
    ];
    
public function skalaPenilaian()
{
    return $this->hasMany(SkalaPenilaian::class)->orderBy('nilai');
}

}
