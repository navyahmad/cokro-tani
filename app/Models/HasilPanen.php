<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class HasilPanen extends Model
{
    use HasFactory;

    protected $table = 'hasil_panens';
    protected $fillable = [
        'wilayah_id',
        'komoditas_id',
        'tahun',
        'luas_lahan',
        'hasil_panen'
    ];

    // Relasi ke wilayah
    public function wilayah()
    {
        return $this->belongsTo(Wilayah::class, 'wilayah_id');
    }

    // Relasi ke komoditas
    public function komoditas()
    {
        return $this->belongsTo(Komoditas::class, 'komoditas_id');
    }
     public function distribusiPupuk()
    {
        return $this->hasOne(DistribusiPupuk::class, 'wilayah_id', 'wilayah_id')
                    ->where('komoditas_id', $this->komoditas_id)
                    ->where('tahun', $this->tahun);
    }
}
