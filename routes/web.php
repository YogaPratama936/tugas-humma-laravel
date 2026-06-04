<?php

use App\Http\Controllers\SiswaController;
use Illuminate\Support\Facades\Route;

// Mengarahkan halaman utama langsung ke daftar siswa
Route::get('/', function () {
    return redirect()->route('siswa.index');
});

// Menghubungkan seluruh fungsi CRUD otomatis ke SiswaController
Route::resource('siswa', SiswaController::class);