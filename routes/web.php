<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LimbahController;
use App\Http\Controllers\InformasiRumahSakitController;
use App\Http\Controllers\PengangkutanController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\NotifikasiController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\BerandaController;
use App\Http\Controllers\SerahTerimaController;
use App\Http\Controllers\CetakSerahTerimaController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\PimpinanController;

// Beranda
Route::middleware('auth')->group(function(){
Route::get('/', [BerandaController::class, 'index'])->name('beranda');

// Limbah
Route::post('/limbah', [LimbahController::class, 'store'])->name('limbah.store');
Route::get('/data/input_data', [LimbahController::class, 'showForm']);
Route::post('/data/input_data', [LimbahController::class, 'saveData']);
Route::post('/referensi-limbah', [LimbahController::class, 'storeReferensi'])->name('referensi-limbah.store');
Route::get('/get-kategori-limbah', [LimbahController::class, 'getKategori']);
Route::get('/autocomplete-limbah', [LimbahController::class, 'autocompleteLimbah']);
Route::get('/data/data_limbah', [LimbahController::class, 'index'])->name('limbah.index');
Route::delete('/data/data_limbah/{id}', [LimbahController::class, 'destroy'])->name('limbah.destroy');
Route::get('/data/data_limbah/{id}/cetak', [LimbahController::class, 'cetak'])->name('limbah.cetak');
Route::get('/data/data_limbah/{id}/edit', [LimbahController::class, 'edit'])->name('limbah.edit');
Route::put('/data/data_limbah/{id}', [LimbahController::class, 'update'])->name('limbah.update');


// Pengangkutan (View Web)
Route::get('/pengangkutan', [PengangkutanController::class, 'index'])->name('pengangkutan.index');
Route::get('/bukti-serah-terima/{id}', [App\Http\Controllers\PengangkutanController::class, 'show']);
Route::get('/pengangkutan/{id}/bukti-pdf', [\App\Http\Controllers\PengangkutanController::class, 'downloadPdf'])->name('pengangkutan.download-pdf');

//pimpinan
Route::get('/pimpinan/Dashboard', [PimpinanController::class, 'index']);
Route::get('/pimpinan/Pengangkutan', [PimpinanController::class, 'pengangkutan']);
Route::get('/pimpinan/laporan', [PimpinanController::class, 'laporan']);

// Laporan
Route::get('/laporan', [LaporanController::class, 'index'])->name('laporan.index');
Route::get('/laporan/cetak', [LaporanController::class, 'cetak'])->name('laporan.cetak');
Route::get('/laporan/download', [LaporanController::class, 'download'])->name('laporan.download');
Route::get('/serah-terima/{id}', [SerahTerimaController::class, 'show'])->name('serah-terima.show');
Route::get('/serah-terima/{id}/pdf', [SerahTerimaController::class, 'downloadPdf'])->name('serah-terima.download');
Route::get('/cetak-serah-terima/{id}', [CetakSerahTerimaController::class, 'cetak']);

// Notifikasi
Route::get('/notifikasi', [NotifikasiController::class, 'index'])->name('notifikasi.index');
Route::post('/notifikasi/jadwalkan/{id}', [NotifikasiController::class, 'jadwalkan'])->name('notifikasi.jadwalkan');

// Pengaturan
Route::get('/pengaturan/informasi-rs', [InformasiRumahSakitController::class, 'index'])->name('informasi_rs.index');
Route::post('/pengaturan/informasi-rs', [InformasiRumahSakitController::class, 'store']);
Route::get('/pengaturan/informasi-rs/edit', [InformasiRumahSakitController::class, 'edit'])->name('informasi_rs.edit');
Route::put('/pengaturan/informasi-rs/update', [InformasiRumahSakitController::class, 'update'])->name('informasi_rs.update');

// Akun
Route::middleware(['auth'])->group(function () {
    Route::get('/pengaturan/manajemen-akun', [UserController::class, 'index'])->name('manajemen.index');
    Route::get('/pengaturan/manajemen-akun/create', [UserController::class, 'create'])->name('manajemen.create');
    Route::post('/pengaturan/manajemen-akun', [UserController::class, 'store'])->name('manajemen.store');
    Route::get('/pengaturan/manajemen-akun/{id}/edit', [UserController::class, 'edit'])->name('manajemen.edit');
    Route::put('/pengaturan/manajemen-akun/{id}', [UserController::class, 'update'])->name('manajemen.update');
});
});

// Autentikasi
Auth::routes();
Route::get('/Masuk', [AuthController::class, 'showlogin']);
Route::post('/Masuk', [AuthController::class, 'login']);
Route::get('/Daftar', [AuthController::class, 'showregis']);
Route::post('/Daftar', [AuthController::class, 'regis']);
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');
Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');

// API untuk Flutter / Android

Route::get('/beranda-mobile', [BerandaController::class, 'indexMobile']);

Route::get('/serah-terima/konfirmasi/{uuid}', [SerahTerimaController::class, 'konfirmasiForm']);
Route::post('/serah-terima/konfirmasi/{uuid}', [SerahTerimaController::class, 'konfirmasiSubmit']);

Route::get('/serah-terima/lanjut/{uuid}', [SerahTerimaController::class, 'formPenerima']);
Route::post('/serah-terima/lanjut/{uuid}', [SerahTerimaController::class, 'storePenerima']);
Route::post('/penerima/{uuid}/submit', [SerahTerimaController::class, 'submitPenerima'])->name('penerima.submit');

Route::resource('serah-terima', SerahTerimaController::class);
