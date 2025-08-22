<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\RekamMedisController;
use App\Http\Controllers\SuratController;
use App\Http\Controllers\SuratKeteranganController;

Route::get('/', [HomeController::class, 'index']);
Route::get('/home', [HomeController::class, 'index'])->name('home');

// Hapus route individual untuk rekam medis karena sudah ada resource
Route::resource('rekam-medis', RekamMedisController::class);
Route::resource('surat_keterangan', SuratKeteranganController::class);