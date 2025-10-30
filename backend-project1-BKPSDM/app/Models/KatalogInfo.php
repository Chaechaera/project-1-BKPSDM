<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class KatalogInfo extends Model
{
    use HasFactory;

    protected $table = 'katalog_1_infos';

    protected $fillable = [
        'id',
        'info_katalog',
        'link_info',
        'keterangan',
        'gambar',
    ];
}
