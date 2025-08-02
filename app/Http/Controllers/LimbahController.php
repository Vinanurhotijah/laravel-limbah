<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\Limbah;
use SimpleSoftwareIO\QrCode\Facades\QrCode;
use App\Models\InformasiRumahSakit; 
use App\Models\Pengangkutan; 


class LimbahController extends Controller
{
    // Tampilkan form input data limbah
    public function showForm()
    {
        return view('data.input_data');
    }


    // AJAX: Ambil kategori limbah berdasarkan nama limbah
    public function getKategori(Request $request)
{
    $namaLimbah = $request->query('nama');

    $limbah = DB::table('referensi_limbah')
        ->where('nama_limbah', 'LIKE', "%{$namaLimbah}%")
        ->first();

    return response()->json([
        'kategori' => $limbah ? $limbah->kategori : null
    ]);
}


    // ✅ AJAX: Autocomplete nama limbah (ditempatkan di luar fungsi getKategori!)
    public function autocompleteLimbah(Request $request)
    {
        $term = $request->get('term');
    
        $results = Limbah::where('nama_limbah', 'LIKE', "%{$term}%")->get();
    
        $data = [];
    
        foreach ($results as $limbah) {
            $data[] = [
                'label' => $limbah->nama_limbah,
                'value' => $limbah->nama_limbah,
                'kategori' => $limbah->kategori,
            ];
        }
    
        return response()->json($data);
    }
    
        // Simpan data limbah dari form
        public function saveData(Request $request)
    {
        $request->validate([
            'nama_limbah' => 'required',
            'unit' => 'required',
            'kategori' => 'required',
            'jumlah' => 'required|numeric',
            'status' => 'required',
            'tglPengemasan' => 'required|date',
            'waktuPengemasan' => 'required',
            'tglPengangkutan' => 'required|date',
            'waktuPengangkutan' => 'required',
        ]);

        // 1. Mapping kode awalan
        $kodeAwalan = [
            'B3-Infeksius' => 'INF',
            'B3-Farmasi' => 'FAR',
            'B3-Sitotoksik' => 'SIT',
            'B3-Patologi' => 'PAT',
            'B3-Kimia' => 'KIM',
            'Non-B3' => 'NB3',
        ];

        $kategori = $request->kategori;
        $prefix = $kodeAwalan[$kategori] ?? 'UNK';

        // 2. Buat kode barcode unik
        $kodeBarcode = $prefix . '-' . mt_rand(100000, 999999);

        // 3. Simpan data ke database
        Limbah::create([
            'nama_limbah' => $request->nama_limbah,
            'unit' => $request->unit,
            'kategori' => $kategori,
            'jumlah' => $request->jumlah,
            'status' => $request->status,
            'tgl_pengemasan' => $request->tglPengemasan,
            'waktu_pengemasan' => $request->waktuPengemasan,
            'tgl_pengangkutan' => $request->tglPengangkutan,
            'waktu_pengangkutan' => $request->waktuPengangkutan,
            'barcode' => $kodeBarcode,
        ]);

        return redirect('/data/input_data')->with('success', "Data berhasil disimpan. Kode: $kodeBarcode");
    }
    // Tampilkan semua data limbah di halaman Data Limbah
    public function index(Request $request)
{
    $query = Limbah::query();

    if ($request->has('search')) {
        $search = $request->search;
        $query->where('nama_limbah', 'like', "%{$search}%")
              ->orWhere('unit', 'like', "%{$search}%")
              ->orWhere('kategori', 'like', "%{$search}%");
    }

    $dataLimbah = $query->orderBy('created_at', 'desc')->paginate(10);

    return view('data.data_limbah', compact('dataLimbah'));
}


    // Hapus data
    public function destroy($id)
    {
        Limbah::findOrFail($id)->delete();
        return redirect()->route('limbah.index')->with('success', 'Data berhasil dihapus');
    }
    
   // Cetak label limbah 
   public function cetak($id)
   {
       $limbah = Limbah::findOrFail($id);   
    $informasi = InformasiRumahSakit::first(); // Ambil data rumah sakit (asumsi hanya 1 baris)

    $qrCode = QrCode::size(100)->generate($limbah->barcode); // QR dari barcode limbah

    return view('data.cetak_label', compact('limbah', 'informasi', 'qrCode'));
}

    // Tampilkan form edit
    public function edit($id)
    {
        $limbah = Limbah::findOrFail($id);
        return view('data.edit_limbah', compact('limbah')); // Pastikan file edit_limbah.blade.php ada
    }
    
    // Simpan perubahan
    public function update(Request $request, $id)
    {
        $request->validate([
            'nama_limbah' => 'required',
            'unit' => 'required',
            'kategori' => 'required',
            'jumlah' => 'required|numeric',
            'status' => 'required',
            'tglPengemasan' => 'required|date',
            'waktuPengemasan' => 'required',
            'tglPengangkutan' => 'required|date',
            'waktuPengangkutan' => 'required',
        ]);
        $limbah = Limbah::findOrFail($id);
        $limbah->update([
            'nama_limbah' => $request->nama_limbah,
            'unit' => $request->unit,
            'kategori' => $request->kategori,
            'jumlah' => $request->jumlah,
            'status' => $request->status,
            'tgl_pengemasan' => $request->tglPengemasan,
            'waktu_pengemasan' => $request->waktuPengemasan,
            'tgl_pengangkutan' => $request->tglPengangkutan,
            'waktu_pengangkutan' => $request->waktuPengangkutan,
        ]);
        return redirect()->route('limbah.index')->with('success', 'Data berhasil diperbarui');
    }
    public function storeReferensi(Request $request)
{

    DB::table('referensi_limbah')->insert([
        'kode' => $request->kode,
        'nama_limbah' => $request->nama_limbah,
        'kategori' => $request->kategori,
        'spesifikasi' => $request->spesifikasi,
        'created_at' => now(),
        'updated_at' => now(),
    ]);

    return redirect()->back()->with('success', 'Limbah baru berhasil ditambahkan.');
}
public function cekBarcode($barcode)
{
    \Log::info("Barcode diterima: " . $barcode); // Tambahkan log
    $data = Limbah::where('barcode', $barcode)->first();

    if ($data) {
        return response()->json($data);
    } else {
        return response()->json(['message' => 'Data tidak ditemukan'], 404);
    }
}
public function updateStatus(Request $request)
{
    $barcode = $request->input('barcode');
    $statusBaru = $request->input('status');

    $limbah = Limbah::where('barcode', $barcode)->first();

    if (!$limbah) {
        return response()->json(['message' => 'Data tidak ditemukan'], 404);
    }

    $limbah->status = $statusBaru;
    $limbah->save();

    return response()->json(['message' => 'Status berhasil diperbarui']);
}
public function pengangkutan()
{
    return $this->belongsTo(Pengangkutan::class);
}


}