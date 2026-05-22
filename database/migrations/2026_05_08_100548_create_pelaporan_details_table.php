<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
{
        Schema::create('pelaporan_details', function (Blueprint $table) {
            $table->id();
            $table->foreignId('perusahaan_id')->constrained('perusahaan_pelaporans')->onDelete('cascade');
            $table->foreignId('jenis_laporan_id')->constrained('jenis_laporans')->onDelete('cascade');
            $table->string('periode'); // misal: 2026-01, 2026-Q1, 2026
            $table->string('periode_pelaporan')->nullable();
            $table->string('nomor_pelaporan')->nullable();
            $table->date('tanggal_lapor')->nullable();
            $table->json('form_data')->nullable();
            $table->string('status')->default('belum'); // belum, sudah, terlewat
            $table->text('catatan')->nullable();
            $table->string('file_path')->nullable();
            $table->string('file_name')->nullable();
            $table->timestamps();
            
            $table->unique(['perusahaan_id', 'jenis_laporan_id', 'periode'], 'unique_pelaporan');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pelaporan_details');
    }
};