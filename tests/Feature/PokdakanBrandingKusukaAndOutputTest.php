<?php

use App\Filament\Resources\Kelompoks\Pages\CreateKelompok;
use App\Filament\Resources\Kelompoks\Pages\ListKelompoks;
use App\Filament\Resources\PelakuUsahas\Pages\ListPelakuUsahas;
use App\Filament\Resources\RiwayatRegistrasis\Pages\ListRiwayatRegistrasis;
use App\Livewire\CekStatusRegistrasi;
use App\Models\AnggotaKelompok;
use App\Models\Kelompok;
use App\Models\KolamBudidaya;
use App\Models\PelakuUsaha;
use App\Models\Profesi;
use App\Models\RiwayatRegistrasi;
use App\Models\User;
use Database\Seeders\ProfesiSeeder;
use Database\Seeders\UserRolePermissionSeeder;
use Filament\Actions\Testing\TestAction;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use OpenSpout\Reader\XLSX\Reader;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->seed(ProfesiSeeder::class);
    $this->seed(UserRolePermissionSeeder::class);
});

test('beranda dan halaman publik lainnya sinkron dengan tema terang/gelap, beranda berpanah, dan tanpa persyaratan pendaftaran', function () {
    $this->get('/')
        ->assertStatus(200)
        ->assertSee('Dinas Ketahanan Pangan, Perikanan, dan Pertanian')
        ->assertSee('Kota Bontang')
        ->assertSee('Sistem Pendaftaran Pokdakan')
        ->assertSee('Sistem Pendaftaran Kelompok Pembudidaya Ikan (Pokdakan) Kota Bontang')
        ->assertSee('window.togglePokdakanTheme()')
        ->assertSee('Alur Pendaftaran Pokdakan')
        ->assertDontSee('Persyaratan Pendaftaran Pokdakan')
        ->assertDontSee('SI Pengelolaan Pokdakan')
        ->assertDontSee('Sistem Informasi Pengelolaan Data Perikanan Kota Bontang')
        ->assertDontSee('Penyuluh')
        ->assertDontSee('penyuluh');

    $this->get('/cek-status')
        ->assertStatus(200)
        ->assertSee('window.togglePokdakanTheme()');
});

test('cek status menampilkan kartu kusuka pada hasil akhir pendaftaran', function () {
    $ketuaProfesi = Profesi::where('nama_profesi', 'like', '%Ketua%')->first();

    $kelompok = Kelompok::create([
        'nama_kelompok' => 'Pokdakan Bahari Sejahtera',
        'no_registrasi' => '523/020/DKP3-PB/2026',
        'bidang_usaha' => 'Pembesaran',
        'jenis_usaha' => 'Ikan Bandeng',
        'status' => 'Aktif',
        'tanggal_pengesahan' => now(),
    ]);

    $pelakuKetua = PelakuUsaha::create([
        'nik' => '6474011122334455',
        'nama' => 'Pak Rahmat',
        'profesi_id' => $ketuaProfesi->id,
        'no_hp' => '081234567890',
        'no_kartu_kusuka' => 'KUSUKA-6474-2026-0088',
    ]);

    AnggotaKelompok::create([
        'kelompok_id' => $kelompok->id,
        'pelaku_usaha_id' => $pelakuKetua->id,
        'jabatan' => 'Ketua',
    ]);

    KolamBudidaya::create([
        'kelompok_id' => $kelompok->id,
        'nama_kolam' => 'Kolam Tambak A',
        'luas_kolam' => 250.00,
        'komoditas_budidaya' => 'Ikan Bandeng',
        'rata_rata_produksi_per_bulan' => 450.00,
    ]);

    RiwayatRegistrasi::create([
        'kelompok_id' => $kelompok->id,
        'jenis_permohonan' => 'Registrasi Baru',
        'tanggal_pengajuan' => now(),
        'status_pengajuan' => 'Selesai',
        'tanggal_ttd_kadis' => now(),
        'nomor_sk' => '523/020/DKP3-PB/2026',
        'berkas_sk_final' => 'sk_final/sk_bahari.pdf',
        'nomor_kartu_kusuka' => 'KUSUKA-6474-2026-0088',
        'berkas_kartu_kusuka' => 'kartu_kusuka/kusuka_bahari.pdf',
    ]);

    Livewire::test(CekStatusRegistrasi::class)
        ->set('nik', '6474011122334455')
        ->call('cari')
        ->assertSet('hasil.nomor_kartu_kusuka', 'KUSUKA-6474-2026-0088')
        ->assertSet('hasil.berkas_kartu_kusuka', 'kartu_kusuka/kusuka_bahari.pdf')
        ->assertSee('Kartu KUSUKA')
        ->assertSee('KUSUKA-6474-2026-0088')
        ->assertSee('Unduh Kartu KUSUKA')
        ->assertSee('Cetak Formulir Pendaftaran');
});

