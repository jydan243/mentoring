<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MateriController;

Route::view('/', 'home')->name('home');
Route::view('/profile', 'profile')->name('profile');
Route::get('/materi', [MateriController::class, 'index'])->name('materi');
Route::view('/dokumentasi', 'dokumentasi')->name('dokumentasi');
Route::view('/mutabaah', 'mutabaah')->name('mutabaah');
Route::view('/alquran', 'alquran')->name('alquran');

Route::get('/program/jumatan', function () {
    return view('program.jumatan');
})->name('program.jumatan');

Route::get('/program/funcooking', function () {
    return view('program.funcooking');
})->name('program.funcooking');

Route::get('/program/peskil', function () {
    return view('program.peskil');
})->name('program.peskil');

Route::get('/kegiatan/kegiatan1', function () {
    return view('kegiatan.kegiatan1');
})->name('kegiatan.kegiatan1');

Route::get('/kegiatan/kegiatan2', function () {
    return view('kegiatan.kegiatan2');
})->name('kegiatan.kegiatan2');

Route::get('/kegiatan/kegiatan3', function () {
    return view('kegiatan.kegiatan3');
})->name('kegiatan.kegiatan3');

Route::get('/kegiatan/kegiatan4', function () {
    return view('kegiatan.kegiatan4');
})->name('kegiatan.kegiatan4');