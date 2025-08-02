<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Pengangkutan;
use App\Models\Limbah;

class DetailPengangkutan extends Model
{
    protected $table = 'detail_pengangkutan';
    protected $fillable = ['pengangkutan_id', 'limbah_id', 'serah_terima_id'];

    public function limbah()
{
    return $this->belongsTo(Limbah::class, 'limbah_id');
}


public function pengangkutan()
{
    return $this->belongsTo(\App\Models\Pengangkutan::class, 'pengangkutan_id');
}
public function serahTerima()
{
    return $this->belongsTo(SerahTerima::class);
}
}
