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
        Schema::create('pelaku_usahas', function (Blueprint $table) {
            $table->id();
            $table->string('nik')->unique();
            $table->string('no_kk')->nullable();
            $table->string('no_kartu_kusuka')->unique()->nullable();
            $table->string('no_bpjs_ketenagakerjaan')->unique()->nullable();
            $table->string('nama');
            $table->string('profesi')->default('Pembudidaya');
            $table->string('alamat_jalan')->nullable();
            $table->string('rt')->nullable();
            $table->string('kelurahan')->nullable();
            $table->string('no_hp')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pelaku_usahas');
    }
};
