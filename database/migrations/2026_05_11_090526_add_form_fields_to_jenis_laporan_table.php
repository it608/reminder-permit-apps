<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('jenis_laporans', function (Blueprint $table) {
            $table->json('form_fields')->nullable()->after('keterangan');
            $table->string('periode_format')->default('triwulan')->after('frekuensi'); // triwulan, semester, tahunan, bulanan
        });
    }

    public function down(): void
    {
        Schema::table('jenis_laporans', function (Blueprint $table) {
            $table->dropColumn(['form_fields', 'periode_format']);
        });
    }
};
