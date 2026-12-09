<?php

use App\Http\Controllers\BiodataController;
use Illuminate\Support\Facades\Route;

Route::get('/', [BiodataController::class, 'index'])->name('biodata.form');
Route::post('/simpan', [BiodataController::class, 'simpan'])->name('biodata.simpan');
Route::get('/tampil', [BiodataController::class, 'tampil'])->name('biodata.tampil');
