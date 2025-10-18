<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Wilayah extends Model
{
   use HasFactory;

    protected $table = 'wilayah';
    protected $fillable = [
        'nama_kabupaten',
        'latitude',
        'longitude',
    ];
    public function distribusiPupuk()
    {
        return $this->hasMany(DistribusiPupuk::class);
    }
    // Relasi ke komoditas
    public function komoditas()
    {
        return $this->belongsTo(Komoditas::class, 'komoditas_id');
    }

    // Relasi ke hasil panen
    public function hasilPanen()
    {
        return $this->hasMany(HasilPanen::class, 'wilayah_id');
    }

    // Relasi ke alokasi pupuk
    public function alokasiPupuk()
    {
        return $this->hasMany(AlokasiPupuk::class, 'wilayah_id');
    }

    // Relasi ke user (petani/admin daerah)
    public function users()
    {
        return $this->hasMany(User::class, 'wilayah_id');
    }

    // Relasi ke TOPSIS
    public function topsis()
    {
        return $this->hasMany(Topsis::class, 'wilayah_id');
    }

    
}
