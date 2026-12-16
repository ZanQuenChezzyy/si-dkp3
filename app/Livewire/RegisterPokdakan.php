<?php

namespace App\Livewire;

use App\Models\AnggotaKelompok;
use App\Models\Kelompok;
use App\Models\KolamBudidaya;
use App\Models\PelakuUsaha;
use App\Models\Profesi;
use App\Models\RiwayatRegistrasi;
use Illuminate\Support\Facades\DB;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Validate;
use Livewire\Component;
use Livewire\WithFileUploads;

class RegisterPokdakan extends Component
{
    use WithFileUploads;

    public const MIN_PERSONIL = 4;

    /** @var list<string> */
    public const BIDANG_USAHA_OPTIONS = [
        'Pembesaran',
        'Pembenihan',
        'Budidaya Air Tawar',
        'Pengolahan & Pemasaran',
        'Lainnya',
    ];

    /** @var list<string> */
    public const KOMODITAS_OPTIONS = [
        'Ikan Nila',
        'Ikan Lele',
        'Ikan Patin',
        'Ikan Gurame',
        'Ikan Mas',
        'Ikan Gabus',
        'Ikan Baung',
        'Ikan Bawal Air Tawar',
        'Lainnya',
    ];

    public int $currentStep = 1;

    public bool $showSuccessModal = false;

    /** @var array<string, mixed>|null */
    public ?array $submittedSummary = null;

    // Step 1: Data Kelompok
    #[Validate('required|string|max:255')]
    public $nama_kelompok;

    #[Validate('nullable|string|max:255')]
    public $alamat_sekretariat;

    #[Validate('required|string|max:255')]
    public $rt_kelompok;

    #[Validate('required|string|max:255')]
    public $kelurahan_kelompok;

    #[Validate('nullable|string|max:255')]
    public $kecamatan;

    #[Validate('nullable|date')]
    public $tanggal_didirikan;

    #[Validate('required|string|max:255')]
    public $bidang_usaha = '';

    #[Validate('nullable|string|max:255')]
    public $bidang_usaha_lainnya = '';

    #[Validate('required|string|max:255')]
    public $jenis_usaha = '';

    #[Validate('nullable|string|max:255')]
    public $jenis_usaha_lainnya = '';

    // Step 2: Data Pengurus & Anggota (Minimal 4 personil)
    public array $anggota = [];

    // Step 3: Daftar Luasan Kolam Budidaya
    public array $kolam = [];

    // Step 4: Berkas Legalitas (Semua Wajib Diisi)
    #[Validate('required|file|mimes:pdf,jpg,png|max:2048')]
    public $berkas_berita_acara;

    #[Validate('required|file|mimes:pdf,jpg,png|max:2048')]
    public $berkas_sk_kelurahan;

    #[Validate('required|file|mimes:pdf,jpg,png|max:2048')]
    public $berkas_keterangan_usaha;

    #[Validate('required|file|mimes:pdf,jpg,png|max:2048')]
    public $berkas_profil_dokumentasi;

    public function mount(): void
    {
        $this->initializeFormState();
    }

    protected function initializeFormState(): void
    {
        $this->currentStep = 1;

        $ketuaId = Profesi::where('nama_profesi', 'like', '%Ketua%')->value('id');
        $sekretarisId = Profesi::where('nama_profesi', 'like', '%Sekretaris%')->value('id');
        $bendaharaId = Profesi::where('nama_profesi', 'like', '%Bendahara%')->value('id');
        $anggotaId = Profesi::where('nama_profesi', 'like', '%Anggota%')->value('id')
            ?? Profesi::where('nama_profesi', 'like', '%Pembudidaya%')->value('id');

        $defaultRoles = [$ketuaId, $sekretarisId ?? $anggotaId, $bendaharaId ?? $anggotaId, $anggotaId];

        $this->anggota = array_map(fn (?int $profesiId): array => [
            'nik' => '',
            'no_kk' => '',
            'no_bpjs_ketenagakerjaan' => '',
            'nama' => '',
            'profesi_id' => $profesiId,
            'no_hp' => '',
            'alamat_jalan' => '',
            'rt' => '',
            'kelurahan' => '',
        ], $defaultRoles);

        $this->kolam = [
            [
                'nama_kolam' => '',
                'luas_kolam' => '',
                'komoditas_budidaya' => '',
                'komoditas_budidaya_lainnya' => '',
                'rata_rata_produksi_per_bulan' => '',
            ],
        ];
    }

