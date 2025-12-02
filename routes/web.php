<?php

// routes/web.php

use Illuminate\Support\Facades\Route;

// Halaman dashboard
Route::get('/', function () {
    return view('dashboard'); // pastikan file dashboard.blade.php ada di resources/views
});

// Halaman pengajuan surat
Route::get('/pengajuan', function () {
    return view('pengajuan'); // pastikan file pengajuan.blade.php ada di resources/views
})->name('pengajuan');

// Halaman riwayat pengajuan
Route::get('/riwayat', function () {
    return view('riwayat'); // nanti buat riwayat.blade.php
})->name('riwayat');

use App\Http\Controllers\SuratAktifController;

Route::get('/pengajuan/surat-aktif', [SuratAktifController::class, 'create'])->name('surat-aktif.create');
Route::post('/pengajuan/surat-aktif', [SuratAktifController::class, 'store'])->name('surat-aktif.store');


Route::get('/riwayat-pengajuan', [SuratAktifController::class, 'riwayat'])->name('riwayat-pengajuan');





