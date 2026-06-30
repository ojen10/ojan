<?php

use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\AdminController;
use Illuminate\Support\Facades\Route;

// ======== AUTENTIKASI ADMIN ========
Route::get('/', [AuthController::class, 'showLogin'])->name('admin.login');
Route::get('admin/login', [AuthController::class, 'showLogin'])->name('admin.login');
Route::post('admin/login', [AuthController::class, 'login'])->name('admin.login.post');
Route::post('admin/logout', [AuthController::class, 'logout'])->name('admin.logout');


// ======== PROTEKSI HALAMAN ADMIN ========
Route::middleware(['admin.auth'])->group(function () {

    // Dashboard
    Route::get('/admin/dashboard', [AdminController::class, 'dashboard'])->name('admin.dashboard');

    // ==========================
    // 💰 KEUANGAN
    // ==========================
    Route::get('admin/keuangan', [AdminController::class, 'keuangan'])->name('admin.keuangan');
    Route::post('admin/keuangan/store', [AdminController::class, 'storeTransaksi'])->name('admin.keuangan.store');

    // ==========================
    // 🏢 UNIT USAHA
    // ==========================
    Route::get('/admin/unitusaha', [AdminController::class, 'unitUsaha'])->name('admin.unitusaha');
    Route::post('admin/unitusaha/store', [AdminController::class, 'storeUnitUsaha'])->name('admin.unitusaha.store');
    Route::delete('admin/unitusaha/{id}', [AdminController::class, 'destroyUnitUsaha'])->name('admin.unitusaha.destroy');
    Route::put('/admin/unitusaha/update/{id}', [AdminController::class, 'update'])->name('admin.unitusaha.update');

    // ==========================
    // 📂 ARSIP & DOKUMEN
    // ==========================
    Route::get('admin/arsip', [AdminController::class, 'arsip'])->name('admin.arsip');
    Route::post('admin/arsip/upload', [AdminController::class, 'uploadDokumen'])->name('admin.arsip.upload');
    Route::get('admin/arsip/download/{id}', [AdminController::class, 'downloadDokumen'])->name('admin.arsip.download');
    Route::delete('admin/arsip/delete/{id}', [AdminController::class, 'deleteDokumen'])->name('admin.arsip.delete');
    Route::get('/admin/arsip/search', [AdminController::class, 'searchDokumen'])->name('admin.arsip.search');

    // ==========================
    // 📊 LAPORAN & ANALISIS
    // ==========================
    Route::get('/admin/laporan', [AdminController::class, 'laporan'])->name('admin.laporan');
    Route::get('/admin/laporan/export', [AdminController::class, 'exportLaporan'])->name('admin.laporan.export');
});