    public function addAnggota(): void
    {
        $anggotaProfesi = Profesi::where('nama_profesi', 'Anggota Pokdakan')->first()
            ?? Profesi::whereIn('nama_profesi', Profesi::ALLOWED_JABATAN)
                ->where('nama_profesi', 'like', '%Anggota%')
                ->first();

        $defaultProfesiId = $anggotaProfesi ? $anggotaProfesi->id : null;

        $this->anggota[] = [
            'nik' => '',
            'no_kk' => '',
            'no_bpjs_ketenagakerjaan' => '',
            'nama' => '',
            'profesi_id' => $defaultProfesiId,
            'no_hp' => '',
            'alamat_jalan' => '',
            'rt' => '',
            'kelurahan' => '',
        ];
    }

    public function removeAnggota(int $index): void
    {
        if (count($this->anggota) > self::MIN_PERSONIL) {
            unset($this->anggota[$index]);
            $this->anggota = array_values($this->anggota);
        }
    }

    public function addKolam(): void
    {
        $this->kolam[] = [
            'nama_kolam' => '',
            'luas_kolam' => '',
            'komoditas_budidaya' => '',
            'komoditas_budidaya_lainnya' => '',
            'rata_rata_produksi_per_bulan' => '',
        ];
    }

    public function removeKolam(int $index): void
    {
        if (count($this->kolam) > 1) {
            unset($this->kolam[$index]);
            $this->kolam = array_values($this->kolam);
        }
    }

    public function closeSuccessModal(): void
    {
        $this->showSuccessModal = false;
    }

