<?php

use App\Http\Controllers\ChirpController;

// Ini akan otomatis mendaftarkan semua method (index, store, dll) sekaligus
Route::resource('chirps', ChirpController::class);

// Dan untuk halaman depan (welcome), arahkan ke index
Route::get('/', [ChirpController::class, 'index']);