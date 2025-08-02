<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LimbahController;
use App\Http\Controllers\SerahTerimaController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\AkunController;
use App\Models\Limbah;

// Login mobile
Route::post('/login', [AuthController::class, 'loginMobile']);

// Autentikasi & Akun
Route::post('/ubah-password', [AkunController::class, 'ubahPassword']);

// Cek API aktif
Route::get('/cek-api', fn () => response()->json(['status' => 'berhasil']));

// Limbah
Route::get('/cek-limbah/{barcode}', [LimbahController::class, 'cekBarcode']);
Route::post('/update-status', function (Request $request) {
    $barcode = $request->barcode;
    $status = $request->status;

    $limbah = Limbah::where('barcode', $barcode)->first();

    if ($limbah) {
        $limbah->status = $status ?? 'Sudah diangkut';
        $limbah->tgl_pengangkutan = now()->toDateString();
        $limbah->waktu_pengangkutan = now()->format('H:i');
        $limbah->save();

        return response()->json(['success' => true, 'message' => 'Status updated']);
    }

    return response()->json(['success' => false, 'message' => 'Barcode not found'], 404);
});

// Riwayat Limbah
Route::get('/riwayat', function (Request $request) {
    $status = $request->query('status');

    $query = Limbah::query();
    if ($status) $query->where('status', $status);

    $riwayat = $query->whereNotNull('tgl_pengangkutan')->get();

    return response()->json($riwayat);
});

// Data limbah berdasarkan tanggal
Route::get('/limbah-by-tanggal/{tanggal}', function ($tanggal) {
    $data = Limbah::whereDate('tgl_pengangkutan', '=', $tanggal)->get();
    return response()->json($data);
});

// Daftar tanggal pengangkutan
Route::get('/tanggal-pengangkutan', function () {
    $tanggalList = Limbah::whereNotNull('tgl_pengangkutan')
        ->pluck('tgl_pengangkutan')
        ->unique()
        ->sortDesc()
        ->values();

    return response()->json($tanggalList);
});


// Store serah terima
Route::post('/serah-terima', [SerahTerimaController::class, 'store']);

// Get serah terima by ID pengangkutan (bukan ID serah terima)
Route::get('/serah-terima/{id}', [SerahTerimaController::class, 'show']);

// Jika butuh daftar semua data serah terima
Route::get('/serah-terima', [SerahTerimaController::class, 'index']);