test('output formulir cetak hanya bisa diakses setelah diverifikasi kepala dinas, menampilkan barcode TTD kadis, dan tanpa TTD ketua', function () {
    $ketuaProfesi = Profesi::where('nama_profesi', 'like', '%Ketua%')->first();

    $kelompok = Kelompok::create([
        'nama_kelompok' => 'Pokdakan Mutiara Laut',
        'no_registrasi' => '523/055/DKP3-PB/2026',
        'bidang_usaha' => 'Pembesaran',
        'jenis_usaha' => 'Ikan Nila',
        'alamat_sekretariat' => 'Jl. Pantai Indah No. 10',
        'rt' => '03',
        'kelurahan' => 'Bontang Kuala',
        'kecamatan' => 'Bontang Utara',
        'status' => 'Aktif',
    ]);

    $pelaku = PelakuUsaha::create([
        'nik' => '6474015566778899',
        'nama' => 'Hendra Wijaya',
        'profesi_id' => $ketuaProfesi->id,
        'no_hp' => '081355556666',
    ]);

    AnggotaKelompok::create([
        'kelompok_id' => $kelompok->id,
        'pelaku_usaha_id' => $pelaku->id,
        'jabatan' => 'Ketua',
    ]);

    KolamBudidaya::create([
        'kelompok_id' => $kelompok->id,
        'nama_kolam' => 'Kolam Beton Utara',
        'luas_kolam' => 175.50,
        'komoditas_budidaya' => 'Ikan Nila Merah',
        'rata_rata_produksi_per_bulan' => 310.00,
    ]);

    $riwayat = RiwayatRegistrasi::create([
        'kelompok_id' => $kelompok->id,
        'jenis_permohonan' => 'Registrasi Baru',
        'tanggal_pengajuan' => now(),
        'status_pengajuan' => 'Menunggu TTD Kadis',
    ]);

    // Sebelum disetujui Kepala Dinas -> 403
    $this->get(route('pokdakan.formulir', $kelompok))
        ->assertForbidden()
        ->assertSee('Dokumen Formulir Belum Dapat Dicetak');

    // Setelah diverifikasi & disetujui Kepala Dinas -> 200 dengan barcode QR SVG dan tanpa TTD Ketua
    $riwayat->update([
        'status_pengajuan' => 'Selesai',
        'tanggal_ttd_kadis' => now(),
        'nomor_sk' => '523/055/DKP3-PB/2026',
        'nomor_kartu_kusuka' => 'KUSUKA-6474-2026-0099',
        'berkas_kartu_kusuka' => 'kartu_kusuka/mutiara.pdf',
    ]);

    $response = $this->get(route('pokdakan.formulir', $kelompok));

    $response->assertStatus(200)
        ->assertSee('DINAS KETAHANAN PANGAN, PERIKANAN, DAN PERTANIAN')
        ->assertSee('Formulir Pendaftaran Pokdakan')
        ->assertSee('Pokdakan Mutiara Laut')
        ->assertSee('Jabatan')
        ->assertSee('Hendra Wijaya')
        ->assertSee('Daftar Luasan Kolam Budidaya')
        ->assertSee('Kolam Beton Utara')
        ->assertSee('175,50')
        ->assertSee('Ikan Nila Merah')
        ->assertSee('310,00')
        ->assertSee('KUSUKA-6474-2026-0099')
        ->assertSee('Barcode Verifikasi Kepala Dinas')
        ->assertSee('Dinas Ketahanan Pangan, Pertanian, dan Perikanan Kota Bontang')
        ->assertDontSee('Ketua Pokdakan Pokdakan Mutiara Laut');
});

