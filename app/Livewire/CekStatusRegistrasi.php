<?php

namespace App\Livewire;

use App\Models\AnggotaKelompok;
use App\Models\PelakuUsaha;
use App\Models\RiwayatRegistrasi;
use Livewire\Attributes\Layout;
use Livewire\Component;

class CekStatusRegistrasi extends Component
{
    public $nik = '';

    public ?string $searchedNik = null;

    public ?string $lastSyncedAt = null;

    public $hasil = null;

    public $errorMessage = '';

    public function mount(): void
    {
        $queryNik = request()->query('nik');
        if (is_string($queryNik) && trim($queryNik) !== '') {
            $this->nik = $this->normalizeNik($queryNik);
            $this->cari();
        }
    }

    public function cari(): void
    {
        $this->nik = $this->normalizeNik((string) $this->nik);

        $this->validate([
            'nik' => 'required|string|min:5|max:25',
        ], [
            'nik.required' => 'NIK Ketua Kelompok wajib diisi.',
            'nik.min' => 'NIK tidak valid, minimal 5 digit.',
            'nik.max' => 'NIK maksimal 25 karakter.',
        ]);

        $this->searchedNik = $this->nik;
        $this->loadStatusByNik($this->searchedNik);
    }

    public function refreshStatus(): void
    {
        if (empty($this->searchedNik)) {
            return;
        }

        $this->loadStatusByNik($this->searchedNik);
    }

    protected function normalizeNik(string $nik): string
    {
        return (string) preg_replace('/[\s-]+/', '', trim($nik));
    }

    protected function loadStatusByNik(string $nik): void
    {
        $this->hasil = null;
        $this->errorMessage = '';

        $normalizedNik = $this->normalizeNik($nik);

        $pelakuUsaha = PelakuUsaha::with(['user', 'jabatanProfesi'])
            ->where('nik', $normalizedNik)
            ->orWhereRaw("REPLACE(REPLACE(TRIM(nik), ' ', ''), '-', '') = ?", [$normalizedNik])
            ->first();

        if (! $pelakuUsaha) {
            $this->errorMessage = 'NIK tidak ditemukan di sistem kami. Pastikan NIK Ketua yang dimasukkan sesuai dengan data saat pendaftaran.';

            return;
        }

        $isKetuaByProfile = str_contains(strtolower($pelakuUsaha->nama_jabatan), 'ketua');

        $buildKetuaQuery = function () use ($pelakuUsaha, $isKetuaByProfile) {
            return AnggotaKelompok::query()
                ->where('pelaku_usaha_id', $pelakuUsaha->id)
                ->whereHas('kelompok')
                ->where(function ($q) use ($isKetuaByProfile): void {
                    $q->whereRaw("LOWER(COALESCE(jabatan, '')) LIKE ?", ['%ketua%']);
                    if ($isKetuaByProfile) {
                        $q->orWhereNull('jabatan')
                            ->orWhere('jabatan', '');
                    }
                })
                ->with('kelompok')
                ->latest('id');
        };

        // Prioritaskan kelompok terbaru yang memiliki riwayat pendaftaran
        $ketua = $buildKetuaQuery()
            ->whereHas('kelompok.riwayat_registrasis')
            ->first()
            ?? $buildKetuaQuery()->first();

        if (! $ketua || ! $ketua->kelompok) {
            $anggotaLain = AnggotaKelompok::query()
                ->where('pelaku_usaha_id', $pelakuUsaha->id)
                ->whereHas('kelompok')
                ->with('kelompok')
                ->latest('id')
                ->first();

            if ($anggotaLain && $anggotaLain->kelompok) {
                $jabatanTercatat = $anggotaLain->jabatan ?: $pelakuUsaha->nama_jabatan;
                $this->errorMessage = "NIK ini terdaftar sebagai {$jabatanTercatat} di kelompok \"{$anggotaLain->kelompok->nama_kelompok}\", bukan sebagai Ketua Kelompok. Silakan masukkan NIK Ketua Kelompok.";
            } else {
                $this->errorMessage = 'NIK ini tidak terdaftar sebagai Ketua Kelompok.';
            }

            return;
        }

        $kelompok = $ketua->kelompok->fresh(['latestRiwayatRegistrasi']);

        // Ambil riwayat pendaftaran terbaru secara realtime dari database
        $riwayat = RiwayatRegistrasi::where('kelompok_id', $kelompok->id)
            ->orderByDesc('updated_at')
            ->orderByDesc('id')
            ->first();

        $isApprovedByKadis = $kelompok->isApprovedByKadis();

        $statusPengajuan = $riwayat?->status_pengajuan
            ?? ($kelompok->no_registrasi && $kelompok->tanggal_pengesahan ? 'Selesai' : 'Verifikasi Staf');

        $this->hasil = [
            'kelompok_id' => $kelompok->id,
            'nama_kelompok' => $kelompok->nama_kelompok,
            'status' => $statusPengajuan,
            'tanggal' => $riwayat?->tanggal_pengajuan ?? $kelompok->created_at ?? now(),
            'tanggal_pengesahan' => $isApprovedByKadis ? ($kelompok->tanggal_pengesahan ?? $riwayat?->tanggal_ttd_kadis) : null,
            'updated_at' => ($riwayat?->updated_at ?? $kelompok->updated_at)?->format('d M Y, H:i:s'),
            'email' => $pelakuUsaha->user ? $pelakuUsaha->user->email : $pelakuUsaha->nik.'@pokdakan.bontang.go.id',
            'nik' => $pelakuUsaha->nik,
            'nomor_sk' => $isApprovedByKadis ? ($riwayat?->nomor_sk ?: $kelompok->no_registrasi) : null,
            'berkas_sk_final' => $isApprovedByKadis ? $riwayat?->berkas_sk_final : null,
            'nomor_kartu_kusuka' => $isApprovedByKadis ? ($riwayat?->nomor_kartu_kusuka ?: $pelakuUsaha->no_kartu_kusuka) : null,
            'berkas_kartu_kusuka' => $isApprovedByKadis ? $riwayat?->berkas_kartu_kusuka : null,
            'is_approved_by_kadis' => $isApprovedByKadis,
            'jumlah_kolam' => $kelompok->kolam_budidayas()->count(),
            'total_luas_kolam' => (float) $kelompok->kolam_budidayas()->sum('luas_kolam'),
            'catatan_penolakan' => $riwayat?->catatan_penolakan,
            'status_kelompok' => $kelompok->status,
        ];

        $this->lastSyncedAt = now()->format('H:i:s');
    }

    #[Layout('components.layouts.app')]
    public function render()
    {
        return view('livewire.cek-status-registrasi');
    }
}
