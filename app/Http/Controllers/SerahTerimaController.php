<?php

namespace App\Http\Controllers;

use App\Models\SerahTerima;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;
use App\Models\DetailPengangkutan;
use App\Models\Limbah;
use App\Models\Pengangkutan;



class SerahTerimaController extends Controller
{
    // Simpan data serah terima awal dari Flutter (penyerah → pengangkut)
    public function store(Request $request)
{
    \Log::info('STORE METHOD DIPANGGIL', $request->all());
    $request->validate([
        'pengangkutan_id' => 'nullable|exists:pengangkutan,id',
        'nama_pengangkut' => 'required|string|max:255',
        'plat_nomor' => 'required|string|max:255',
        'foto_mobil' => 'required|image',
        'foto_pengangkut' => 'required|image',
        'ttd_penyerah' => 'required|image',
        'ttd_pengangkut' => 'required|image',
        'nama_penyerah' => 'nullable|string|max:255',
    ]);
    if (!$request->filled('pengangkutan_id')) {
        $pengangkutan = Pengangkutan::create([
            'tanggal_pengangkutan' => $request->tanggal_pengangkutan ?? now(),
            'waktu_pengangkutan' => $request->waktu_pengangkutan ?? now(), 
            'nama_penyerah' => $request->nama_penyerah,
        ]);
        $request->merge(['pengangkutan_id' => $pengangkutan->id]);
    }
    
    $uuid = Str::uuid();

    $data = SerahTerima::create([
        'uuid' => $uuid,
        'pengangkutan_id' => $request->pengangkutan_id,
        'nama_pengangkut' => $request->nama_pengangkut,
        'plat_nomor' => $request->plat_nomor,
        'foto_mobil' => $request->file('foto_mobil')->store("serah_terima/{$uuid}", 'public'),
        'foto_pengangkut' => $request->file('foto_pengangkut')->store("serah_terima/{$uuid}", 'public'),
        'ttd_penyerah' => $request->file('ttd_penyerah')->store("serah_terima/{$uuid}", 'public'),
        'ttd_pengangkut' => $request->file('ttd_pengangkut')->store("serah_terima/{$uuid}", 'public'),
    ]);

    // Simpan detail pengangkutan
if ($request->has('limbah_ids') && is_array($request->limbah_ids)) {
    foreach ($request->limbah_ids as $limbahId) {
        DetailPengangkutan::create([
            'pengangkutan_id' => $request->pengangkutan_id,
            'limbah_id' => $limbahId,
            'serah_terima_id' => $data->id,
        ]);
    }
}

    
    if ($request->filled('pengangkutan_id')) {
        $dataToUpdate = [];
    
        if ($request->filled('nama_penyerah')) {
            $dataToUpdate['nama_penyerah'] = $request->input('nama_penyerah');
        }
    
        if ($request->filled('nama_penerima')) {
            $dataToUpdate['nama_penerima'] = $request->input('nama_penerima');
        }
    
        if (!empty($dataToUpdate)) {
            Pengangkutan::where('id', $request->pengangkutan_id)->update($dataToUpdate);
        }
    }    
    

    // Cek apakah request AJAX atau form biasa
   // Cek kalau request dari Flutter / API
   if ($request->expectsJson() || $request->isJson() || $request->wantsJson()) {
    return response()->json([
        'message' => 'Data serah terima berhasil disimpan.',
        'uuid' => $data->uuid,
        'link_penerima' => url("/serah-terima/lanjut/{$data->uuid}")
    ], 201);
}

// Kalau dari web biasa (form browser)
return redirect("/serah-terima/lanjut/{$data->uuid}")
    ->with('success', 'Data serah terima berhasil disimpan.');
}

    // Form HTML untuk melengkapi data penerima (bisa diakses via HP/Laptop)
    public function formPenerima($uuid)
    {
        $serahTerima = SerahTerima::where('uuid', $uuid)->first();
    
        if (!$serahTerima) {
            return redirect()->back()->with('error', 'Data serah terima tidak ditemukan.');
        }
    
        return view('serah_terima.form_penerima', compact('serahTerima'));
    }
    

