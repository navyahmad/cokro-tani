<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class AlokasiPupuk extends Model
{
    use HasFactory;

    protected $table = 'alokasi_pupuks';
    protected $fillable = [
        'wilayah_id',
        'tahun',
        'alokasi_urea',
        'alokasi_npk'
    ];

    public function wilayah()
    {
        return $this->belongsTo(Wilayah::class, 'wilayah_id');
    }
}
