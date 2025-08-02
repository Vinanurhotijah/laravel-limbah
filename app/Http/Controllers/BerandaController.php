<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Limbah;
use App\Models\Pengangkutan;

class BerandaController extends Controller
{
    public function index()
{
    $totalB3 = Limbah::where('kategori', 'LIKE', 'B3%')->sum('jumlah');
    $totalNonB3 = Limbah::where('kategori', 'NOT LIKE', 'B3%')->sum('jumlah');
    $totalPenumpukan = Limbah::where('status', 'Belum diangkut')->sum('jumlah');
$totalBelumDiangkut = $totalPenumpukan;
$adaPenumpukan = $totalBelumDiangkut >= 150;

    $totalPenumpukan = Limbah::where('status', 'Belum diangkut')->sum('jumlah');
    $totalBelumDiangkut = $totalPenumpukan;
    $limbahPerUnit = Limbah::select('unit', \DB::raw('SUM(jumlah) as total'))
        ->groupBy('unit')
        ->get();
    $pengangkutan = Limbah::orderBy('tgl_pengangkutan', 'desc')->take(5)->get();

    return view('beranda', compact(
        'totalB3', 'totalNonB3',
        'adaPenumpukan', 'totalPenumpukan', 'totalBelumDiangkut',
        'limbahPerUnit', 'pengangkutan'
    ));
}
public function indexMobile()
{
    // Total limbah B3 dan Non-B3
    $totalB3 = Limbah::where('kategori', 'LIKE', 'B3%')->sum('jumlah');
    $totalNonB3 = Limbah::where('kategori', 'NOT LIKE', 'B3%')->sum('jumlah');

    // Status limbah
    $pending = Limbah::where('status', 'Belum diangkut')->count();
    $completed = Limbah::where('status', 'Selesai diangkut')->count();

    // Ambil semua limbah yang belum diangkut dan memiliki tanggal pengemasan
    $pickupLimbah = Limbah::where('status', 'Belum diangkut')
        ->whereNotNull('tgl_pengemasan')
        ->orderBy('tgl_pengemasan')
        ->get();

    // Next pickup = data pertama dari pickup schedule
    $nextPickup = $pickupLimbah->first();

    return response()->json([
        'total_b3' => $totalB3,
        'total_non_b3' => $totalNonB3,
        'pending' => $pending,
        'completed' => $completed,

        // Menampilkan next pickup (jika ada)
        'next_pickup' => $nextPickup ? [
            'tanggal' => \Carbon\Carbon::parse($nextPickup->tgl_pengemasan)->format('Y-m-d'),
            'ruangan' => $nextPickup->unit ?? 'Tidak diketahui'
        ] : null,

        // Menampilkan seluruh pickup schedule dari limbah yang belum diangkut
        'pickup_schedule' => $pickupLimbah->map(function ($item) {
            return [
                'tanggal' => \Carbon\Carbon::parse($item->tgl_pengemasan)->format('Y-m-d'),
                'ruangan' => $item->unit ?? 'Tidak diketahui',
                'kategori' => $item->kategori,
                'jumlah' => $item->jumlah,
            ];
        })->values(),
    ]);
}


}
