<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Ahps extends Model
{
   use HasFactory;

    protected $table = 'ahps';
    protected $fillable = [
        'tahun',
        'komoditas_id',
        'luas_lahan',
        'alokasi_urea',
        'distribusi_urea',
        'alokasi_npk',
        'distribusi_npk',
        'bobot_luas_lahan',
        'bobot_alokasi_urea',
        'bobot_distribusi_urea',
        'bobot_alokasi_npk',
        'bobot_distribusi_npk',
        'total',
    ];

    public function komoditas()
    {
        return $this->belongsTo(Komoditas::class, 'komoditas_id');
    }

    public function topsis()
    {
        return $this->hasMany(Topsis::class, 'ahp_id');
    }
}