test('output excel xlsx menghasilkan 3 sheet valid berisi data pokdakan, pengurus jabatan, luasan kolam, dan kartu kusuka', function () {
    $admin = User::where('email', 'admin@starter.com')->first();
    $ketuaProfesi = Profesi::where('nama_profesi', 'like', '%Ketua%')->first();

    $kelompok = Kelompok::create([
        'nama_kelompok' => 'Pokdakan Excel Mandiri',
        'no_registrasi' => '523/077/DKP3-PB/2026',
        'bidang_usaha' => 'Pembenihan',
        'jenis_usaha' => 'Ikan Patin',
        'status' => 'Aktif',
    ]);

    $pelaku = PelakuUsaha::create([
        'nik' => '6474017788990011',
        'nama' => 'Ahmad Fauzi',
        'profesi_id' => $ketuaProfesi->id,
        'no_hp' => '081200001111',
    ]);

    AnggotaKelompok::create([
        'kelompok_id' => $kelompok->id,
        'pelaku_usaha_id' => $pelaku->id,
        'jabatan' => 'Ketua',
    ]);

    KolamBudidaya::create([
        'kelompok_id' => $kelompok->id,
        'nama_kolam' => 'Kolam Pembenihan 1',
        'luas_kolam' => 95.25,
        'komoditas_budidaya' => 'Ikan Patin',
        'rata_rata_produksi_per_bulan' => 220.50,
    ]);

    RiwayatRegistrasi::create([
        'kelompok_id' => $kelompok->id,
        'jenis_permohonan' => 'Registrasi Baru',
        'tanggal_pengajuan' => now(),
        'status_pengajuan' => 'Selesai',
        'tanggal_ttd_kadis' => now(),
        'nomor_sk' => '523/077/DKP3-PB/2026',
        'nomor_kartu_kusuka' => 'KUSUKA-6474-2026-0077',
    ]);

    // Pengguna biasa tanpa role tidak boleh mengakses ekspor rekap
    $regularUser = User::factory()->create();
    $this->actingAs($regularUser)
        ->get(route('pokdakan.export-excel'))
        ->assertForbidden();

    // Admin dapat mengunduh rekap Excel (.xlsx)
    $response = $this->actingAs($admin)
        ->get(route('pokdakan.export-excel'));

    $response->assertStatus(200);
    expect($response->headers->get('content-type'))
        ->toContain('application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');

    // Baca file .xlsx hasil ekspor dengan OpenSpout Reader untuk memastikan isi valid
    $file = $response->baseResponse->getFile();
    $reader = new Reader;
    $reader->open($file->getPathname());

    $sheetNames = [];
    $sheetRows = [];

    foreach ($reader->getSheetIterator() as $sheet) {
        $name = $sheet->getName();
        $sheetNames[] = $name;
        $sheetRows[$name] = [];
        foreach ($sheet->getRowIterator() as $row) {
            $sheetRows[$name][] = $row->toArray();
        }
    }

    $reader->close();

    expect($sheetNames)->toBe([
        'Data Pokdakan',
        'Pengurus & Jabatan',
        'Luasan Kolam Budidaya',
    ]);

    // Verifikasi isi Sheet 1 (Data Pokdakan & KUSUKA)
    $sheet1Content = json_encode($sheetRows['Data Pokdakan']);
    expect($sheet1Content)->toContain('DINAS KETAHANAN PANGAN, PERIKANAN, DAN PERTANIAN KOTA BONTANG')
        ->and($sheet1Content)->toContain('Pokdakan Excel Mandiri')
        ->and($sheet1Content)->toContain('KUSUKA-6474-2026-0077');

    // Verifikasi isi Sheet 2 (Pengurus & Jabatan)
    $sheet2Header = $sheetRows['Pengurus & Jabatan'][0];
    expect($sheet2Header)->toContain('Jabatan')
        ->and(json_encode($sheetRows['Pengurus & Jabatan']))->toContain('Ahmad Fauzi');

    // Verifikasi isi Sheet 3 (Luasan Kolam Budidaya)
    $sheet3Content = json_encode($sheetRows['Luasan Kolam Budidaya']);
    expect($sheet3Content)->toContain('Kolam Pembenihan 1')
        ->and($sheet3Content)->toContain('Ikan Patin')
        ->and($sheet3Content)->toContain('95.25')
        ->and($sheet3Content)->toContain('220.5');
});

