<?php

use App\Models\AnggotaKelompok;
use App\Models\Kelompok;
use App\Models\PelakuUsaha;
use App\Models\Profesi;
use App\Models\RiwayatRegistrasi;
use App\Models\User;
use Database\Seeders\ProfesiSeeder;
use Database\Seeders\UserRolePermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->seed(ProfesiSeeder::class);
    $this->seed(UserRolePermissionSeeder::class);
});

test('aturan 1: validasi mutasi kelompok hanya bisa diajukan setelah minimal 1 tahun registrasi', function () {
    // Kelompok baru daftar (1 bulan lalu)
    $kelompokBaru = Kelompok::create([
        'nama_kelompok' => 'Pokdakan Baru Sebulan',
        'status' => 'Aktif',
        'tanggal_pengesahan' => now()->subMonths(1),
    ]);

    expect($kelompokBaru->canRequestMutation())->toBeFalse()
        ->and($kelompokBaru->sisaHariMenujuMutasi())->toBeGreaterThan(300);

    // Kelompok sudah terdaftar 13 bulan lalu
    $kelompokSenior = Kelompok::create([
        'nama_kelompok' => 'Pokdakan Senior Mandiri',
        'status' => 'Aktif',
        'tanggal_pengesahan' => now()->subMonths(13),
    ]);

    expect($kelompokSenior->canRequestMutation())->toBeTrue()
        ->and($kelompokSenior->sisaHariMenujuMutasi())->toBe(0);

    // Kelompok tidak aktif tidak boleh mengajukan mutasi
    $kelompokSenior->update(['status' => 'Tidak Aktif']);
    expect($kelompokSenior->canRequestMutation())->toBeFalse();
});

test('aturan 3: kelompok tidak aktif tetap tersimpan dengan keterangan, dan kelompok bubar dihapus dari sistem', function () {
    $kelompok = Kelompok::create([
        'nama_kelompok' => 'Pokdakan Danau Lestari',
        'status' => 'Aktif',
    ]);

    // 1. Ubah ke Tidak Aktif dengan keterangan
    $kelompok->update([
        'status' => 'Tidak Aktif',
        'keterangan_status' => 'Budidaya vakum sementara karena perbaikan kolam.',
        'tanggal_status_berubah' => now(),
    ]);

    expect($kelompok->fresh()->status)->toBe('Tidak Aktif')
        ->and($kelompok->fresh()->keterangan_status)->toBe('Budidaya vakum sementara karena perbaikan kolam.');

    // 2. Jika Bubar: data dihapus dari sistem
    $id = $kelompok->id;
    $kelompok->delete();

    expect(Kelompok::find($id))->toBeNull();
});

