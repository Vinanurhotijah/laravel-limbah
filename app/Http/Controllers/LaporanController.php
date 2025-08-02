<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Limbah;
use Barryvdh\DomPDF\Facade\Pdf;

class LaporanController extends Controller
{
    public function index(Request $request)
    {
        $from = $request->input('start');
        $to = $request->input('end');
        $kategori = $request->input('kategori');
        $unit = $request->input('unit');
    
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
    
        // Ganti get() dengan paginate()
        $limbah = $limbahQuery->orderBy('created_at', 'desc')->paginate(10);
    
        $kategoriList = Limbah::select('kategori')->distinct()->pluck('kategori');
        $unitList = Limbah::select('unit')->distinct()->pluck('unit');
    
        $unitCount = Limbah::select('unit', \DB::raw('COUNT(*) as total'))
            ->groupBy('unit')
            ->pluck('total', 'unit')
            ->toArray();
    
        $kategoriCount = Limbah::select('kategori', \DB::raw('COUNT(*) as total'))
            ->groupBy('kategori')
            ->pluck('total', 'kategori')
            ->toArray();
    
        return view('laporan', compact(
            'limbah',
            'kategoriList',
            'unitList',
            'unitCount',
            'kategoriCount'
        ));
    }

    public function cetak(Request $request)
    {
        $limbah = Limbah::with('pengangkutan', 'referensi_limbah')->orderBy('created_at', 'desc')->get();
        return view('laporan_cetak', compact('limbah'));
    }

    public function download(Request $request)
    {
        $limbah = Limbah::with('pengangkutan', 'referensi_limbah')->orderBy('created_at', 'desc')->get();

        $pdf = Pdf::loadView('laporan_cetak', compact('limbah'));
        return $pdf->download('laporan-limbah.pdf');
    }
}