test('jabatan di daftar pelaku usaha tampil dari relasi jabatanProfesi maupun fallback kolom lama', function () {
    $admin = User::where('email', 'admin@starter.com')->first();
    $ketuaProfesi = Profesi::where('nama_profesi', 'like', '%Ketua%')->first();

    $pelakuDenganRelasi = PelakuUsaha::create([
        'nik' => '6474011000000001',
        'nama' => 'Budi Ketua Relasi',
        'profesi_id' => $ketuaProfesi->id,
        'profesi' => 'Pembudidaya',
    ]);

    $pelakuLamaTanpaRelasi = PelakuUsaha::create([
        'nik' => '6474011000000002',
        'nama' => 'Siti Anggota Lama',
        'profesi_id' => null,
        'profesi' => 'Sekretaris',
    ]);

    expect($pelakuDenganRelasi->fresh()->nama_jabatan)->toBe($ketuaProfesi->nama_profesi)
        ->and($pelakuLamaTanpaRelasi->fresh()->nama_jabatan)->toBe('Sekretaris');

    $this->actingAs($admin);

    Livewire::test(ListPelakuUsahas::class)
        ->assertCanSeeTableRecords([$pelakuDenganRelasi, $pelakuLamaTanpaRelasi])
        ->assertSee($ketuaProfesi->nama_profesi)
        ->assertSee('Sekretaris');
});

test('tombol export rekap excel di tabel kelompok mengarah langsung ke rute unduh xlsx', function () {
    $admin = User::where('email', 'admin@starter.com')->first();
    $this->actingAs($admin);

    Livewire::test(ListKelompoks::class)
        ->assertSee('Export Rekap Excel (.xlsx)')
        ->assertSee(route('pokdakan.export-excel'));
});

test('halaman login menampilkan gambar latar kota bontang', function () {
    expect(file_exists(public_path('images/auth/bontang-auth.jpg')))->toBeTrue();

    $this->get('/admin/login')
        ->assertStatus(200)
        ->assertSee('images/auth/bontang-auth.jpg');
});

test('form kelompok tidak memiliki titik koordinat dan no kartu kusuka serta tgl pengesahan baru muncul setelah verifikasi kadis', function () {
    $admin = User::where('email', 'admin@starter.com')->first();
    $ketuaProfesi = Profesi::where('nama_profesi', 'like', '%Ketua%')->first();

    $this->actingAs($admin);

    // 1. Titik koordinat tidak ada di form Kelompok
    Livewire::test(CreateKelompok::class)
        ->assertFormFieldDoesNotExist('titik_koordinat');

    // 2. Kelompok belum disetujui Kadis -> KUSUKA & Tgl Pengesahan tidak tampil
    $kelompok = Kelompok::create([
        'nama_kelompok' => 'Pokdakan Belum Kadis',
        'bidang_usaha' => 'Budidaya Air Tawar',
        'jenis_usaha' => 'Ikan Nila',
        'status' => 'Aktif',
        'tanggal_pengesahan' => now(),
    ]);

    $pelaku = PelakuUsaha::create([
        'nik' => '6474018888777766',
        'nama' => 'Ketua Belum Kadis',
        'profesi_id' => $ketuaProfesi->id,
        'no_kartu_kusuka' => 'KUSUKA-RAHASIA-01',
    ]);

    AnggotaKelompok::create([
        'kelompok_id' => $kelompok->id,
        'pelaku_usaha_id' => $pelaku->id,
        'jabatan' => 'Ketua',
    ]);

    $riwayat = RiwayatRegistrasi::create([
        'kelompok_id' => $kelompok->id,
        'jenis_permohonan' => 'Registrasi Baru',
        'tanggal_pengajuan' => now(),
        'status_pengajuan' => 'Menunggu TTD Kadis',
        'nomor_kartu_kusuka' => 'KUSUKA-RAHASIA-01',
    ]);

    Livewire::test(CekStatusRegistrasi::class)
        ->set('nik', '6474018888777766')
        ->call('cari')
        ->assertSet('hasil.is_approved_by_kadis', false)
        ->assertSet('hasil.nomor_kartu_kusuka', null)
        ->assertSet('hasil.tanggal_pengesahan', null)
        ->assertDontSee('KUSUKA-RAHASIA-01');

    Livewire::test(ListKelompoks::class)
        ->assertCanSeeTableRecords([$kelompok])
        ->assertDontSee('KUSUKA-RAHASIA-01');

    // 3. Setelah diverifikasi Kepala Dinas -> No. Kartu KUSUKA & Tgl Pengesahan muncul
    $riwayat->update([
        'status_pengajuan' => 'Selesai',
        'tanggal_ttd_kadis' => now(),
        'nomor_sk' => '523/999/DKP3/2026',
    ]);

    Livewire::test(CekStatusRegistrasi::class)
        ->set('nik', '6474018888777766')
        ->call('cari')
        ->assertSet('hasil.is_approved_by_kadis', true)
        ->assertSet('hasil.nomor_kartu_kusuka', 'KUSUKA-RAHASIA-01')
        ->assertSee('KUSUKA-RAHASIA-01');

    Livewire::test(ListKelompoks::class)
        ->filterTable('bidang_usaha', 'Budidaya Air Tawar')
        ->assertCanSeeTableRecords([$kelompok])
        ->assertSee('KUSUKA-RAHASIA-01');
});

