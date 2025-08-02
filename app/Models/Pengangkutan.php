<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\DetailPengangkutan;
use App\Models\Limbah;

class Pengangkutan extends Model
{
    protected $table = 'pengangkutan';
    protected $fillable = [
        'tanggal_pengangkutan',
        'nama_penyerah',
        'nama_penerima',
        'status',
        'bukti_serah_terima',
        'catatan',
        'waktu_pengangkutan',
    ];

    public function detail()
{
    return $this->hasMany(\App\Models\DetailPengangkutan::class, 'pengangkutan_id');
}
public function limbah()
{
    return $this->belongsToMany(Limbah::class, 'detail_pengangkutan', 'pengangkutan_id', 'limbah_id');
}

}
