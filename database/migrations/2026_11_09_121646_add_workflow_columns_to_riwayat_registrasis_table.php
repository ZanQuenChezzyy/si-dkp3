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
            $table->text('catatan_penyuluh')->nullable()->after('status_pengajuan');
            $table->text('catatan_staf')->nullable()->after('catatan_penyuluh');
            $table->text('catatan_kabid')->nullable()->after('catatan_staf');
            $table->text('catatan_penolakan')->nullable()->after('catatan_kabid');
            $table->timestamp('tanggal_verifikasi_penyuluh')->nullable()->after('catatan_penolakan');
            $table->timestamp('tanggal_verifikasi_staf')->nullable()->after('tanggal_verifikasi_penyuluh');
            $table->timestamp('tanggal_persetujuan_kabid')->nullable()->after('tanggal_verifikasi_staf');
            $table->timestamp('tanggal_ttd_kadis')->nullable()->after('tanggal_persetujuan_kabid');
            $table->string('nomor_sk')->nullable()->after('tanggal_ttd_kadis');
            $table->string('berkas_sk_final')->nullable()->after('nomor_sk');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('riwayat_registrasis', function (Blueprint $table) {
            $table->dropColumn([
                'catatan_penyuluh',
                'catatan_staf',
                'catatan_kabid',
                'catatan_penolakan',
                'tanggal_verifikasi_penyuluh',
                'tanggal_verifikasi_staf',
                'tanggal_persetujuan_kabid',
                'tanggal_ttd_kadis',
                'nomor_sk',
                'berkas_sk_final',
            ]);
        });
    }
};
