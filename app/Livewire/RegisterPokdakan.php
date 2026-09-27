<?php

namespace App\Livewire;

use Livewire\Component;
use Livewire\WithFileUploads;
use Livewire\Attributes\Validate;
use Livewire\Attributes\Layout;

class RegisterPokdakan extends Component
{
    use WithFileUploads;

    public $currentStep = 1;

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

    // Step 2: Data Ketua
    #[Validate('required|string|size:16')]
    public $nik;

    #[Validate('nullable|string|max:20')]
    public $no_kk;

    #[Validate('required|string|max:255')]
    public $nama_ketua;

    #[Validate('required|string|max:255')]
    public $no_hp;

    #[Validate('nullable|string|max:255')]
    public $alamat_jalan;

    #[Validate('nullable|string|max:255')]
    public $rt_ketua;

    #[Validate('nullable|string|max:255')]
    public $kelurahan_ketua;

    // Step 3: Anggota Kelompok
    public $anggota = [];

    // Step 4: Berkas Legalitas
    #[Validate('nullable|file|mimes:pdf,jpg,png|max:2048')]
    public $berkas_berita_acara;

    #[Validate('nullable|file|mimes:pdf,jpg,png|max:2048')]
    public $berkas_sk_kelurahan;

    #[Validate('nullable|file|mimes:pdf,jpg,png|max:2048')]
    public $berkas_keterangan_usaha;

    #[Validate('nullable|file|mimes:pdf,jpg,png|max:2048')]
    public $berkas_profil_dokumentasi;

    public function mount()
    {
        $this->currentStep = 1;
        // Tambahkan satu form kosong anggota by default
        $this->addAnggota();
    }

    public function addAnggota()
    {
        $this->anggota[] = ['nik' => '', 'nama' => '', 'jabatan' => 'Anggota', 'no_hp' => ''];
    }

    public function removeAnggota($index)
    {
        unset($this->anggota[$index]);
        $this->anggota = array_values($this->anggota);
    }

    public function nextStep()
    {
        if ($this->currentStep == 1) {
            $this->validate([
                'nama_kelompok' => 'required|string|max:255',
                'bidang_usaha' => 'required|string|max:255',
                'jenis_usaha' => 'required|string|max:255',
            ]);
        } elseif ($this->currentStep == 2) {
            $this->validate([
                'nik' => 'required|string|size:16',
                'nama_ketua' => 'required|string|max:255',
                'no_hp' => 'required|string|max:255',
            ]);
        } elseif ($this->currentStep == 3) {
            $this->validate([
                'anggota.*.nik' => 'required|string|size:16',
                'anggota.*.nama' => 'required|string|max:255',
                'anggota.*.jabatan' => 'required|string|max:255',
            ], [
                'anggota.*.nik.required' => 'NIK Anggota harus diisi.',
                'anggota.*.nik.size' => 'NIK Anggota harus 16 digit.',
                'anggota.*.nama.required' => 'Nama Anggota harus diisi.',
            ]);
        }

        $this->currentStep++;
    }

    public function previousStep()
    {
        $this->currentStep--;
    }

    public function submit()
    {
        $this->validate();

        \Illuminate\Support\Facades\DB::transaction(function () {
            // 1. Simpan Pelaku Usaha (Ketua)
            $pelakuUsaha = \App\Models\PelakuUsaha::firstOrCreate(
                ['nik' => $this->nik],
                [
                    'no_kk' => $this->no_kk,
                    'nama' => $this->nama_ketua,
                    'no_hp' => $this->no_hp,
                    'alamat_jalan' => $this->alamat_jalan,
                    'rt' => $this->rt_ketua,
                    'kelurahan' => $this->kelurahan_ketua,
                ]
            );

            // 2. Simpan Kelompok
            $kelompok = \App\Models\Kelompok::create([
                'nama_kelompok' => $this->nama_kelompok,
                'bidang_usaha' => $this->bidang_usaha,
                'jenis_usaha' => $this->jenis_usaha,
                'alamat_sekretariat' => $this->alamat_sekretariat,
                'rt' => $this->rt_kelompok,
                'kelurahan' => $this->kelurahan_kelompok,
                'kecamatan' => $this->kecamatan,
                'tanggal_didirikan' => $this->tanggal_didirikan,
            ]);

            // 3. Simpan Anggota Kelompok (Ketua)
            \App\Models\AnggotaKelompok::create([
                'kelompok_id' => $kelompok->id,
                'pelaku_usaha_id' => $pelakuUsaha->id,
                'jabatan' => 'Ketua',
                'tanggal_bergabung' => now(),
            ]);

            // 4. Simpan Anggota Kelompok (Lainnya)
            foreach ($this->anggota as $agt) {
                if (!empty($agt['nik']) && !empty($agt['nama'])) {
                    $anggotaPelakuUsaha = \App\Models\PelakuUsaha::firstOrCreate(
                        ['nik' => $agt['nik']],
                        [
                            'nama' => $agt['nama'],
                            'no_hp' => $agt['no_hp'] ?? null,
                        ]
                    );

                    \App\Models\AnggotaKelompok::create([
                        'kelompok_id' => $kelompok->id,
                        'pelaku_usaha_id' => $anggotaPelakuUsaha->id,
                        'jabatan' => $agt['jabatan'] ?? 'Anggota',
                        'tanggal_bergabung' => now(),
                    ]);
                }
            }

            // 5. Upload & Simpan Riwayat Registrasi
            $pathBeritaAcara = $this->berkas_berita_acara ? $this->berkas_berita_acara->store('legalitas', 'public') : null;
            $pathSk = $this->berkas_sk_kelurahan ? $this->berkas_sk_kelurahan->store('legalitas', 'public') : null;
            $pathKetUsaha = $this->berkas_keterangan_usaha ? $this->berkas_keterangan_usaha->store('legalitas', 'public') : null;
            $pathProfil = $this->berkas_profil_dokumentasi ? $this->berkas_profil_dokumentasi->store('legalitas', 'public') : null;

            \App\Models\RiwayatRegistrasi::create([
                'kelompok_id' => $kelompok->id,
                'jenis_permohonan' => 'Registrasi Baru',
                'berkas_berita_acara' => $pathBeritaAcara,
                'berkas_sk_kelurahan' => $pathSk,
                'berkas_keterangan_usaha' => $pathKetUsaha,
                'berkas_profil_dokumentasi' => $pathProfil,
                'tanggal_pengajuan' => now(),
                'status_pengajuan' => 'Proses',
            ]);
        });
        
        session()->flash('success', 'Registrasi Kelompok Pembudidaya Ikan berhasil disubmit!');
        
        $this->reset();
        $this->currentStep = 1;
        $this->addAnggota();
    }

    #[Layout('components.layouts.app')]
    public function render()
    {
        return view('livewire.register-pokdakan');
    }
}
