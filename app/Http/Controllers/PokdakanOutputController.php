<?php

namespace App\Http\Controllers;

use App\Exports\PokdakanExcelExporter;
use App\Models\Kelompok;
use App\Support\QrCodeSvg;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Response;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class PokdakanOutputController extends Controller
{
    public function __construct(
        private readonly PokdakanExcelExporter $exporter
    ) {}

    public function formulir(Kelompok $kelompok): View|Response
    {
        $kelompok->load([
            'anggota_kelompoks.pelaku_usaha.jabatanProfesi',
            'kolam_budidayas',
            'latestRiwayatRegistrasi',
        ]);

        $riwayat = $kelompok->latestRiwayatRegistrasi;

        if (! $kelompok->isApprovedByKadis()) {
            return response()->view('pokdakan.formulir-belum-terverifikasi', [
                'kelompok' => $kelompok,
                'riwayat' => $riwayat,
            ], 403);
        }

        $ketua = $kelompok->anggota_kelompoks->first(function ($anggota): bool {
            return str_contains(strtolower($anggota->jabatan ?? ''), 'ketua');
        });

        $nomorSk = $riwayat?->nomor_sk ?: ($kelompok->no_registrasi ?: '-');
        $nomorKartuKusuka = $riwayat?->nomor_kartu_kusuka
            ?: $ketua?->pelaku_usaha?->no_kartu_kusuka;
        $tanggalPengesahan = $riwayat?->tanggal_ttd_kadis?->format('d F Y')
            ?? $kelompok->tanggal_pengesahan?->format('d F Y')
            ?? now()->format('d F Y');

        $verificationText = implode("\n", [
            'DOKUMEN TERVERIFIKASI RESMI',
            'Dokumen ini telah terverifikasi dan resmi dikeluarkan oleh Dinas Ketahanan Pangan, Pertanian, dan Perikanan Kota Bontang serta telah disetujui oleh Kepala Dinas.',
            'Pokdakan: '.$kelompok->nama_kelompok,
            'No. SK: '.$nomorSk,
            'Tgl Pengesahan: '.$tanggalPengesahan,
        ]);

        return view('pokdakan.formulir', [
            'kelompok' => $kelompok,
            'ketua' => $ketua,
            'riwayat' => $riwayat,
            'nomorKartuKusuka' => $nomorKartuKusuka,
            'tanggalPengesahan' => $tanggalPengesahan,
            'verificationText' => $verificationText,
            'qrCodeSvg' => QrCodeSvg::generate($verificationText, 150),
            'totalLuasKolam' => (float) $kelompok->kolam_budidayas->sum('luas_kolam'),
            'totalProduksiBulanan' => (float) $kelompok->kolam_budidayas->sum('rata_rata_produksi_per_bulan'),
        ]);
    }

    public function exportAllExcel(): BinaryFileResponse
    {
        $user = auth()->user();

        abort_unless(
            $user !== null && (
                $user->hasAnyRole(['Administrator', 'Staf Pembudidaya', 'Kabid', 'Kadis'])
                || $user->can('Rekap Laporan Pokdakan')
            ),
            403
        );

        return $this->exporter->download();
    }

    public function exportSingleExcel(Kelompok $kelompok): BinaryFileResponse
    {
        $user = auth()->user();

        abort_unless(
            $user !== null && (
                $user->hasAnyRole(['Administrator', 'Staf Pembudidaya', 'Kabid', 'Kadis', 'Ketua Kelompok'])
                || $user->can('Rekap Laporan Pokdakan')
            ),
            403
        );

        return $this->exporter->download($kelompok);
    }
}
