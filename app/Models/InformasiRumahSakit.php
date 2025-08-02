<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class InformasiRumahSakit extends Model
{
    use HasFactory;

    protected $fillable = [
        'nama_rs',
        'alamat',
        'telepon',
        'email',
        'no_izin_limbah',
    ];
}
