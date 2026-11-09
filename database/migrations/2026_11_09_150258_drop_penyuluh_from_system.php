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
        if (Schema::hasColumn('kelompoks', 'penyuluh_id')) {
            Schema::table('kelompoks', function (Blueprint $table) {
                $table->dropForeign(['penyuluh_id']);
                $table->dropColumn('penyuluh_id');
            });
        }

        if (Schema::hasTable('penyuluhs')) {
            Schema::dropIfExists('penyuluhs');
        }

        Schema::table('riwayat_registrasis', function (Blueprint $table) {
            $columnsToDrop = [];
            if (Schema::hasColumn('riwayat_registrasis', 'catatan_penyuluh')) {
                $columnsToDrop[] = 'catatan_penyuluh';
            }
            if (Schema::hasColumn('riwayat_registrasis', 'tanggal_verifikasi_penyuluh')) {
                $columnsToDrop[] = 'tanggal_verifikasi_penyuluh';
            }
            if (! empty($columnsToDrop)) {
                $table->dropColumn($columnsToDrop);
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::create('penyuluhs', function (Blueprint $table) {
            $table->id();
            $table->string('nama_penyuluh');
            $table->timestamps();
        });

        Schema::table('kelompoks', function (Blueprint $table) {
            $table->foreignId('penyuluh_id')->nullable()->constrained('penyuluhs')->nullOnDelete();
        });

        Schema::table('riwayat_registrasis', function (Blueprint $table) {
            $table->text('catatan_penyuluh')->nullable()->after('status_pengajuan');
            $table->timestamp('tanggal_verifikasi_penyuluh')->nullable()->after('catatan_penolakan');
        });
    }
};
