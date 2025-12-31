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
        Schema::create('surats', function (Blueprint $table) {
            $table->id();
            // $table->string('nomor_surat')->nullable();
            // $table->string('tahun_surat')->nullable();
            // $table->string('kasi')->nullable();
            // $table->string('nama_pihak2')->nullable();
            $table->string('banjar')->nullable();
            $table->string('tgl')->nullable();
            $table->string('waktu')->nullable();
            $table->string('petugas')->nullable();
            $table->string('keterangan')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('surats');
    }
};
