<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\DetailPengangkutan;
use App\Models\Pengangkutan;
use App\Models\SerahTerima;
use Barryvdh\DomPDF\Facade\Pdf;

class PengangkutanController extends Controller
{
    
    public function index(Request $request)
    {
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
        ->paginate(5); // pagination 10 data per halaman

    $notifikasiTerlambat = 0; // sesuaikan dengan logikamu

    return view('pengangkutan', compact('detailPengangkutan', 'notifikasiTerlambat'));
}
public function show($id)
{
    $pengangkutan = \App\Models\Pengangkutan::with(['detail.limbah'])->findOrFail($id);
    $serahTerima = \App\Models\SerahTerima::where('pengangkutan_id', $id)->first();

    return view('bukti_serah_terima', compact('pengangkutan', 'serahTerima'));
}

public function downloadPdf($id)
{
    $pengangkutan = \App\Models\Pengangkutan::with(['detail.limbah'])->findOrFail($id);
    $serahTerima = \App\Models\SerahTerima::where('pengangkutan_id', $id)->first();

    $pdf = PDF::loadView('cetak', compact('pengangkutan', 'serahTerima'));
    return $pdf->download('bukti_serah_terima-' . $id . '.pdf');
}

}
