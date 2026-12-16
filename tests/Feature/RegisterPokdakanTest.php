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
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Livewire\Livewire;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->seed(ProfesiSeeder::class);
});

/**
 * Helper membuat 4 personil valid (1 Ketua + 3 Anggota).
 *
 * @return list<array<string, mixed>>
 */
function buatEmpatPersonilValid(int $ketuaProfesiId, int $anggotaProfesiId): array
{
    return [
        [
            'nik' => '6474010101010001',
            'no_kk' => '6474010101019991',
            'no_bpjs_ketenagakerjaan' => 'BPJS-6474-0001',
            'nama' => 'Haji Mansur (Ketua)',
            'profesi_id' => $ketuaProfesiId,
            'no_hp' => '081111111111',
            'alamat_jalan' => 'Jl. Samudra No. 5',
            'rt' => '05',
            'kelurahan' => 'Tanjung Laut',
        ],
        [
            'nik' => '6474010202020002',
            'no_kk' => '6474010202029992',
            'no_bpjs_ketenagakerjaan' => 'BPJS-6474-0002',
            'nama' => 'Agus Budiman',
            'profesi_id' => $anggotaProfesiId,
            'no_hp' => '082222222222',
            'alamat_jalan' => 'Jl. Samudra No. 7',
            'rt' => '05',
            'kelurahan' => 'Tanjung Laut',
        ],
        [
            'nik' => '6474010303030003',
            'no_kk' => '6474010303039993',
            'no_bpjs_ketenagakerjaan' => '',
            'nama' => 'Rina Kartika',
            'profesi_id' => $anggotaProfesiId,
            'no_hp' => '083333333333',
            'alamat_jalan' => 'Jl. Samudra No. 8',
            'rt' => '05',
            'kelurahan' => 'Tanjung Laut',
        ],
        [
            'nik' => '6474010404040004',
            'no_kk' => '6474010404049994',
            'no_bpjs_ketenagakerjaan' => '',
            'nama' => 'Dedi Kurniawan',
            'profesi_id' => $anggotaProfesiId,
            'no_hp' => '084444444444',
            'alamat_jalan' => 'Jl. Samudra No. 9',
            'rt' => '05',
            'kelurahan' => 'Tanjung Laut',
        ],
    ];
}

test('halaman registrasi hanya menampilkan 4 opsi jabatan inti, air tawar, no bpjs, dan sinkron tema', function () {
    // Tambahkan profesi lama ke database untuk memastikan tidak ikut tampil di opsi pilih jabatan
    Profesi::firstOrCreate(['nama_profesi' => 'Nelayan Tangkap'], ['is_active' => true]);
    Profesi::firstOrCreate(['nama_profesi' => 'Pengolah Hasil Perikanan'], ['is_active' => true]);

    $response = $this->get('/register');

    $response->assertStatus(200)
        ->assertSee('Dinas Ketahanan Pangan, Perikanan, dan Pertanian')
        ->assertSee('Sistem Pendaftaran Pokdakan')
        ->assertSee('window.togglePokdakanTheme()')
        ->assertSee('-- Pilih Bidang Usaha --')
        ->assertSee('-- Pilih Jenis Usaha / Komoditas --')
        ->assertSee('-- Pilih Komoditas Budidaya --')
        ->assertSee('No. BPJS Ketenagakerjaan')
        ->assertSee('Ketua Pokdakan')
        ->assertSee('Sekretaris')
        ->assertSee('Bendahara')
        ->assertSee('Anggota Pokdakan')
        ->assertDontSee('Nelayan Tangkap')
        ->assertDontSee('Pengolah Hasil Perikanan')
        ->assertSee('Ikan Nila')
        ->assertSee('Ikan Gurame')
        ->assertDontSee('Budidaya Air Laut')
        ->assertDontSee('Ikan Kerapu')
        ->assertDontSee('Udang Vaname')
        ->assertDontSee('Rumput Laut')
        ->assertSee('Jabatan')
        ->assertSee('Daftar Luasan Kolam Budidaya');
});

test('validasi langkah 1 mewajibkan rt, kelurahan, dan isi manual jika memilih Lainnya', function () {
    Livewire::test(RegisterPokdakan::class)
        ->set('nama_kelompok', 'Pokdakan Uji Lainnya')
        ->set('bidang_usaha', 'Lainnya')
        ->set('bidang_usaha_lainnya', '')
        ->set('jenis_usaha', 'Lainnya')
        ->set('jenis_usaha_lainnya', '')
        ->set('rt_kelompok', '')
        ->set('kelurahan_kelompok', '')
        ->call('nextStep')
        ->assertHasErrors([
            'bidang_usaha_lainnya',
            'jenis_usaha_lainnya',
            'rt_kelompok',
            'kelurahan_kelompok',
        ]);
});

