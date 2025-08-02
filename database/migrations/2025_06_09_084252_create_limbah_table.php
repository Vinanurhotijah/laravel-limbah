<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('limbah', function (Blueprint $table) {
            $table->id();
            $table->string('nama_limbah');
            $table->string('unit');
            $table->string('kategori');
            $table->float('jumlah');
            $table->string('status');
            $table->date('tgl_pengemasan');
            $table->time('waktu_pengemasan');
            $table->date('tgl_pengangkutan');
            $table->time('waktu_pengangkutan');
            $table->string('barcode');
            $table->timestamps();
        });
        
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('limbah');
    }
};
