<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BrosurMasuk extends Model
{
    use HasFactory;

    protected $table = 'brosur_2_masuks';

    protected $fillable = [
        'id',
        'nama_brosur',
        'nama_penyelenggara',
        'alamat',
        'nama_sales',
        'no_hp',
        'no_surat',
        'tanggal_surat',
        'brosur_excel',
        'brosur_pdf',
        'status',
    ];
}
