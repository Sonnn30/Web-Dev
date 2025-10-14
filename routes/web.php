<?php

use App\Http\Controllers\MahasiswaController;
use App\Http\Controllers\DosenController;
use Illuminate\Support\Facades\Route;


Route::get('/mhs/{nama}/{jurusan}', [MahasiswaController::class, 'index']);
Route::get('/dosen', [DosenController::class, 'index']);

Route::get('/', function () {
    return redirect()->route('admin.mahasiswa', ['nilai' => 100]);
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
Route::get("/mahasiswa/{nilai?}", [MahasiswaController::class, 'home'])->name("admin.mahasiswa");
Route::get("/dosen/{nilai?}", [DosenController::class, 'home'])->name("admin.dosen");
});




