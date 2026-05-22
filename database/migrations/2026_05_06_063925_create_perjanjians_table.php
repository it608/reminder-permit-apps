<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('perjanjians', function (Blueprint $table) {
            $table->id();
            $table->string('pihak_pertama');
            $table->string('pihak_kedua');
            $table->text('obyek_perjanjian');
            $table->date('tgl_perjanjian');
            $table->string('jangka_waktu');
            $table->date('deadline_perpanjangan');
            $table->text('keterangan')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('perjanjians');
    }
};