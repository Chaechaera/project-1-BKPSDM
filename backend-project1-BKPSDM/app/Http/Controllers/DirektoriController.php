<?php

namespace App\Http\Controllers;

use App\Models\DirektoriInfo;
use App\Models\DirektoriMasuk;
use Illuminate\Http\Request;

class DirektoriController extends Controller
{
    public function index()
    {
        $direktoriInfos = DirektoriInfo::select('id','info_directory','link_info','keterangan','gambar')->get();
        $direktoriMasuks = DirektoriMasuk::select(
            'id','nip','nama','golongan_ruang','jabatan','unit_kerja','email','foto','nama_pelatihan',
            'pelaksanaan_pelatihan','jenis_pelatihan','metode_pelatihan','rumpun_pelatihan','penyelenggara_pelatihan',
            'tanggal_mulai','tanggal_selesai','hasil_pelatihan','sertifikat','judul_laporan','abstrak_laporan',
            'link_laporan','Status_peserta','keterangan'
        )->get();
        
        return response()->json([
            'direktori_infos' => $direktoriInfos,
            'direktori_masuks' => $direktoriMasuks,
        ]);
    }
}
