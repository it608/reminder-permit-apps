<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('jenis_laporans', function (Blueprint $table) {
            $table->id();
            $table->string('kategori');
            $table->string('nama_laporan');
            $table->string('periode_format')->default('bulanan'); // bulanan, triwulan, tahunan
            $table->json('form_fields')->nullable(); // field dinamis untuk form
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('jenis_laporans');
    }
};