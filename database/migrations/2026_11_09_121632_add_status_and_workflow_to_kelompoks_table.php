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
        Schema::table('kelompoks', function (Blueprint $table) {
            $table->string('status')->default('Aktif')->after('keterangan');
            $table->text('keterangan_status')->nullable()->after('status');
            $table->date('tanggal_pengesahan')->nullable()->after('keterangan_status');
            $table->date('tanggal_status_berubah')->nullable()->after('tanggal_pengesahan');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('kelompoks', function (Blueprint $table) {
            $table->dropColumn(['status', 'keterangan_status', 'tanggal_pengesahan', 'tanggal_status_berubah']);
        });
    }
};
