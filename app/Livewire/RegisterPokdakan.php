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

    public int $currentStep = 1;

    // Step 1: Data Kelompok
    #[Validate('required|string|max:255')]
    public $nama_kelompok;

    #[Validate('nullable|string|max:255')]
    public $alamat_sekretariat;

    #[Validate('nullable|string|max:255')]
    public $rt_kelompok;

    #[Validate('nullable|string|max:255')]
    public $kelurahan_kelompok;

    #[Validate('nullable|string|max:255')]
    public $kecamatan;

    #[Validate('nullable|date')]
    public $tanggal_didirikan;

    #[Validate('required|string|max:255')]
    public $bidang_usaha;

    #[Validate('required|string|max:255')]
    public $jenis_usaha;

    // Step 2: Data Pengurus & Anggota (Ketua dan Anggota disatukan)
    public array $anggota = [];

    // Step 3: Daftar Luasan Kolam Budidaya
    public array $kolam = [];

    // Step 4: Berkas Legalitas
    #[Validate('nullable|file|mimes:pdf,jpg,png|max:2048')]
    public $berkas_berita_acara;

    #[Validate('nullable|file|mimes:pdf,jpg,png|max:2048')]
    public $berkas_sk_kelurahan;

    #[Validate('nullable|file|mimes:pdf,jpg,png|max:2048')]
    public $berkas_keterangan_usaha;

    #[Validate('nullable|file|mimes:pdf,jpg,png|max:2048')]
    public $berkas_profil_dokumentasi;

    public function mount(): void
    {
        $this->currentStep = 1;
        // Inisialisasi baris pertama sebagai Ketua Pokdakan
        $ketuaProfesi = Profesi::where('nama_profesi', 'like', '%Ketua%')->first();
        $defaultKetuaId = $ketuaProfesi ? $ketuaProfesi->id : null;

        $this->anggota = [
            [
                'nik' => '',
                'no_kk' => '',
                'nama' => '',
                'profesi_id' => $defaultKetuaId,
                'no_hp' => '',
                'alamat_jalan' => '',
                'rt' => '',
                'kelurahan' => '',
            ],
        ];

        $this->kolam = [
            [
                'nama_kolam' => '',
                'luas_kolam' => '',
                'komoditas_budidaya' => '',
                'rata_rata_produksi_per_bulan' => '',
            ],
        ];
    }

    public function addAnggota(): void
    {
        $anggotaProfesi = Profesi::where('nama_profesi', 'like', '%Anggota%')->first()
            ?? Profesi::where('nama_profesi', 'like', '%Pembudidaya%')->first();

        $defaultProfesiId = $anggotaProfesi ? $anggotaProfesi->id : null;

        $this->anggota[] = [
            'nik' => '',
            'no_kk' => '',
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
        if (count($this->anggota) > 1) {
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

    public function nextStep(): void
    {
        if ($this->currentStep === 1) {
            $this->validate([
                'nama_kelompok' => 'required|string|max:255',
                'bidang_usaha' => 'required|string|max:255',
                'jenis_usaha' => 'required|string|max:255',
            ]);
        } elseif ($this->currentStep === 2) {
            $this->validate([
                'anggota' => 'required|array|min:1',
                'anggota.*.nik' => 'required|string|size:16',
                'anggota.*.nama' => 'required|string|max:255',
                'anggota.*.profesi_id' => 'required|exists:profesis,id',
                'anggota.*.no_hp' => 'required|string|max:255',
            ], [
                'anggota.*.nik.required' => 'NIK wajib diisi.',
                'anggota.*.nik.size' => 'NIK harus 16 digit.',
                'anggota.*.nama.required' => 'Nama lengkap wajib diisi.',
                'anggota.*.profesi_id.required' => 'Jabatan wajib dipilih.',
                'anggota.*.no_hp.required' => 'Nomor HP wajib diisi.',
            ]);

            // Validasi duplikasi NIK di form
            $niks = array_filter(array_column($this->anggota, 'nik'));
            if (count($niks) !== count(array_unique($niks))) {
                $this->addError('anggota', 'Terdapat NIK yang duplikat dalam daftar pengurus/anggota.');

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
            $this->validate([
                'kolam' => 'required|array|min:1',
                'kolam.*.nama_kolam' => 'required|string|max:255',
                'kolam.*.luas_kolam' => 'required|numeric|min:0',
                'kolam.*.komoditas_budidaya' => 'required|string|max:255',
                'kolam.*.rata_rata_produksi_per_bulan' => 'required|numeric|min:0',
            ], [
                'kolam.*.nama_kolam.required' => 'Nama kolam wajib diisi.',
                'kolam.*.luas_kolam.required' => 'Luas kolam wajib diisi.',
                'kolam.*.luas_kolam.numeric' => 'Luas kolam harus berupa angka.',
                'kolam.*.komoditas_budidaya.required' => 'Komoditas budidaya wajib diisi.',
                'kolam.*.rata_rata_produksi_per_bulan.required' => 'Rata-rata produksi per bulan wajib diisi.',
                'kolam.*.rata_rata_produksi_per_bulan.numeric' => 'Rata-rata produksi harus berupa angka.',
            ]);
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
            'berkas_berita_acara' => 'nullable|file|mimes:pdf,jpg,png|max:2048',
            'berkas_sk_kelurahan' => 'nullable|file|mimes:pdf,jpg,png|max:2048',
            'berkas_keterangan_usaha' => 'nullable|file|mimes:pdf,jpg,png|max:2048',
            'berkas_profil_dokumentasi' => 'nullable|file|mimes:pdf,jpg,png|max:2048',
        ]);

        $registeredKelompok = null;

        DB::transaction(function () use (&$registeredKelompok) {
            // 1. Simpan Data Kelompok
            $kelompok = Kelompok::create([
                'nama_kelompok' => $this->nama_kelompok,
                'bidang_usaha' => $this->bidang_usaha,
                'jenis_usaha' => $this->jenis_usaha,
                'alamat_sekretariat' => $this->alamat_sekretariat,
                'rt' => $this->rt_kelompok,
                'kelurahan' => $this->kelurahan_kelompok,
                'kecamatan' => $this->kecamatan,
                'tanggal_didirikan' => $this->tanggal_didirikan,
            ]);

            $registeredKelompok = $kelompok;

            $profesis = Profesi::all()->keyBy('id');

            // 2. Simpan Semua Personil (Ketua dan Anggota)
            foreach ($this->anggota as $agt) {
                if (! empty($agt['nik']) && ! empty($agt['nama'])) {
                    $profesiModel = $profesis->get($agt['profesi_id']);
                    $namaJabatan = $profesiModel ? $profesiModel->nama_profesi : 'Anggota';

                    $pelakuUsaha = PelakuUsaha::updateOrCreate(
                        ['nik' => $agt['nik']],
                        [
                            'no_kk' => $agt['no_kk'] ?? null,
                            'nama' => $agt['nama'],
                            'profesi_id' => $agt['profesi_id'],
                            'profesi' => $namaJabatan,
                            'no_hp' => $agt['no_hp'] ?? null,
                            'alamat_jalan' => $agt['alamat_jalan'] ?? null,
                            'rt' => $agt['rt'] ?? null,
                            'kelurahan' => $agt['kelurahan'] ?? null,
                        ]
                    );

                    $jabatan = match (true) {
                        str_contains(strtolower($namaJabatan), 'ketua') => 'Ketua',
                        str_contains(strtolower($namaJabatan), 'sekretaris') => 'Sekretaris',
                        str_contains(strtolower($namaJabatan), 'bendahara') => 'Bendahara',
                        default => 'Anggota',
                    };

                    AnggotaKelompok::create([
                        'kelompok_id' => $kelompok->id,
                        'pelaku_usaha_id' => $pelakuUsaha->id,
                        'jabatan' => $jabatan,
                        'tanggal_bergabung' => now(),
                    ]);
                }
            }

            // 3. Simpan Daftar Luasan Kolam Budidaya
            foreach ($this->kolam as $klm) {
                if (! empty($klm['nama_kolam'])) {
                    KolamBudidaya::create([
                        'kelompok_id' => $kelompok->id,
                        'nama_kolam' => $klm['nama_kolam'],
                        'luas_kolam' => $klm['luas_kolam'] !== '' ? $klm['luas_kolam'] : null,
                        'komoditas_budidaya' => $klm['komoditas_budidaya'] ?? null,
                        'rata_rata_produksi_per_bulan' => $klm['rata_rata_produksi_per_bulan'] !== '' ? $klm['rata_rata_produksi_per_bulan'] : null,
                    ]);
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
        });

        session()->flash('success', 'Pendaftaran Kelompok Pembudidaya Ikan berhasil dikirim!');

        if ($registeredKelompok) {
            session()->flash('registered_kelompok_id', $registeredKelompok->id);
            session()->flash('registered_kelompok_nama', $registeredKelompok->nama_kelompok);
        }

        $this->reset();
        $this->mount();
    }

    #[Layout('components.layouts.app')]
    public function render()
    {
        return view('livewire.register-pokdakan', [
            'daftarJabatan' => Profesi::where('is_active', true)->get(),
            'ketuaProfesiIds' => Profesi::where('nama_profesi', 'like', '%Ketua%')->pluck('id')->toArray(),
        ]);
    }
}
