<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class DosenController extends Controller
{
    public function index(){
        echo"Belajar Controller Dosen";
        return view('proflie', [
            "nama" => "Reiner",
            "jurusan" => "Teknik Informatika"
        ]);
    }
    public function home($nilai){
        $arrDosen = ["Reiner", "Budi", "Anto"];
        $arrJurusan = ["Teknik Informatika", "Manajemen", "DKV"];
        return view("admin.dosen", [
            "dosen" => $arrDosen,
            "jurusan" => $arrJurusan,
            "nilai" => $nilai
        ]);
    }
}
