<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('pelaporan_details', function (Blueprint $table) {
            $table->json('form_data')->nullable()->after('catatan');
            $table->string('nomor_pelaporan')->nullable()->after('file_name');
            $table->string('periode_pelaporan')->nullable()->after('periode');
        });
    }

    public function down(): void
    {
        Schema::table('pelaporan_details', function (Blueprint $table) {
            $table->dropColumn(['form_data', 'nomor_pelaporan', 'periode_pelaporan']);
        });
    }
};
