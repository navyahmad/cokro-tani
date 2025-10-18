<?php

namespace App\Models;

use App\Models\Ahps;
use App\Models\Topsis;
use App\Models\Wilayah;
use App\Models\HasilPanen;
use App\Models\DistribusiPupuk;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Komoditas extends Model
{
    use HasFactory;

    protected $table = 'komoditas';
    protected $fillable = ['nama_komoditas'];

    public function distribusiPupuk()
    {
        return $this->hasMany(DistribusiPupuk::class);
    }
    // Relasi ke hasil panen
    public function hasilPanen()
    {
        return $this->hasMany(HasilPanen::class, 'komoditas_id');
    }

    // Relasi ke AHP
    public function ahp()
    {
        return $this->hasMany(Ahps::class, 'komoditas_id');
    }

    // Relasi ke TOPSIS
    public function topsis()
    {
        return $this->hasMany(Topsis::class, 'komoditas_id');
    }

    // Relasi ke wilayah (jika digunakan komoditas_id di tabel wilayah)
    public function wilayah()
    {
        return $this->hasMany(Wilayah::class, 'komoditas_id');
    }
}
