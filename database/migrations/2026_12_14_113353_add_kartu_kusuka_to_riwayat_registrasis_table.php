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
        Schema::table('riwayat_registrasis', function (Blueprint $table) {
            $table->string('nomor_kartu_kusuka')->nullable()->after('nomor_sk');
            $table->string('berkas_kartu_kusuka')->nullable()->after('berkas_sk_final');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('riwayat_registrasis', function (Blueprint $table) {
            $table->dropColumn([
                'nomor_kartu_kusuka',
                'berkas_kartu_kusuka',
            ]);
        });
    }
};
