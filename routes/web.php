<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/mahasiswa', function(){
    return view("mahasiswa", [
        "nama" => "Wilson Prajnawira",
        "email" => "Wilson@gmail.com",
        "Binusian" => "B27"
    ]);
});

Route::get("/mahasiswa/{nama}", function($nama){
    return "halo " .$nama;
});

Route::get("/dosen", function(){
    return view("dosen");
});


