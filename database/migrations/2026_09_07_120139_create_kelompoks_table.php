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
        Schema::create('kelompoks', function (Blueprint $table) {
            $table->id();
            $table->string('nama_kelompok');
            $table->string('no_registrasi')->nullable();
            $table->string('alamat_sekretariat')->nullable();
            $table->string('rt')->nullable();
            $table->string('kelurahan')->nullable();
            $table->string('kecamatan')->nullable();
            $table->string('kota')->default('Bontang');
            $table->string('titik_koordinat')->nullable();
            $table->date('tanggal_didirikan')->nullable();
            $table->string('bidang_usaha')->nullable();
            $table->string('jenis_usaha')->nullable();
            $table->text('keterangan')->nullable();
            $table->foreignId('penyuluh_id')->nullable()->constrained('penyuluhs')->nullOnDelete();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('kelompoks');
    }
};
