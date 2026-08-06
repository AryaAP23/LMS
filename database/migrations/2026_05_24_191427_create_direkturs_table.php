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
        Schema::create('direkturs', function (Blueprint $table) {
            $table->id('uid');
            $table->string('nama');
            $table->string('jabatan');
            $table->string('nik')->unique();
            $table->string('ttd_path')->nullable();
            $table->string('logo_atas_kiri_path')->nullable();
            $table->string('logo_atas_kanan_path')->nullable();
            $table->string('logo_background_path')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('direkturs');
    }
};