test('validasi langkah 2 mewajibkan minimal 4 personil, ketua, serta no kk, rt, dan kelurahan', function () {
    $ketuaProfesi = Profesi::where('nama_profesi', 'like', '%Ketua%')->first();
    $anggotaProfesi = Profesi::where('nama_profesi', 'like', '%Anggota%')->first();

    // Kurang dari 4 personil -> error
    Livewire::test(RegisterPokdakan::class)
        ->set('nama_kelompok', 'Kelompok Kurang Personil')
        ->set('bidang_usaha', 'Pembesaran')
        ->set('jenis_usaha', 'Ikan Nila')
        ->set('rt_kelompok', '01')
        ->set('kelurahan_kelompok', 'Tanjung Laut')
        ->call('nextStep')
        ->assertSet('currentStep', 2)
        ->set('anggota', [
            [
                'nik' => '1234567890123456',
                'no_kk' => '',
                'no_bpjs_ketenagakerjaan' => '',
                'nama' => 'Budi Santoso',
                'profesi_id' => $ketuaProfesi->id,
                'no_hp' => '081234567890',
                'alamat_jalan' => 'Jl. Ikan Mas',
                'rt' => '',
                'kelurahan' => '',
            ],
        ])
        ->call('nextStep')
        ->assertHasErrors([
            'anggota',
            'anggota.0.no_kk',
            'anggota.0.rt',
            'anggota.0.kelurahan',
        ]);

    // 4 personil tapi tanpa Ketua -> error
    Livewire::test(RegisterPokdakan::class)
        ->set('nama_kelompok', 'Kelompok Tanpa Ketua')
        ->set('bidang_usaha', 'Pembesaran')
        ->set('jenis_usaha', 'Ikan Nila')
        ->set('rt_kelompok', '01')
        ->set('kelurahan_kelompok', 'Tanjung Laut')
        ->call('nextStep')
        ->assertSet('currentStep', 2)
        ->set('anggota', buatEmpatPersonilValid($anggotaProfesi->id, $anggotaProfesi->id))
        ->call('nextStep')
        ->assertHasErrors(['anggota']);
});

test('validasi langkah 3 mewajibkan data daftar luasan kolam budidaya dan komoditas lainnya jika dipilih', function () {
    $ketuaProfesi = Profesi::where('nama_profesi', 'like', '%Ketua%')->first();
    $anggotaProfesi = Profesi::where('nama_profesi', 'like', '%Anggota%')->first();

    Livewire::test(RegisterPokdakan::class)
        ->set('nama_kelompok', 'Pokdakan Kolam Uji')
        ->set('bidang_usaha', 'Pembesaran')
        ->set('jenis_usaha', 'Ikan Nila')
        ->set('rt_kelompok', '02')
        ->set('kelurahan_kelompok', 'Tanjung Laut')
        ->call('nextStep')
        ->assertSet('currentStep', 2)
        ->set('anggota', buatEmpatPersonilValid($ketuaProfesi->id, $anggotaProfesi->id))
        ->call('nextStep')
        ->assertSet('currentStep', 3)
        ->set('kolam', [
            [
                'nama_kolam' => 'Kolam 1',
                'luas_kolam' => '100',
                'komoditas_budidaya' => 'Lainnya',
                'komoditas_budidaya_lainnya' => '',
                'rata_rata_produksi_per_bulan' => '200',
            ],
        ])
        ->call('nextStep')
        ->assertHasErrors(['kolam.0.komoditas_budidaya_lainnya']);
});

test('validasi langkah 4 mewajibkan semua 4 berkas dokumen legalitas diunggah', function () {
    $ketuaProfesi = Profesi::where('nama_profesi', 'like', '%Ketua%')->first();
    $anggotaProfesi = Profesi::where('nama_profesi', 'like', '%Anggota%')->first();

    Livewire::test(RegisterPokdakan::class)
        ->set('nama_kelompok', 'Pokdakan Tanpa Berkas')
        ->set('bidang_usaha', 'Pembesaran')
        ->set('jenis_usaha', 'Ikan Nila')
        ->set('rt_kelompok', '02')
        ->set('kelurahan_kelompok', 'Tanjung Laut')
        ->call('nextStep')
        ->set('anggota', buatEmpatPersonilValid($ketuaProfesi->id, $anggotaProfesi->id))
        ->call('nextStep')
        ->set('kolam', [
            [
                'nama_kolam' => 'Kolam 1',
                'luas_kolam' => '100',
                'komoditas_budidaya' => 'Ikan Nila',
                'komoditas_budidaya_lainnya' => '',
                'rata_rata_produksi_per_bulan' => '200',
            ],
        ])
        ->call('nextStep')
        ->assertSet('currentStep', 4)
        ->call('submit')
        ->assertHasErrors([
            'berkas_berita_acara',
            'berkas_sk_kelurahan',
            'berkas_keterangan_usaha',
            'berkas_profil_dokumentasi',
        ]);
});

