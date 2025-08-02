<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Limbah;
use App\Models\Pengangkutan;
use App\Models\DetailPengangkutan;

class PimpinanController extends Controller
{
    public function index()
    {  // Total limbah B3
        $totalB3 = Limbah::where('kategori', 'LIKE', 'B3%')->sum('jumlah');

        // Total Non-B3
        $totalNonB3 = Limbah::where('kategori', 'NOT LIKE', 'B3%')->sum('jumlah');

        // Cek penumpukan (misal jika ada limbah status = 'Belum diangkut')
        $penumpukan = Limbah::where('status', 'Belum diangkut')->exists() ? 'Ada penumpukan' : 'Tidak ada';

        // Data limbah per unit
        $limbahPerUnit = Limbah::select('unit', \DB::raw('SUM(jumlah) as total'))
                            ->groupBy('unit')
                            ->get();

        // Pengangkutan terbaru
        $pengangkutan = Limbah::orderBy('tgl_pengangkutan', 'desc')->take(5)->get();

        return view('pimpinan.index', compact(
            'totalB3', 'totalNonB3', 'penumpukan', 'limbahPerUnit', 'pengangkutan'
        ));
    }

    public function pengangkutan(Request $request){
        $search = $request->input('search');
        $tanggal = $request->input('tanggal_pengangkutan');
        $kategori = $request->input('kategori');

        $detailPengangkutan = DetailPengangkutan::with(['limbah', 'pengangkutan'])
        ->when($search, function ($query) use ($search) {
            $query->whereHas('limbah', function ($q) use ($search) {
                $q->where('nama_limbah', 'like', "%{$search}%");
            });
        })
        ->when($tanggal, function ($query) use ($tanggal) {
            $query->whereHas('pengangkutan', function ($q) use ($tanggal) {
                $q->whereDate('tanggal_pengangkutan', $tanggal);
            });
        })
        ->when($kategori, function ($query) use ($kategori) {
            $query->whereHas('limbah', function ($q) use ($kategori) {
                $q->where('kategori', $kategori);
            });
        })
        ->orderByDesc('created_at')
        ->get();

    $notifikasiTerlambat = 0; // sesuaikan dengan logikamu

    return view('pimpinan.pengangkutan', compact('detailPengangkutan', 'notifikasiTerlambat'));
    }

    public function laporan(Request $request)
    {
        // Ambil filter dari request
        $from = $request->input('from');
        $to = $request->input('to');
        $kategori = $request->input('kategori');
        $unit = $request->input('unit');

        // Ambil semua data limbah + relasi pengangkutan, dengan filter jika ada
        $limbahQuery = Limbah::with('pengangkutan');

        if ($from && $to) {
            $limbahQuery->whereBetween('tgl_pengangkutan', [$from, $to]);
        }

        if ($kategori) {
            $limbahQuery->where('kategori', $kategori);
        }

        if ($unit) {
            $limbahQuery->where('unit', $unit);
        }

        $limbah = $limbahQuery->orderBy('created_at', 'desc')->get();

        // Ambil data untuk dropdown filter
        $kategoriList = Limbah::select('kategori')->distinct()->pluck('kategori');
        $unitList = Limbah::select('unit')->distinct()->pluck('unit');

        // Data untuk chart
        $unitCount = Limbah::select('unit', \DB::raw('COUNT(*) as total'))
            ->groupBy('unit')
            ->pluck('total', 'unit')
            ->toArray();

        $kategoriCount = Limbah::select('kategori', \DB::raw('COUNT(*) as total'))
            ->groupBy('kategori')
            ->pluck('total', 'kategori')
            ->toArray();

        return view('pimpinan.laporan', compact(
            'limbah',
            'kategoriList',
            'unitList',
            'unitCount',
            'kategoriCount'
        ));
    }

}
