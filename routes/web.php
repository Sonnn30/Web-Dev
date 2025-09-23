<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

// Route::get('/mahasiswa', function(){
//     return view("mahasiswa", [
//         "nama" => "Wilson Prajnawira",
//         "email" => "Wilson@gmail.com",
//         "Binusian" => "B27"
//     ]);
// });

// menggunakan with




// Group Route
// Group Route
Route::prefix('admin')->group(function () {
Route::get("/mahasiswa/{nilai?}", function ($nilai = 0) {
    $arrMahasiswa = ["Risa Lestari", "Rudi", "Bambang", 'contoh@email.com', 'B27'];
    $arrJurusan = ["Teknik Informatika", "Manajemen", "DKV"];
    return view("admin.mahasiswa", [
        "mahasiswa" => $arrMahasiswa,
        "jurusan" => $arrJurusan,
        "nilai" => $nilai
    ]);
})->name("admin.mahasiswa");

    Route::get("/dosen", function () {
        $arrDosen = [
            "Reiner",
            "Budi",
            "Anto"
        ];
        $arrJurusan = [
            "Teknik Informatika", "Manajemen", "DKV"
        ];
        $arrNilai = [10, 20, 30, 50];

        return view("admin.dosen")
            ->with('dosen', $arrDosen)
            ->with('jurusan', $arrJurusan)
            ->with('nilai', $arrNilai);   
    })->name("admin.dosen");
});




