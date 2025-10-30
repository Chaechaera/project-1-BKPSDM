<?php

namespace App\Http\Controllers;

use App\Models\BrosurInfo;
use App\Models\BrosurMasuk;
use Illuminate\Http\Request;

class BrosurController extends Controller
{
    public function index()
    {
        $brosurInfos = BrosurInfo::select('id','info_brosur','link_info','keterangan','gambar')->get();
        $brosurMasuks = BrosurMasuk::select(
            'id','nama_brosur','nama_penyelenggara','alamat','nama_sales',
            'no_hp','no_surat','tanggal_surat','brosur_excel','brosur_pdf','status'
        )->get();
        
        return response()->json([
            'brosur_infos' => $brosurInfos,
            'brosur_masuks' => $brosurMasuks,
        ]);
    }
}
