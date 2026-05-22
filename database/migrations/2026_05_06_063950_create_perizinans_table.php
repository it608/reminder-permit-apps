<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('perizinans', function (Blueprint $table) {
            $table->id();
            $table->string('kbli');
            $table->string('perusahaan');
            $table->string('no_perizinan')->unique();
            $table->date('tgl_perizinan');
            $table->date('masa_berlaku_sampai');
            $table->string('instansi_penerbit');
            $table->date('deadline_perpanjangan');
            $table->text('keterangan')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('perizinans');
    }
};