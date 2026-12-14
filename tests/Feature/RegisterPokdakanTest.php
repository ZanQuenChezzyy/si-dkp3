<?php

use App\Livewire\RegisterPokdakan;
use App\Models\AnggotaKelompok;
use App\Models\Kelompok;
use App\Models\KolamBudidaya;
use App\Models\PelakuUsaha;
use App\Models\Profesi;
use App\Models\RiwayatRegistrasi;
use Database\Seeders\ProfesiSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->seed(ProfesiSeeder::class);
});

test('halaman registrasi pokdakan dapat dibuka dan menggunakan label jabatan serta luasan kolam', function () {
    $response = $this->get('/register');

    $response->assertStatus(200)
        ->assertSee('Dinas Ketahanan Pangan, Perikanan, dan Pertanian')
        ->assertSee('Sistem Pendaftaran Pokdakan')
        ->assertSee('Jabatan')
        ->assertSee('Daftar Luasan Kolam Budidaya');
});

test('validasi mewajibkan minimal satu personil dengan jabatan ketua', function () {
    $anggotaProfesi = Profesi::where('nama_profesi', 'like', '%Anggota%')->first();

    Livewire::test(RegisterPokdakan::class)
        ->set('nama_kelompok', 'Kelompok Berkah Jaya')
        ->set('bidang_usaha', 'Pembesaran')
        ->set('jenis_usaha', 'Nila')
        ->call('nextStep') // Step 1 -> Step 2
        ->assertSet('currentStep', 2)
        ->set('anggota', [
            [
                'nik' => '1234567890123456',
                'no_kk' => '1234567890123456',
                'nama' => 'Budi Santoso',
                'profesi_id' => $anggotaProfesi->id,
                'no_hp' => '081234567890',
                'alamat_jalan' => 'Jl. Ikan Mas',
                'rt' => '01',
                'kelurahan' => 'Bontang Lestari',
            ],
        ])
        ->call('nextStep')
        ->assertHasErrors(['anggota']);
});

test('validasi langkah 3 mewajibkan data daftar luasan kolam budidaya', function () {
    $ketuaProfesi = Profesi::where('nama_profesi', 'like', '%Ketua%')->first();

    Livewire::test(RegisterPokdakan::class)
        ->set('nama_kelompok', 'Pokdakan Kolam Uji')
        ->set('bidang_usaha', 'Pembesaran')
        ->set('jenis_usaha', 'Ikan Nila')
        ->call('nextStep')
        ->assertSet('currentStep', 2)
        ->set('anggota', [
            [
                'nik' => '6474010101010011',
                'no_kk' => '6474010101010099',
                'nama' => 'Slamet Ketua',
                'profesi_id' => $ketuaProfesi->id,
                'no_hp' => '081234567890',
                'alamat_jalan' => 'Jl. Kolam No. 1',
                'rt' => '02',
                'kelurahan' => 'Tanjung Laut',
            ],
        ])
        ->call('nextStep')
        ->assertSet('currentStep', 3)
        ->set('kolam', [
            [
                'nama_kolam' => '',
                'luas_kolam' => '',
                'komoditas_budidaya' => '',
                'rata_rata_produksi_per_bulan' => '',
            ],
        ])
        ->call('nextStep')
        ->assertHasErrors([
            'kolam.0.nama_kolam',
            'kolam.0.luas_kolam',
            'kolam.0.komoditas_budidaya',
            'kolam.0.rata_rata_produksi_per_bulan',
        ]);
});