test('registrasi pokdakan berhasil menyimpan opsi Lainnya, 4 personil, kolam budidaya, semua berkas legalitas, dan menampilkan modal sukses besar', function () {
    Storage::fake('public');

    $ketuaProfesi = Profesi::where('nama_profesi', 'like', '%Ketua%')->first();
    $anggotaProfesi = Profesi::where('nama_profesi', 'like', '%Anggota%')->first();

    Livewire::test(RegisterPokdakan::class)
        ->set('nama_kelompok', 'Pokdakan Samudra Mandiri')
        ->set('bidang_usaha', 'Lainnya')
        ->set('bidang_usaha_lainnya', 'Aquaponik Terpadu')
        ->set('jenis_usaha', 'Lainnya')
        ->set('jenis_usaha_lainnya', 'Ikan Gurame')
        ->set('alamat_sekretariat', 'Jl. Samudra No. 5')
        ->set('rt_kelompok', '05')
        ->set('kelurahan_kelompok', 'Tanjung Laut')
        ->set('kecamatan', 'Bontang Selatan')
        ->call('nextStep')
        ->assertSet('currentStep', 2)
        ->set('anggota', buatEmpatPersonilValid($ketuaProfesi->id, $anggotaProfesi->id))
        ->call('nextStep')
        ->assertSet('currentStep', 3)
        ->set('kolam', [
            [
                'nama_kolam' => 'Kolam Bioflok 1',
                'luas_kolam' => '150.5',
                'komoditas_budidaya' => 'Ikan Lele',
                'komoditas_budidaya_lainnya' => '',
                'rata_rata_produksi_per_bulan' => '320',
            ],
            [
                'nama_kolam' => 'Kolam Terpal 2',
                'luas_kolam' => '80',
                'komoditas_budidaya' => 'Lainnya',
                'komoditas_budidaya_lainnya' => 'Ikan Gurame Super',
                'rata_rata_produksi_per_bulan' => '180.5',
            ],
        ])
        ->call('nextStep')
        ->assertSet('currentStep', 4)
        ->set('berkas_berita_acara', UploadedFile::fake()->create('berita_acara.pdf', 100, 'application/pdf'))
        ->set('berkas_sk_kelurahan', UploadedFile::fake()->create('sk_kelurahan.pdf', 100, 'application/pdf'))
        ->set('berkas_keterangan_usaha', UploadedFile::fake()->create('ket_usaha.pdf', 100, 'application/pdf'))
        ->set('berkas_profil_dokumentasi', UploadedFile::fake()->create('profil.pdf', 100, 'application/pdf'))
        ->call('submit')
        ->assertHasNoErrors()
        ->assertSet('showSuccessModal', true)
        ->assertSet('submittedSummary.nama_kelompok', 'Pokdakan Samudra Mandiri')
        ->assertSet('submittedSummary.jumlah_anggota', 4)
        ->assertSee('Pendaftaran Pokdakan Berhasil Dikirim!')
        ->assertSee('Cetak Dokumen Formulir Menunggu Verifikasi Kepala Dinas');

    // Verifikasi Kelompok tersimpan dengan nilai manual dari opsi Lainnya
    $kelompok = Kelompok::where('nama_kelompok', 'Pokdakan Samudra Mandiri')->first();
    expect($kelompok)->not->toBeNull()
        ->and($kelompok->bidang_usaha)->toBe('Aquaponik Terpadu')
        ->and($kelompok->jenis_usaha)->toBe('Ikan Gurame');

    // Verifikasi 4 AnggotaKelompok tersimpan
    expect(AnggotaKelompok::where('kelompok_id', $kelompok->id)->count())->toBe(4);

    // Verifikasi Pelaku Usaha Ketua tersimpan beserta No. BPJS
    $pelakuKetua = PelakuUsaha::where('nik', '6474010101010001')->first();
    expect($pelakuKetua)->not->toBeNull()
        ->and($pelakuKetua->profesi_id)->toBe($ketuaProfesi->id)
        ->and($pelakuKetua->no_bpjs_ketenagakerjaan)->toBe('BPJS-6474-0001');

    // Verifikasi Daftar Luasan Kolam Budidaya tersimpan termasuk komoditas Lainnya
    $kolams = KolamBudidaya::where('kelompok_id', $kelompok->id)->orderBy('id')->get();
    expect($kolams)->toHaveCount(2)
        ->and($kolams[0]->nama_kolam)->toBe('Kolam Bioflok 1')
        ->and($kolams[0]->komoditas_budidaya)->toBe('Ikan Lele')
        ->and($kolams[1]->nama_kolam)->toBe('Kolam Terpal 2')
        ->and($kolams[1]->komoditas_budidaya)->toBe('Ikan Gurame Super');

    // Verifikasi Riwayat Registrasi masuk tahap 1 dengan semua berkas tersimpan
    $riwayat = RiwayatRegistrasi::where('kelompok_id', $kelompok->id)->first();
    expect($riwayat)->not->toBeNull()
        ->and($riwayat->status_pengajuan)->toBe('Verifikasi Staf')
        ->and($riwayat->berkas_berita_acara)->not->toBeNull()
        ->and($riwayat->berkas_sk_kelurahan)->not->toBeNull()
        ->and($riwayat->berkas_keterangan_usaha)->not->toBeNull()
        ->and($riwayat->berkas_profil_dokumentasi)->not->toBeNull();

    // Verifikasi cetak formulir masih diblokir (403) sebelum diverifikasi Kepala Dinas
    $this->get(route('pokdakan.formulir', $kelompok))
        ->assertForbidden()
        ->assertSee('Dokumen Formulir Belum Dapat Dicetak');
});
