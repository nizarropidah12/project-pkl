<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SuratAktifController;
use App\Http\Controllers\SuratObservasiController;
use App\Http\Controllers\SuratRisetController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\AdminSuratAktifController;
use App\Http\Controllers\AdminSuratObservasiController;
use App\Http\Controllers\AdminSuratRisetController;
use App\Http\Controllers\AuthController;

// Halaman dashboard
Route::get('/', function () {
    return view('dashboard');
});

// Halaman pengajuan surat
Route::get('/pengajuan', function () {
    return view('pengajuan');
})->name('pengajuan');

// Halaman riwayat pengajuan
Route::get('/riwayat', function () {
    return view('riwayat');
})->name('riwayat');


// Surat Aktif Kuliah
Route::get('/pengajuan/surat-aktif', [SuratAktifController::class, 'create'])->name('surat-aktif.create');
Route::post('/pengajuan/surat-aktif', [SuratAktifController::class, 'store'])->name('surat-aktif.store');

Route::get('/riwayat-pengajuan', [SuratAktifController::class, 'riwayat'])->name('riwayat-pengajuan');

// Surat Observasi
Route::get('/surat-observasi/create', [SuratObservasiController::class, 'create'])->name('surat-observasi.create');
Route::post('/surat-observasi/store', [SuratObservasiController::class, 'store'])->name('surat-observasi.store');

// Surat Riset
Route::get('/surat-riset/create', [SuratRisetController::class, 'create'])->name('surat-riset.create');
Route::post('/surat-riset/store', [SuratRisetController::class, 'store'])->name('surat-riset.store');

Route::get('/profil', function () {
    return view('profil');
})->name('profil');

Route::prefix('admin')->group(function () {
    Route::get('/', [AdminController::class, 'dashboard'])->name('admin.dashboard');
});

Route::get('/admin/surat-aktif', [AdminSuratAktifController::class, 'index'])->name('admin.surat_aktif.index');

Route::post('/admin/surat-aktif/{id}/update-status', [AdminSuratAktifController::class, 'updateStatus'])
    ->name('admin.surat_aktif.update_status');

Route::post('/admin/surat-aktif/{id}/update-status', [AdminSuratAktifController::class, 'updateStatus'])
    ->name('admin.surat_aktif.update_status');
    Route::get('/admin/surat-aktif/{id}/pdf', [AdminSuratAktifController::class, 'generatePdf'])
    ->name('admin.surat_aktif.pdf');
    Route::delete('/admin/surat-aktif/{id}', [AdminSuratAktifController::class, 'destroy'])->name('admin.surat_aktif.destroy');

    Route::prefix('admin')->group(function() {
    Route::get('surat-observasi', [AdminSuratObservasiController::class, 'index'])->name('admin.surat_observasi.index');
    Route::post('surat-observasi/{id}/update-status', [AdminSuratObservasiController::class, 'updateStatus'])->name('admin.surat_observasi.update_status');
    Route::delete('surat-observasi/{id}', [AdminSuratObservasiController::class, 'destroy'])->name('admin.surat_observasi.destroy');
    Route::get('surat-observasi/{id}/pdf', [AdminSuratObservasiController::class, 'pdf'])->name('admin.surat_observasi.pdf');
});

Route::prefix('admin')->group(function () {
    Route::get('/surat-riset', [AdminSuratRisetController::class, 'index'])->name('admin.surat_riset.index');
    Route::post('/surat-riset/{id}/update-status', [AdminSuratRisetController::class, 'updateStatus'])->name('admin.surat_riset.update_status');
    Route::delete('/surat-riset/{id}', [AdminSuratRisetController::class, 'destroy'])->name('admin.surat_riset.destroy');
    Route::get('/surat-riset/{id}/pdf', [AdminSuratRisetController::class, 'pdf'])->name('admin.surat_riset.pdf');
});


// Login & Logout
Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Dashboard (auth middleware)
Route::get('/dashboard', [AuthController::class, 'dashboard'])->middleware('auth')->name('dashboard');

// Surat Aktif
Route::middleware('auth')->group(function(){
    Route::get('/admin/surat-aktif', [AdminSuratAktifController::class, 'index'])->name('admin.surat_aktif.index');
    Route::post('/admin/surat-aktif/{id}/update-status', [AdminSuratAktifController::class, 'updateStatus'])->name('admin.surat_aktif.update_status');
    Route::get('/admin/surat-aktif/{id}/pdf', [AdminSuratAktifController::class, 'pdf'])->name('admin.surat_aktif.pdf');
    Route::delete('/admin/surat-aktif/{id}', [AdminSuratAktifController::class, 'destroy'])->name('admin.surat_aktif.destroy');
});

// Surat Observasi
Route::middleware('auth')->group(function(){
    Route::get('/admin/surat-observasi', [AdminSuratObservasiController::class, 'index'])->name('admin.surat_observasi.index');
    Route::post('/admin/surat-observasi/{id}/update-status', [AdminSuratObservasiController::class, 'updateStatus'])->name('admin.surat_observasi.update_status');
    Route::get('/admin/surat-observasi/{id}/pdf', [AdminSuratObservasiController::class, 'pdf'])->name('admin.surat_observasi.pdf');
    Route::delete('/admin/surat-observasi/{id}', [AdminSuratObservasiController::class, 'destroy'])->name('admin.surat_observasi.destroy');
});

// Surat Riset
Route::middleware('auth')->group(function(){
    Route::get('/admin/surat-riset', [AdminSuratRisetController::class, 'index'])->name('admin.surat_riset.index');
    Route::post('/admin/surat-riset/{id}/update-status', [AdminSuratRisetController::class, 'updateStatus'])->name('admin.surat_riset.update_status');
    Route::get('/admin/surat-riset/{id}/pdf', [AdminSuratRisetController::class, 'pdf'])->name('admin.surat_riset.pdf');
    Route::delete('/admin/surat-riset/{id}', [AdminSuratRisetController::class, 'destroy'])->name('admin.surat_riset.destroy');
});




