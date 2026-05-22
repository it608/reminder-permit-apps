<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('perizinans', function (Blueprint $table) {
            $table->timestamp('expiry_notified_3month')->nullable();
            $table->timestamp('expiry_notified_2month_last')->nullable();
            $table->timestamp('expiry_notified_1month')->nullable();
        });
    }

    public function down()
    {
        Schema::table('perizinans', function (Blueprint $table) {
            $table->dropColumn([
                'expiry_notified_3month',
                'expiry_notified_2month_last',
                'expiry_notified_1month'
            ]);
        });
    }
};