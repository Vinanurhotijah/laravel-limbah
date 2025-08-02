<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Pengangkutan;

class CetakSerahTerimaController extends Controller
{
    public function cetak($id)
    {
        $pengangkutan = Pengangkutan::with(['detailPengangkutan.limbah'])->findOrFail($id);
        return view('serah-terima.cetak', compact('pengangkutan'));
    }
}
