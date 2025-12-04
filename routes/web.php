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
