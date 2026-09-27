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
        Schema::create('riwayat_registrasis', function (Blueprint $table) {
            $table->id();
            $table->foreignId('kelompok_id')->constrained('kelompoks')->cascadeOnDelete();
            $table->string('jenis_permohonan')->nullable();
            $table->date('tanggal_pengajuan')->nullable();
            $table->string('status_pengajuan')->default('Proses');
            $table->string('berkas_berita_acara')->nullable();
            $table->string('berkas_sk_kelurahan')->nullable();
            $table->string('berkas_keterangan_usaha')->nullable();
            $table->string('berkas_profil_dokumentasi')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('riwayat_registrasis');
    }
};
