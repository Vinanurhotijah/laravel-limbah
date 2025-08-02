<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\ReferensiLimbah;

class Limbah extends Model
{
    protected $table = 'limbah';
    use HasFactory;

    protected $fillable = [
        'nama_limbah',
        'unit',
        'kategori',
        'jumlah',
        'status',
        'tgl_pengemasan',
        'waktu_pengemasan',
        'tgl_pengangkutan',
        'waktu_pengangkutan',
        'barcode',
    ];
    public function pengangkutan()
{
    return $this->belongsToMany(Pengangkutan::class, 'detail_pengangkutan', 'limbah_id', 'pengangkutan_id');
}

public function detailPengangkutan()
{
    return $this->hasMany(DetailPengangkutan::class);
}

// atau jika hanya satu pengangkutan per limbah:
public function detailPengangkutanTerakhir()
{
    return $this->hasOne(DetailPengangkutan::class)->latestOfMany();
}

 // app/Models/Limbah.php
public function referensi_limbah()
{
    return $this->belongsTo(\App\Models\ReferensiLimbah::class, 'nama_limbah', 'nama_limbah');
}   
}
