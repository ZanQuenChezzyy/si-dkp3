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

    public $hasil = null;

    public $errorMessage = '';

    public function cari()
    {
        $this->validate();
        $this->hasil = null;
        $this->errorMessage = '';

        $pelakuUsaha = PelakuUsaha::where('nik', $this->nik)->first();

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
            ->first();

        if (! $ketua) {
            $this->errorMessage = 'NIK ini tidak terdaftar sebagai Ketua Kelompok.';

            return;
        }

        $kelompok = $ketua->kelompok;

        // Ambil riwayat pendaftaran terbaru
        $riwayat = RiwayatRegistrasi::where('kelompok_id', $kelompok->id)
            ->orderBy('created_at', 'desc')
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
    }

    #[Layout('components.layouts.app')]
    public function render()
    {
        return view('livewire.cek-status-registrasi');
    }
}
