<?php

namespace App\Livewire;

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

        if (!$pelakuUsaha) {
            $this->errorMessage = 'NIK tidak ditemukan di sistem kami.';
            return;
        }

        // Cari ketua kelompok
        $ketua = \App\Models\AnggotaKelompok::where('pelaku_usaha_id', $pelakuUsaha->id)
            ->where('jabatan', 'Ketua')
            ->first();

        if (!$ketua) {
            $this->errorMessage = 'NIK ini tidak terdaftar sebagai Ketua Kelompok.';
            return;
        }

        $kelompok = $ketua->kelompok;

        // Ambil riwayat pendaftaran terbaru
        $riwayat = RiwayatRegistrasi::where('kelompok_id', $kelompok->id)
            ->orderBy('created_at', 'desc')
            ->first();

        if (!$riwayat) {
            $this->errorMessage = 'Belum ada riwayat pendaftaran untuk kelompok ini.';
            return;
        }

        $this->hasil = [
            'nama_kelompok' => $kelompok->nama_kelompok,
            'status' => $riwayat->status_pengajuan,
            'tanggal' => $riwayat->tanggal_pengajuan,
            'email' => $pelakuUsaha->user ? $pelakuUsaha->user->email : $pelakuUsaha->nik . '@pokdakan.bontang.go.id',
            'nik' => $pelakuUsaha->nik,
        ];
    }

    #[Layout('components.layouts.app')]
    public function render()
    {
        return view('livewire.cek-status-registrasi');
    }
}
