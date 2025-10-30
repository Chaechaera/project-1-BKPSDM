<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class KatalogMasuk extends Model
{
    use HasFactory;

    protected $table = 'katalog_2_masuks';

    protected $fillable = [
        'id',
        'nama_pelatihan',
        'jenis_pelatihan',
        'metode_pelatihan',
        'pelaksanaan_pelatihan',
        'informasi_pelatihan',
        'estimasi_biaya',
        'status',
        'keterangan',
        'brosur_id',
    ];
}
