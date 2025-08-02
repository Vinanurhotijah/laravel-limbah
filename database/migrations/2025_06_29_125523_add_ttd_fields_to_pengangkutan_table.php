<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('pengangkutan', function (Blueprint $table) {
            $table->string('ttd_penyerah')->nullable()->after('penerima');
            $table->string('ttd_penerima')->nullable()->after('ttd_penyerah');
        });
    }

    public function down(): void
    {
        Schema::table('pengangkutan', function (Blueprint $table) {
            $table->dropColumn(['ttd_penyerah', 'ttd_penerima']);
        });
    }
};