test('lacak status pendaftaran menyinkronkan status secara realtime mengikuti perubahan di sistem', function () {
    $ketuaProfesi = Profesi::where('nama_profesi', 'like', '%Ketua%')->first();

    $kelompok = Kelompok::create([
        'nama_kelompok' => 'Pokdakan Realtime Bontang',
        'bidang_usaha' => 'Pembesaran',
        'jenis_usaha' => 'Ikan Nila',
        'status' => 'Aktif',
    ]);

    $pelaku = PelakuUsaha::create([
        'nik' => '6474019900112233',
        'nama' => 'Ketua Realtime',
        'profesi_id' => $ketuaProfesi->id,
    ]);

    AnggotaKelompok::create([
        'kelompok_id' => $kelompok->id,
        'pelaku_usaha_id' => $pelaku->id,
        'jabatan' => 'Ketua',
    ]);

    $riwayat = RiwayatRegistrasi::create([
        'kelompok_id' => $kelompok->id,
        'jenis_permohonan' => 'Registrasi Baru',
        'tanggal_pengajuan' => now(),
        'status_pengajuan' => 'Verifikasi Staf',
    ]);

    $component = Livewire::test(CekStatusRegistrasi::class)
        ->set('nik', '6474019900112233')
        ->call('cari')
        ->assertSet('hasil.status', 'Verifikasi Staf')
        ->assertSee('wire:poll.5s="refreshStatus"', false);

    // Ubah status di sistem ke Persetujuan Kabid -> refreshStatus langsung sinkron
    $riwayat->update(['status_pengajuan' => 'Persetujuan Kabid']);

    $component->call('refreshStatus')
        ->assertSet('hasil.status', 'Persetujuan Kabid');

    // Ubah status di sistem ke Selesai (disetujui Kadis) -> refreshStatus langsung sinkron
    $riwayat->update([
        'status_pengajuan' => 'Selesai',
        'tanggal_ttd_kadis' => now(),
        'nomor_sk' => '523/777/DKP3/2026',
        'nomor_kartu_kusuka' => 'KUSUKA-RT-777',
    ]);

    $component->call('refreshStatus')
        ->assertSet('hasil.status', 'Selesai')
        ->assertSet('hasil.is_approved_by_kadis', true)
        ->assertSet('hasil.nomor_kartu_kusuka', 'KUSUKA-RT-777');
});