test('registrasi pokdakan berhasil menyimpan data pengurus, daftar luasan kolam budidaya, dan riwayat registrasi', function () {
    $ketuaProfesi = Profesi::where('nama_profesi', 'like', '%Ketua%')->first();
    $anggotaProfesi = Profesi::where('nama_profesi', 'like', '%Anggota%')->first();

    Livewire::test(RegisterPokdakan::class)
        ->set('nama_kelompok', 'Pokdakan Samudra Mandiri')
        ->set('bidang_usaha', 'Budidaya Lele')
        ->set('jenis_usaha', 'Lele Sangkuriang')
        ->set('alamat_sekretariat', 'Jl. Samudra No. 5')
        ->set('rt_kelompok', '05')
        ->set('kelurahan_kelompok', 'Tanjung Laut')
        ->set('kecamatan', 'Bontang Selatan')
        ->call('nextStep')
        ->assertSet('currentStep', 2)
        ->set('anggota', [
            [
                'nik' => '6474010101010001',
                'no_kk' => '6474010101019999',
                'nama' => 'Haji Mansur (Ketua)',
                'profesi_id' => $ketuaProfesi->id,
                'no_hp' => '081111111111',
                'alamat_jalan' => 'Jl. Samudra No. 5',
                'rt' => '05',
                'kelurahan' => 'Tanjung Laut',
            ],
            [
                'nik' => '6474010202020002',
                'no_kk' => '6474010202028888',
                'nama' => 'Agus Budiman (Anggota)',
                'profesi_id' => $anggotaProfesi->id,
                'no_hp' => '082222222222',
                'alamat_jalan' => 'Jl. Samudra No. 7',
                'rt' => '05',
                'kelurahan' => 'Tanjung Laut',
            ],
        ])
        ->call('nextStep')
        ->assertSet('currentStep', 3)
        ->set('kolam', [
            [
                'nama_kolam' => 'Kolam Bioflok 1',
                'luas_kolam' => '150.5',
                'komoditas_budidaya' => 'Lele Sangkuriang',
                'rata_rata_produksi_per_bulan' => '320',
            ],
            [
                'nama_kolam' => 'Kolam Terpal 2',
                'luas_kolam' => '80',
                'komoditas_budidaya' => 'Ikan Nila',
                'rata_rata_produksi_per_bulan' => '180.5',
            ],
        ])
        ->call('nextStep')
        ->assertSet('currentStep', 4)
        ->call('submit')
        ->assertHasNoErrors();

    // Verifikasi Kelompok tersimpan
    $kelompok = Kelompok::where('nama_kelompok', 'Pokdakan Samudra Mandiri')->first();
    expect($kelompok)->not->toBeNull();

    // Verifikasi Pelaku Usaha tersimpan dengan relasi profesi_id
    $pelakuKetua = PelakuUsaha::where('nik', '6474010101010001')->first();
    expect($pelakuKetua)->not->toBeNull()
        ->and($pelakuKetua->profesi_id)->toBe($ketuaProfesi->id);

    $pelakuAnggota = PelakuUsaha::where('nik', '6474010202020002')->first();
    expect($pelakuAnggota)->not->toBeNull()
        ->and($pelakuAnggota->profesi_id)->toBe($anggotaProfesi->id);

    // Verifikasi AnggotaKelompok
    $anggotaKelompokKetua = AnggotaKelompok::where('kelompok_id', $kelompok->id)
        ->where('pelaku_usaha_id', $pelakuKetua->id)
        ->first();
    expect($anggotaKelompokKetua)->not->toBeNull()
        ->and($anggotaKelompokKetua->jabatan)->toBe('Ketua');

    $anggotaKelompokAnggota = AnggotaKelompok::where('kelompok_id', $kelompok->id)
        ->where('pelaku_usaha_id', $pelakuAnggota->id)
        ->first();
    expect($anggotaKelompokAnggota)->not->toBeNull()
        ->and($anggotaKelompokAnggota->jabatan)->toBe('Anggota');

    // Verifikasi Daftar Luasan Kolam Budidaya tersimpan
    $kolams = KolamBudidaya::where('kelompok_id', $kelompok->id)->orderBy('id')->get();
    expect($kolams)->toHaveCount(2)
        ->and($kolams[0]->nama_kolam)->toBe('Kolam Bioflok 1')
        ->and((float) $kolams[0]->luas_kolam)->toBe(150.5)
        ->and($kolams[0]->komoditas_budidaya)->toBe('Lele Sangkuriang')
        ->and((float) $kolams[0]->rata_rata_produksi_per_bulan)->toBe(320.0)
        ->and($kolams[1]->nama_kolam)->toBe('Kolam Terpal 2')
        ->and((float) $kolams[1]->luas_kolam)->toBe(80.0);

    // Verifikasi Riwayat Registrasi masuk tahap 1: Verifikasi Staf Kantor
    $riwayat = RiwayatRegistrasi::where('kelompok_id', $kelompok->id)->first();
    expect($riwayat)->not->toBeNull()
        ->and($riwayat->status_pengajuan)->toBe('Verifikasi Staf');
});
