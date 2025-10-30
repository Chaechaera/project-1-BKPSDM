<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DirektoriInfo extends Model
{
    use HasFactory;

    protected $table = 'directory_1_infos';

    protected $fillable = [
        'id',
        'info_directory',
        'link_info',
        'keterangan',
        'gambar',
    ];
}