test('staf menginput data SK dan KUSUKA sedangkan kabid dan kadis hanya approve tanpa catatan', function () {
    $staf = User::where('email', 'staf@dkp3.bontang.go.id')->first();
    $kabid = User::where('email', 'kabid@dkp3.bontang.go.id')->first();
    $kadis = User::where('email', 'kadis@dkp3.bontang.go.id')->first();
    $ketuaProfesi = Profesi::where('nama_profesi', 'like', '%Ketua%')->first();

    $kelompok = Kelompok::create([
        'nama_kelompok' => 'Pokdakan Alur Baru',
        'bidang_usaha' => 'Pembesaran',
        'jenis_usaha' => 'Ikan Lele',
        'status' => 'Aktif',
    ]);

    $pelakuKetua = PelakuUsaha::create([
        'nik' => '6474012233445566',
        'nama' => 'Ketua Alur Baru',
        'profesi_id' => $ketuaProfesi->id,
    ]);

    AnggotaKelompok::create([
        'kelompok_id' => $kelompok->id,
        'pelaku_usaha_id' => $pelakuKetua->id,
        'jabatan' => 'Ketua',
    ]);

    $riwayat = RiwayatRegistrasi::create([
        'kelompok_id' => $kelompok->id,
        'jenis_permohonan' => 'Registrasi Baru',
        'tanggal_pengajuan' => now(),
        'status_pengajuan' => 'Verifikasi Staf',
    ]);

    // 1. Staf verifikasi & input Nomor SK + Nomor Kartu KUSUKA
    $this->actingAs($staf);
    Livewire::test(ListRiwayatRegistrasis::class)
        ->callAction(TestAction::make('verifikasi_staf')->table($riwayat), [
            'nomor_sk' => '523/321/DKP3-PB/2026',
            'nomor_kartu_kusuka' => 'KUSUKA-STAF-321',
            'catatan_staf' => 'Lengkap sesuai syarat.',
        ])
        ->assertHasNoFormErrors();

    expect($riwayat->fresh()->status_pengajuan)->toBe('Persetujuan Kabid')
        ->and($riwayat->fresh()->nomor_sk)->toBe('523/321/DKP3-PB/2026')
        ->and($riwayat->fresh()->nomor_kartu_kusuka)->toBe('KUSUKA-STAF-321');

    // 2. Kabid hanya approve (tanpa input / catatan)
    $this->actingAs($kabid);
    Livewire::test(ListRiwayatRegistrasis::class)
        ->callAction(TestAction::make('persetujuan_kabid')->table($riwayat));

    expect($riwayat->fresh()->status_pengajuan)->toBe('Menunggu TTD Kadis')
        ->and($riwayat->fresh()->tanggal_persetujuan_kabid)->not->toBeNull()
        ->and($riwayat->fresh()->catatan_kabid)->toBeNull();

    // 3. Kepala Dinas hanya approve & sahkan (tanpa input / catatan)
    $this->actingAs($kadis);
    Livewire::test(ListRiwayatRegistrasis::class)
        ->callAction(TestAction::make('ttd_kadis')->table($riwayat));

    expect($riwayat->fresh()->status_pengajuan)->toBe('Selesai')
        ->and($riwayat->fresh()->tanggal_ttd_kadis)->not->toBeNull()
        ->and($kelompok->fresh()->no_registrasi)->toBe('523/321/DKP3-PB/2026')
        ->and($kelompok->fresh()->tanggal_pengesahan)->not->toBeNull()
        ->and($kelompok->fresh()->isApprovedByKadis())->toBeTrue()
        ->and($pelakuKetua->fresh()->no_kartu_kusuka)->toBe('KUSUKA-STAF-321');
});

test('lacak status tetap menemukan nik ketua meski ada spasi, jabatan pivot kosong, atau punya kelompok lama', function () {
    $ketuaProfesi = Profesi::where('nama_profesi', 'like', '%Ketua%')->first();

    // Kelompok lama tanpa riwayat
    $kelompokLama = Kelompok::create([
        'nama_kelompok' => 'Pokdakan Lama',
        'bidang_usaha' => 'Pembesaran',
        'jenis_usaha' => 'Ikan Nila',
    ]);

    // Kelompok baru dengan riwayat
    $kelompokBaru = Kelompok::create([
        'nama_kelompok' => 'Pokdakan Baru Aktif',
        'bidang_usaha' => 'Pembesaran',
        'jenis_usaha' => 'Ikan Lele',
    ]);

    $pelakuKetua = PelakuUsaha::create([
        'nik' => '6474013344556677',
        'nama' => 'Pak Ketua Multi',
        'profesi_id' => $ketuaProfesi->id,
    ]);

    // Di kelompok lama jabatan Ketua, di kelompok baru jabatan pivot kosong (seperti input manual dari admin)
    AnggotaKelompok::create([
        'kelompok_id' => $kelompokLama->id,
        'pelaku_usaha_id' => $pelakuKetua->id,
        'jabatan' => 'Ketua',
    ]);

    AnggotaKelompok::create([
        'kelompok_id' => $kelompokBaru->id,
        'pelaku_usaha_id' => $pelakuKetua->id,
        'jabatan' => null,
    ]);

    RiwayatRegistrasi::create([
        'kelompok_id' => $kelompokBaru->id,
        'jenis_permohonan' => 'Registrasi Baru',
        'tanggal_pengajuan' => now(),
        'status_pengajuan' => 'Persetujuan Kabid',
    ]);

    // Cari dengan spasi pada NIK -> tetap ketemu kelompok terbaru yang punya riwayat
    Livewire::test(CekStatusRegistrasi::class)
        ->set('nik', '6474 0133 4455 6677 ')
        ->call('cari')
        ->assertSet('errorMessage', '')
        ->assertSet('hasil.nama_kelompok', 'Pokdakan Baru Aktif')
        ->assertSet('hasil.status', 'Persetujuan Kabid');
});
