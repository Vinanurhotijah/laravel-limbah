<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('serah_terima', function (Blueprint $table) {
            $table->id();
            $table->uuid('uuid')->unique();
            $table->string('nama_pengangkut');
            $table->string('plat_nomor');
            $table->string('foto_mobil');
            $table->string('foto_pengangkut');
            $table->string('ttd_penyerah');
            $table->string('ttd_pengangkut');

            // Data penerima di tempat pembuangan
            $table->string('plat_nomor_diterima')->nullable();
            $table->string('ttd_penerima')->nullable();
            $table->string('foto_bukti_limbah')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('serah_terima');
    }
};
