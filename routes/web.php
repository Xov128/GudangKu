<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/home', function(){
    return view('home');
});

Route::get('/mahasiswa/{nama}', function($nama){
    return "Halo Nama saya $nama";
});

Route::prefix('/binusian') -> group(function(){
    Route::get('/', function(){
        
    });

    Route::get('/dosen', function(){
        return "Saya dosen";
    });

    Route::get('/Mahasiswa', function(){
        return "Saya Mahasiswa";
    });

});