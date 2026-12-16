<?php

namespace App\Livewire;

use App\Models\AnggotaKelompok;
use App\Models\PelakuUsaha;
use App\Models\RiwayatRegistrasi;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Validate;
use Livewire\Component;

class CekStatusRegistrasi extends Component
{
    #[Validate('required|string|size:16')]
    public $nik;

    public ?string $searchedNik = null;

    public ?string $lastSyncedAt = null;

    public $hasil = null;

    public $errorMessage = '';

    public function cari(): void
    {
        $this->validate();
        $this->searchedNik = (string) $this->nik;
        $this->loadStatusByNik($this->searchedNik);
    }

    public function refreshStatus(): void
    {
        if (empty($this->searchedNik)) {
            return;
        }

        $this->loadStatusByNik($this->searchedNik);
    }

    protected function loadStatusByNik(string $nik): void
    {
        $this->hasil = null;
        $this->errorMessage = '';

        $pelakuUsaha = PelakuUsaha::with('user')->where('nik', $nik)->first();

        if (! $pelakuUsaha) {
            $this->errorMessage = 'NIK tidak ditemukan di sistem kami.';

            return;
        }

        // Cari ketua kelompok
        $ketua = AnggotaKelompok::where('pelaku_usaha_id', $pelakuUsaha->id)
            ->where(function ($q) {
                $q->where('jabatan', 'Ketua')
                    ->orWhere('jabatan', 'like', '%Ketua%');
            })
            ->with('kelompok')
            ->first();

        if (! $ketua || ! $ketua->kelompok) {
            $this->errorMessage = 'NIK ini tidak terdaftar sebagai Ketua Kelompok.';

            return;
        }

        $kelompok = $ketua->kelompok->fresh(['latestRiwayatRegistrasi']);

        // Ambil riwayat pendaftaran terbaru secara realtime dari database
        $riwayat = RiwayatRegistrasi::where('kelompok_id', $kelompok->id)
            ->orderByDesc('updated_at')
            ->orderByDesc('id')
            ->first();

        if (! $riwayat) {
            $this->errorMessage = 'Belum ada riwayat pendaftaran untuk kelompok ini.';

            return;
        }

        $isApprovedByKadis = $kelompok->isApprovedByKadis();

        $this->hasil = [
            'kelompok_id' => $kelompok->id,
            'nama_kelompok' => $kelompok->nama_kelompok,
            'status' => $riwayat->status_pengajuan,
            'tanggal' => $riwayat->tanggal_pengajuan,
            'tanggal_pengesahan' => $isApprovedByKadis ? ($kelompok->tanggal_pengesahan ?? $riwayat->tanggal_ttd_kadis) : null,
            'updated_at' => $riwayat->updated_at?->format('d M Y, H:i:s'),
            'email' => $pelakuUsaha->user ? $pelakuUsaha->user->email : $pelakuUsaha->nik.'@pokdakan.bontang.go.id',
            'nik' => $pelakuUsaha->nik,
            'nomor_sk' => $isApprovedByKadis ? $riwayat->nomor_sk : null,
            'berkas_sk_final' => $isApprovedByKadis ? $riwayat->berkas_sk_final : null,
            'nomor_kartu_kusuka' => $isApprovedByKadis ? ($riwayat->nomor_kartu_kusuka ?: $pelakuUsaha->no_kartu_kusuka) : null,
            'berkas_kartu_kusuka' => $isApprovedByKadis ? $riwayat->berkas_kartu_kusuka : null,
            'is_approved_by_kadis' => $isApprovedByKadis,
            'jumlah_kolam' => $kelompok->kolam_budidayas()->count(),
            'total_luas_kolam' => (float) $kelompok->kolam_budidayas()->sum('luas_kolam'),
            'catatan_penolakan' => $riwayat->catatan_penolakan,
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
