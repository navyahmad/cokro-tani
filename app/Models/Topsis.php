<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Topsis extends Model
{
     use HasFactory;

    protected $table = 'topsis';
    protected $fillable = [
        'tahun',
        'komoditas_id',
        'wilayah_id',
        'ahp_id',
        'nilai_preferensi',
        'ranking',
        'created_by',
    ];

    public function komoditas()
    {
        return $this->belongsTo(Komoditas::class, 'komoditas_id');
    }

    public function wilayah()
    {
        return $this->belongsTo(Wilayah::class, 'wilayah_id');
    }

    public function ahp()
    {
        return $this->belongsTo(Ahps::class, 'ahp_id');
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}