test('alur verifikasi berjenjang berjalan dari penyuluh hingga ttd kadis dan pengesahan', function () {
    $admin = User::where('email', 'admin@starter.com')->first();
    $this->actingAs($admin);

    $kelompok = Kelompok::create([
        'nama_kelompok' => 'Pokdakan Sejahtera',
        'status' => 'Aktif',
    ]);

    $ketuaProfesi = Profesi::where('nama_profesi', 'like', '%Ketua%')->first();
    $pelakuKetua = PelakuUsaha::create([
        'nik' => '6474019999999999',
        'nama' => 'Pak Ketua',
        'profesi_id' => $ketuaProfesi->id,
    ]);

    AnggotaKelompok::create([
        'kelompok_id' => $kelompok->id,
        'pelaku_usaha_id' => $pelakuKetua->id,
        'jabatan' => 'Ketua',
    ]);

    // 1. Berkas masuk -> Verifikasi Lapangan (Penyuluh)
    $riwayat = RiwayatRegistrasi::create([
        'kelompok_id' => $kelompok->id,
        'jenis_permohonan' => 'Registrasi Baru',
        'tanggal_pengajuan' => now(),
        'status_pengajuan' => 'Verifikasi Lapangan',
    ]);

    expect($riwayat->status_pengajuan)->toBe('Verifikasi Lapangan');

    // 2. Penyuluh cek lapangan -> Lolos ke Verifikasi Staf Kantor
    $riwayat->update([
        'status_pengajuan' => 'Verifikasi Staf',
        'catatan_penyuluh' => 'Cek lokasi kolam dan anggota valid.',
        'tanggal_verifikasi_penyuluh' => now(),
    ]);

    expect($riwayat->fresh()->status_pengajuan)->toBe('Verifikasi Staf')
        ->and($riwayat->fresh()->catatan_penyuluh)->not->toBeNull();

    // 3. Staf Kantor periksa berkas -> Lolos ke Persetujuan Kabid
    $riwayat->update([
        'status_pengajuan' => 'Persetujuan Kabid',
        'catatan_staf' => 'Administrasi berita acara dan KTP sesuai.',
        'tanggal_verifikasi_staf' => now(),
    ]);

    expect($riwayat->fresh()->status_pengajuan)->toBe('Persetujuan Kabid')
        ->and($riwayat->fresh()->catatan_staf)->not->toBeNull();

    // 4. Kabid telaah & setujui -> Lolos ke TTD Kadis
    $riwayat->update([
        'status_pengajuan' => 'Menunggu TTD Kadis',
        'catatan_kabid' => 'Disetujui untuk penerbitan SK.',
        'tanggal_persetujuan_kabid' => now(),
    ]);

    expect($riwayat->fresh()->status_pengajuan)->toBe('Menunggu TTD Kadis')
        ->and($riwayat->fresh()->catatan_kabid)->not->toBeNull();

    // 5. Kadis menandatangani SK -> Selesai
    $riwayat->update([
        'status_pengajuan' => 'Selesai',
        'nomor_sk' => '523/001/DKP3/2026',
        'tanggal_ttd_kadis' => now(),
    ]);
    $kelompok->update([
        'status' => 'Aktif',
        'no_registrasi' => '523/001/DKP3/2026',
        'tanggal_pengesahan' => now(),
    ]);

    expect($riwayat->fresh()->status_pengajuan)->toBe('Selesai')
        ->and($riwayat->fresh()->nomor_sk)->toBe('523/001/DKP3/2026')
        ->and($kelompok->fresh()->no_registrasi)->toBe('523/001/DKP3/2026')
        ->and($kelompok->fresh()->tanggal_pengesahan)->not->toBeNull();
});

test('aturan 4: role dan permission spatie berfungsi dengan baik untuk masing-masing peran', function () {
    $admin = User::where('email', 'admin@starter.com')->first();
    $staf = User::where('email', 'staf@dkp3.bontang.go.id')->first();
    $penyuluh = User::where('email', 'penyuluh@dkp3.bontang.go.id')->first();
    $kabid = User::where('email', 'kabid@dkp3.bontang.go.id')->first();
    $kadis = User::where('email', 'kadis@dkp3.bontang.go.id')->first();

    // Admin memiliki seluruh permission
    expect($admin->can('Verifikasi Lapangan Pokdakan'))->toBeTrue()
        ->and($admin->can('Verifikasi Berkas Pokdakan'))->toBeTrue()
        ->and($admin->can('Persetujuan Kabid Pokdakan'))->toBeTrue()
        ->and($admin->can('TTD Kadis Pokdakan'))->toBeTrue()
        ->and($admin->can('Rekap Laporan Pokdakan'))->toBeTrue()
        ->and($admin->can('Kelola Status Kelompok'))->toBeTrue();

    // Penyuluh hanya verifikasi lapangan
    expect($penyuluh->can('Verifikasi Lapangan Pokdakan'))->toBeTrue()
        ->and($penyuluh->can('Persetujuan Kabid Pokdakan'))->toBeFalse()
        ->and($penyuluh->can('TTD Kadis Pokdakan'))->toBeFalse();

    // Staf Pembudidaya
    expect($staf->can('Verifikasi Berkas Pokdakan'))->toBeTrue()
        ->and($staf->can('Finalisasi Registrasi Pokdakan'))->toBeTrue()
        ->and($staf->can('Kelola Status Kelompok'))->toBeTrue()
        ->and($staf->can('Rekap Laporan Pokdakan'))->toBeTrue();

    // Kabid
    expect($kabid->can('Persetujuan Kabid Pokdakan'))->toBeTrue()
        ->and($kabid->can('TTD Kadis Pokdakan'))->toBeFalse();

    // Kadis
    expect($kadis->can('TTD Kadis Pokdakan'))->toBeTrue();
});
