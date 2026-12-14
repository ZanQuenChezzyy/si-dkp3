<?php

namespace App\Http\Controllers;

use App\Exports\PokdakanExcelExporter;
use App\Models\Kelompok;
use Illuminate\Contracts\View\View;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class PokdakanOutputController extends Controller
{
    public function __construct(
        private readonly PokdakanExcelExporter $exporter
    ) {}

    public function formulir(Kelompok $kelompok): View
    {
        $kelompok->load([
            'anggota_kelompoks.pelaku_usaha.jabatanProfesi',
            'kolam_budidayas',
            'latestRiwayatRegistrasi',
        ]);

        $ketua = $kelompok->anggota_kelompoks->first(function ($anggota): bool {
            return str_contains(strtolower($anggota->jabatan ?? ''), 'ketua');
        });

        $riwayat = $kelompok->latestRiwayatRegistrasi;
        $nomorKartuKusuka = $riwayat?->nomor_kartu_kusuka
            ?: $ketua?->pelaku_usaha?->no_kartu_kusuka;

        return view('pokdakan.formulir', [
            'kelompok' => $kelompok,
            'ketua' => $ketua,
            'riwayat' => $riwayat,
            'nomorKartuKusuka' => $nomorKartuKusuka,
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
