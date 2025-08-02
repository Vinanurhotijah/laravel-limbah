<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\InformasiRumahSakit;


class InformasiRumahSakitController extends Controller
{
    public function index()
    {
        $data = InformasiRumahSakit::latest()->first();
        return view('pengaturan.informasi_rumahsakit', compact('data'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_rs' => 'required',
            'alamat' => 'required',
            'telepon' => 'required',
            'email' => 'required',
            'no_izin_limbah' => 'required',
        ]);

        InformasiRumahSakit::create($request->all());

        return redirect()->back()->with('success', 'Data berhasil disimpan!');
    }
    public function edit()
{
    $informasi = InformasiRumahSakit::first(); // ambil satu-satunya data
    return view('pengaturan.edit_info', compact('informasi'));
}

public function update(Request $request)
{
    $informasi = InformasiRumahSakit::first(); // tetap ambil satu data
    $informasi->update($request->all());

    return redirect()->route('informasi_rs.index')->with('success', 'Data berhasil diperbarui!');
}

}