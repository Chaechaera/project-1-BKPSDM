<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BrosurInfo extends Model
{
    use HasFactory;

    protected $table = 'brosur_1_infos';

    protected $fillable = [
        'id',
        'info_brosur',
        'link_info',
        'keterangan',
        'gambar',
    ];
}
