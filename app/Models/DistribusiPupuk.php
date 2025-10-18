<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class DistribusiPupuk extends Model
{
    use HasFactory;

    protected $table = 'distribusi_pupuks';
    
    protected $fillable = [
        'wilayah_id',
        'alokasi_pupuk_id',
        'distribusi_urea',
        'distribusi_npk',
    ];

    // Accessor untuk mendapatkan tahun dari relasi alokasi
    public function getTahunAttribute()
    {
        return $this->alokasiPupuk->tahun ?? null;
    }

    public function wilayah()
    {
        return $this->belongsTo(Wilayah::class);
    }


    public function alokasiPupuk()
    {
        return $this->belongsTo(AlokasiPupuk::class);
    }
}