    public function nextStep(): void
    {
        if ($this->currentStep === 1) {
            $this->validate([
                'nama_kelompok' => 'required|string|max:255',
                'bidang_usaha' => 'required|string|max:255',
                'bidang_usaha_lainnya' => $this->bidang_usaha === 'Lainnya' ? 'required|string|max:255' : 'nullable|string|max:255',
                'jenis_usaha' => 'required|string|max:255',
                'jenis_usaha_lainnya' => $this->jenis_usaha === 'Lainnya' ? 'required|string|max:255' : 'nullable|string|max:255',
                'rt_kelompok' => 'required|string|max:255',
                'kelurahan_kelompok' => 'required|string|max:255',
            ], [
                'bidang_usaha.required' => 'Bidang usaha wajib dipilih.',
                'bidang_usaha_lainnya.required' => 'Bidang usaha lainnya wajib diisi.',
                'jenis_usaha.required' => 'Jenis usaha / komoditas wajib dipilih.',
                'jenis_usaha_lainnya.required' => 'Jenis usaha / komoditas lainnya wajib diisi.',
                'rt_kelompok.required' => 'RT kelompok wajib diisi.',
                'kelurahan_kelompok.required' => 'Kelurahan kelompok wajib diisi.',
            ]);
        } elseif ($this->currentStep === 2) {
            // Normalisasi spasi/tanda hubung pada NIK dan No. KK sebelum validasi
            foreach ($this->anggota as $idx => $item) {
                $this->anggota[$idx]['nik'] = (string) preg_replace('/[\s-]+/', '', trim((string) ($item['nik'] ?? '')));
                $this->anggota[$idx]['no_kk'] = (string) preg_replace('/[\s-]+/', '', trim((string) ($item['no_kk'] ?? '')));
            }

            $allowedJabatanIds = Profesi::where('is_active', true)
                ->whereIn('nama_profesi', Profesi::ALLOWED_JABATAN)
                ->pluck('id')
                ->toArray();

            $this->validate([
                'anggota' => 'required|array|min:'.self::MIN_PERSONIL,
                'anggota.*.nik' => 'required|string|size:16',
                'anggota.*.no_kk' => 'required|string|size:16',
                'anggota.*.nama' => 'required|string|max:255',
                'anggota.*.profesi_id' => ['required', 'exists:profesis,id', 'in:'.implode(',', $allowedJabatanIds)],
                'anggota.*.no_hp' => 'required|string|max:255',
                'anggota.*.rt' => 'required|string|max:255',
                'anggota.*.kelurahan' => 'required|string|max:255',
                'anggota.*.no_bpjs_ketenagakerjaan' => 'nullable|string|max:255',
            ], [
                'anggota.min' => 'Minimal personil kelompok adalah '.self::MIN_PERSONIL.' orang.',
                'anggota.*.nik.required' => 'NIK wajib diisi.',
                'anggota.*.nik.size' => 'NIK harus 16 digit.',
                'anggota.*.no_kk.required' => 'No. KK wajib diisi.',
                'anggota.*.no_kk.size' => 'No. KK harus 16 digit.',
                'anggota.*.nama.required' => 'Nama lengkap wajib diisi.',
                'anggota.*.profesi_id.required' => 'Jabatan wajib dipilih.',
                'anggota.*.profesi_id.in' => 'Jabatan yang dipilih tidak valid.',
                'anggota.*.no_hp.required' => 'Nomor HP wajib diisi.',
                'anggota.*.rt.required' => 'RT wajib diisi.',
                'anggota.*.kelurahan.required' => 'Kelurahan wajib diisi.',
            ]);

            // Validasi duplikasi NIK di form
            $niks = array_filter(array_column($this->anggota, 'nik'));
            if (count($niks) !== count(array_unique($niks))) {
                $this->addError('anggota', 'Terdapat NIK yang duplikat dalam daftar pengurus/anggota.');

                return;
            }

            // Validasi duplikasi No. BPJS di form (jika diisi)
            $bpjsList = array_values(array_filter(array_map(
                fn (array $item): string => trim((string) ($item['no_bpjs_ketenagakerjaan'] ?? '')),
                $this->anggota
            )));
            if (count($bpjsList) !== count(array_unique($bpjsList))) {
                $this->addError('anggota', 'Terdapat Nomor BPJS yang duplikat dalam daftar pengurus/anggota.');

                return;
            }

            // Validasi minimal ada 1 personil dengan jabatan Ketua
            $ketuaProfesiIds = Profesi::where('nama_profesi', 'like', '%Ketua%')->pluck('id')->toArray();
            $hasKetua = collect($this->anggota)->contains(function ($item) use ($ketuaProfesiIds) {
                return in_array($item['profesi_id'], $ketuaProfesiIds);
            });

            if (! $hasKetua) {
                $this->addError('anggota', 'Wajib menyertakan minimal 1 personil dengan jabatan Ketua / Ketua Pokdakan.');

                return;
            }

            // Validasi alamat untuk Ketua
            foreach ($this->anggota as $index => $item) {
                if (in_array($item['profesi_id'], $ketuaProfesiIds)) {
                    if (empty($item['alamat_jalan'])) {
                        $this->addError("anggota.{$index}.alamat_jalan", 'Alamat wajib diisi untuk Ketua Kelompok.');

                        return;
                    }
                }
            }
        } elseif ($this->currentStep === 3) {
            $rules = [
                'kolam' => 'required|array|min:1',
                'kolam.*.nama_kolam' => 'required|string|max:255',
                'kolam.*.luas_kolam' => 'required|numeric|min:0',
                'kolam.*.komoditas_budidaya' => 'required|string|max:255',
                'kolam.*.rata_rata_produksi_per_bulan' => 'required|numeric|min:0',
            ];

            $messages = [
                'kolam.*.nama_kolam.required' => 'Nama kolam wajib diisi.',
                'kolam.*.luas_kolam.required' => 'Luas kolam wajib diisi.',
                'kolam.*.luas_kolam.numeric' => 'Luas kolam harus berupa angka.',
                'kolam.*.komoditas_budidaya.required' => 'Komoditas budidaya wajib dipilih.',
                'kolam.*.rata_rata_produksi_per_bulan.required' => 'Rata-rata produksi per bulan wajib diisi.',
                'kolam.*.rata_rata_produksi_per_bulan.numeric' => 'Rata-rata produksi harus berupa angka.',
            ];

            foreach ($this->kolam as $index => $klm) {
                if (($klm['komoditas_budidaya'] ?? '') === 'Lainnya') {
                    $rules["kolam.{$index}.komoditas_budidaya_lainnya"] = 'required|string|max:255';
                    $messages["kolam.{$index}.komoditas_budidaya_lainnya.required"] = 'Komoditas budidaya lainnya wajib diisi.';
                }
            }

            $this->validate($rules, $messages);
        }

        $this->currentStep++;
    }

    public function previousStep(): void
    {
        if ($this->currentStep > 1) {
            $this->currentStep--;
        }
    }

