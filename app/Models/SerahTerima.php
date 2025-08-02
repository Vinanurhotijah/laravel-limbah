<?php 

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class SerahTerima extends Model
{
    use HasFactory;

    protected $table = 'serah_terima';

    protected $fillable = [
        'uuid',
        'nama_pengangkut',
        'plat_nomor',
        'foto_mobil',
        'foto_pengangkut',
        'ttd_penyerah',
        'ttd_pengangkut',
        'plat_nomor_diterima',
        'ttd_penerima',
        'foto_bukti_limbah',
        'status',
        'pengangkutan_id'
    ];

    public function detailPengangkutan()
    {
        return $this->hasMany(DetailPengangkutan::class, 'serah_terima_id');
    }
    public function pengangkutan()
{
    return $this->belongsTo(Pengangkutan::class);
}

}
