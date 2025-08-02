<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ReferensiLimbah extends Model
{
    protected $table = 'referensi_limbah';

    protected $fillable = [
        'kode_limbah',
        'nama_limbah',
        'kategori',
        'spesifikasi',
    ];
}
