<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('home');
})->name('home');
Route::get('/tentang', function () {
    return view('tentang');
})->name('tentang');
Route::get('/kontak', function () {
    return view('kontak');
})->name('kontak');
Route::get('/layananweb', function () {
    return view('layananweb');
})->name('layananweb');
Route::get('portofoilo', function (){
    return view('portofolio');
})->name('portofolio');
Route::get('seo', function (){
    return view('seo');
})->name('seo');
Route::get('apk', function (){
    return view('apk');
})->name('apk');