    // Simpan data penerima (penerima → pengangkut)
    public function submitPenerima(Request $request, $uuid)
{
    \Log::info('SubmitPenerima dipanggil');
    $serahTerima = SerahTerima::where('uuid', $uuid)->firstOrFail();

    $request->validate([
        'nama_penerima' => 'required|string|max:255',
        'plat_nomor_diterima' => 'required|string|max:255',
        'ttd_penerima' => 'required|string',
        'foto_bukti_limbah' => 'required|image',
    ]);

    if ($request->plat_nomor_diterima !== $serahTerima->plat_nomor) {
        return back()->withErrors(['plat_nomor_diterima' => 'Plat nomor tidak cocok dengan yang terdaftar.']);
    }

    // Simpan tanda tangan dari base64
    $ttdData = $request->ttd_penerima;
    if (preg_match('/^data:image\/(\w+);base64,/', $ttdData, $type)) {
        $ttdData = substr($ttdData, strpos($ttdData, ',') + 1);
        $type = strtolower($type[1]);
        $ttdData = base64_decode($ttdData);
    } else {
        return back()->with('error', 'Data tanda tangan tidak valid.');
    }

    $ttdFilename = 'ttd_penerima/' . $uuid . '_' . time() . '.' . $type;
    Storage::disk('public')->put($ttdFilename, $ttdData);

    $fotoPath = $request->file('foto_bukti_limbah')->store("foto_bukti_limbah", 'public');

    // Update serah terima
    $serahTerima->update([
        'plat_nomor_diterima' => $request->plat_nomor_diterima,
        'ttd_penerima' => $ttdFilename,
        'foto_bukti_limbah' => $fotoPath,
        'updated_at' => now()
    ]);

    // Update status limbah ke 'Selesai diangkut'
    \Log::info('Jumlah detail:', ['count' => $serahTerima->detailPengangkutan->count()]);
    foreach ($serahTerima->detailPengangkutan as $detail) {
        \Log::info('Detail:', ['limbah_id' => $detail->limbah_id]);
        
        $limbah = $detail->limbah;
        if ($limbah) {
            \Log::info('Update status limbah', ['id' => $limbah->id]);
            $limbah->update(['status' => 'Selesai diangkut']);
        } else {
            \Log::warning('Limbah tidak ditemukan untuk detail ID: ' . $detail->id);
        }
    }

    \Log::info('pengangkutan_id', ['id' => $serahTerima->pengangkutan_id]);


    if ($serahTerima->pengangkutan_id) {
        \Log::info('Update Pengangkutan dipanggil');
        Pengangkutan::where('id', $serahTerima->pengangkutan_id)->update([
            'nama_penerima' => $request->nama_penerima ?? 'Penerima Tidak Dikenal',
        ]);

    }

    return redirect()->back()->with('success', 'Data penerima berhasil disimpan.');
}
public function updateStatusPengangkutan($pengangkutanId)
{
    $serahTerima = SerahTerima::where('pengangkutan_id', $pengangkutanId)
        ->with('detailPengangkutan.limbah')
        ->first();

    if (!$serahTerima) {
        \Log::warning("Serah terima tidak ditemukan untuk pengangkutan_id $pengangkutanId");
        return;
    }

    \Log::info('Jumlah detail:', ['count' => $serahTerima->detailPengangkutan->count()]);

    foreach ($serahTerima->detailPengangkutan as $detail) {
        \Log::info('Proses update limbah:', ['detail_id' => $detail->id, 'limbah_id' => $detail->limbah_id]);

        if ($detail->limbah) {
            $detail->limbah->update(['status' => 'Selesai diangkut']);
            \Log::info('Berhasil update status limbah', ['limbah_id' => $detail->limbah->id]);
        } else {
            \Log::warning("Limbah tidak ditemukan untuk detail_pengangkutan ID {$detail->id}");
        }
    }
}
public function show($id)
{
    $pengangkutan = Pengangkutan::with(['detail.limbah'])->findOrFail($id);
    $serahTerima = SerahTerima::where('pengangkutan_id', $id)->first();
    return view('bukti_serah_terima', compact('pengangkutan', 'serahTerima'));
}

} 