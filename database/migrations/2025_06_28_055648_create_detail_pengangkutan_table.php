<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('detail_pengangkutan', function (Blueprint $table) {
            $table->id();

            // Foreign key ke tabel pengangkutan
            $table->unsignedBigInteger('pengangkutan_id');
            $table->foreign('pengangkutan_id')
                  ->references('id')
                  ->on('pengangkutan')
                  ->onDelete('cascade');

            // Foreign key ke tabel limbah
            $table->unsignedBigInteger('limbah_id');
            $table->foreign('limbah_id')
                  ->references('id')
                  ->on('limbah')
                  ->onDelete('cascade');

            // Foreign key ke tabel serah_terima
            $table->unsignedBigInteger('serah_terima_id')->nullable(); // Tambahan
            $table->foreign('serah_terima_id')
                  ->references('id')
                  ->on('serah_terima')
                  ->onDelete('set null');

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('detail_pengangkutan');
    }
};
