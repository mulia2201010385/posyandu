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
        Schema::create('hasils', function (Blueprint $table) {
            $table->id();
            $table->foreignId('id_remaja')->constrained('remajas')->onDelete('cascade');
            $table->string('banjar');
            $table->string('nama');
            $table->string('nik');
            $table->string('tgl_lahir');
            $table->string('tgl_posyandu');
            $table->decimal('bb');
            $table->decimal('tb');
            $table->integer('ttd1');
            $table->integer('ttd2');
            $table->decimal('lila');
            $table->decimal('lp');
            $table->decimal('imt');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('hasil_posyandus');
    }
};