<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class MahasiswaController extends Controller
{
    public function index($nama, $jurusan){
        echo"Belajar Controller ";
        return view('proflie', [
            'nama' => $nama,
            'jurusan' => $jurusan
        ]);
    }
    public function home($nilai){
        $arrMahasiswa = ["Risa Lestari", "Rudi", "Bambang", 'contoh@email.com', 'B27'];
        $arrJurusan = ["Teknik Informatika", "Manajemen", "DKV"];
        return view("admin.mahasiswa", [
            "mahasiswa" => $arrMahasiswa,
            "jurusan" => $arrJurusan,
            "nilai" => $nilai
        ]);
    }
}
