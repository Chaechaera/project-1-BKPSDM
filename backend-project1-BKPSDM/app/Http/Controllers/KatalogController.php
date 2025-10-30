<?php

namespace App\Http\Controllers;

use App\Models\KatalogInfo;
use App\Models\KatalogMasuk;
use Illuminate\Http\Request;

class KatalogController extends Controller
{
    public function index()
    {
        $katalogInfos = KatalogInfo::select('id','info_katalog','link_info','keterangan','gambar')->get();
        $katalogMasuks = KatalogMasuk::select(
            'id','nama_pelatihan','jenis_pelatihan','metode_pelatihan','pelaksanaan_pelatihan',
            'informasi_pelatihan','estimasi_biaya','status','keterangan','brosur_id'
        )->get();
        
        return response()->json([
            'katalog_infos' => $katalogInfos,
            'katalog_masuks' => $katalogMasuks,
        ]);
    }
}