    public function submit(): void
    {
        $this->validate([
            'berkas_berita_acara' => 'required|file|mimes:pdf,jpg,png|max:2048',
            'berkas_sk_kelurahan' => 'required|file|mimes:pdf,jpg,png|max:2048',
            'berkas_keterangan_usaha' => 'required|file|mimes:pdf,jpg,png|max:2048',
            'berkas_profil_dokumentasi' => 'required|file|mimes:pdf,jpg,png|max:2048',
        ], [
            'berkas_berita_acara.required' => 'Berita Acara Pembentukan Kelompok wajib diunggah.',
            'berkas_sk_kelurahan.required' => 'Surat Keputusan (SK) Kelurahan wajib diunggah.',
            'berkas_keterangan_usaha.required' => 'Surat Keterangan Usaha wajib diunggah.',
            'berkas_profil_dokumentasi.required' => 'Profil & Dokumentasi Sarana wajib diunggah.',
        ]);

        $finalBidangUsaha = $this->bidang_usaha === 'Lainnya'
            ? trim((string) $this->bidang_usaha_lainnya)
            : $this->bidang_usaha;

        $finalJenisUsaha = $this->jenis_usaha === 'Lainnya'
            ? trim((string) $this->jenis_usaha_lainnya)
            : $this->jenis_usaha;

        $summary = null;

        DB::transaction(function () use ($finalBidangUsaha, $finalJenisUsaha, &$summary): void {
            // 1. Simpan Data Kelompok
            $kelompok = Kelompok::create([
                'nama_kelompok' => $this->nama_kelompok,
                'bidang_usaha' => $finalBidangUsaha,
                'jenis_usaha' => $finalJenisUsaha,
                'alamat_sekretariat' => $this->alamat_sekretariat,
                'rt' => $this->rt_kelompok,
                'kelurahan' => $this->kelurahan_kelompok,
                'kecamatan' => $this->kecamatan,
                'tanggal_didirikan' => $this->tanggal_didirikan,
            ]);

            $profesis = Profesi::all()->keyBy('id');
            $nikKetua = '-';
            $namaKetua = '-';
            $jumlahAnggotaTersimpan = 0;

            // 2. Simpan Semua Personil (Ketua dan Anggota)
            foreach ($this->anggota as $agt) {
                $cleanNik = (string) preg_replace('/[\s-]+/', '', trim((string) ($agt['nik'] ?? '')));
                $cleanNoKk = (string) preg_replace('/[\s-]+/', '', trim((string) ($agt['no_kk'] ?? '')));
                if ($cleanNik !== '' && ! empty($agt['nama'])) {
                    $profesiModel = $profesis->get($agt['profesi_id']);
                    $namaJabatan = $profesiModel ? $profesiModel->nama_profesi : 'Anggota';
                    $noBpjs = trim((string) ($agt['no_bpjs_ketenagakerjaan'] ?? ''));

                    $pelakuUsaha = PelakuUsaha::updateOrCreate(
                        ['nik' => $cleanNik],
                        [
                            'no_kk' => $cleanNoKk !== '' ? $cleanNoKk : null,
                            'no_bpjs_ketenagakerjaan' => $noBpjs !== '' ? $noBpjs : null,
                            'nama' => trim((string) $agt['nama']),
                            'profesi_id' => $agt['profesi_id'],
                            'profesi' => $namaJabatan,
                            'no_hp' => trim((string) ($agt['no_hp'] ?? '')) ?: null,
                            'alamat_jalan' => trim((string) ($agt['alamat_jalan'] ?? '')) ?: null,
                            'rt' => trim((string) ($agt['rt'] ?? '')) ?: null,
                            'kelurahan' => trim((string) ($agt['kelurahan'] ?? '')) ?: null,
                        ]
                    );

                    $jabatan = match (true) {
                        str_contains(strtolower($namaJabatan), 'ketua') => 'Ketua',
                        str_contains(strtolower($namaJabatan), 'sekretaris') => 'Sekretaris',
                        str_contains(strtolower($namaJabatan), 'bendahara') => 'Bendahara',
                        default => 'Anggota',
                    };

                    if ($jabatan === 'Ketua' && $nikKetua === '-') {
                        $nikKetua = $cleanNik;
                        $namaKetua = trim((string) $agt['nama']);
                    }

                    AnggotaKelompok::create([
                        'kelompok_id' => $kelompok->id,
                        'pelaku_usaha_id' => $pelakuUsaha->id,
                        'jabatan' => $jabatan,
                        'tanggal_bergabung' => now(),
                    ]);

                    $jumlahAnggotaTersimpan++;
                }
            }

            // 3. Simpan Daftar Luasan Kolam Budidaya
            $jumlahKolamTersimpan = 0;
            foreach ($this->kolam as $klm) {
                if (! empty($klm['nama_kolam'])) {
                    $komoditas = ($klm['komoditas_budidaya'] ?? '') === 'Lainnya'
                        ? trim((string) ($klm['komoditas_budidaya_lainnya'] ?? ''))
                        : ($klm['komoditas_budidaya'] ?? null);

                    KolamBudidaya::create([
                        'kelompok_id' => $kelompok->id,
                        'nama_kolam' => $klm['nama_kolam'],
                        'luas_kolam' => $klm['luas_kolam'] !== '' ? $klm['luas_kolam'] : null,
                        'komoditas_budidaya' => $komoditas ?: null,
                        'rata_rata_produksi_per_bulan' => $klm['rata_rata_produksi_per_bulan'] !== '' ? $klm['rata_rata_produksi_per_bulan'] : null,
                    ]);

                    $jumlahKolamTersimpan++;
                }
            }

            // 4. Upload & Simpan Berkas Legalitas
            $pathBeritaAcara = $this->berkas_berita_acara ? $this->berkas_berita_acara->store('legalitas', 'public') : null;
            $pathSk = $this->berkas_sk_kelurahan ? $this->berkas_sk_kelurahan->store('legalitas', 'public') : null;
            $pathKetUsaha = $this->berkas_keterangan_usaha ? $this->berkas_keterangan_usaha->store('legalitas', 'public') : null;
            $pathProfil = $this->berkas_profil_dokumentasi ? $this->berkas_profil_dokumentasi->store('legalitas', 'public') : null;

            RiwayatRegistrasi::create([
                'kelompok_id' => $kelompok->id,
                'jenis_permohonan' => 'Registrasi Baru',
                'berkas_berita_acara' => $pathBeritaAcara,
                'berkas_sk_kelurahan' => $pathSk,
                'berkas_keterangan_usaha' => $pathKetUsaha,
                'berkas_profil_dokumentasi' => $pathProfil,
                'tanggal_pengajuan' => now(),
                'status_pengajuan' => 'Verifikasi Staf',
            ]);

            $summary = [
                'nama_kelompok' => $kelompok->nama_kelompok,
                'bidang_usaha' => $finalBidangUsaha,
                'jenis_usaha' => $finalJenisUsaha,
                'nama_ketua' => $namaKetua,
                'nik_ketua' => $nikKetua,
                'jumlah_anggota' => $jumlahAnggotaTersimpan,
                'jumlah_kolam' => $jumlahKolamTersimpan,
                'tanggal_pengajuan' => now()->format('d M Y, H:i'),
            ];
        });

        session()->flash('success', 'Pendaftaran Kelompok Pembudidaya Ikan berhasil dikirim! Dokumen formulir dapat dicetak setelah diverifikasi dan disetujui oleh Kepala Dinas.');

        $this->reset([
            'nama_kelompok',
            'alamat_sekretariat',
            'rt_kelompok',
            'kelurahan_kelompok',
            'kecamatan',
            'tanggal_didirikan',
            'bidang_usaha',
            'bidang_usaha_lainnya',
            'jenis_usaha',
            'jenis_usaha_lainnya',
            'berkas_berita_acara',
            'berkas_sk_kelurahan',
            'berkas_keterangan_usaha',
            'berkas_profil_dokumentasi',
        ]);
        $this->initializeFormState();
        $this->submittedSummary = $summary;
        $this->showSuccessModal = true;
    }

    #[Layout('components.layouts.app')]
    public function render()
    {
        $daftarJabatan = Profesi::where('is_active', true)
            ->whereIn('nama_profesi', Profesi::ALLOWED_JABATAN)
            ->get()
            ->sortBy(fn (Profesi $profesi): int => array_search($profesi->nama_profesi, Profesi::ALLOWED_JABATAN, true))
            ->values();

        return view('livewire.register-pokdakan', [
            'daftarJabatan' => $daftarJabatan,
            'ketuaProfesiIds' => Profesi::where('nama_profesi', 'like', '%Ketua%')->pluck('id')->toArray(),
            'bidangUsahaOptions' => self::BIDANG_USAHA_OPTIONS,
            'komoditasOptions' => self::KOMODITAS_OPTIONS,
            'minPersonil' => self::MIN_PERSONIL,
        ]);
    }
}
