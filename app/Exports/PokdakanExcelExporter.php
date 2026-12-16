<?php

namespace App\Exports;

use App\Models\Kelompok;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;
use OpenSpout\Common\Entity\Row;
use OpenSpout\Common\Entity\Style\Color;
use OpenSpout\Common\Entity\Style\Style;
use OpenSpout\Writer\XLSX\Writer;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class PokdakanExcelExporter
{
    /**
     * Membuat file Excel (.xlsx) untuk seluruh Pokdakan atau satu Pokdakan tertentu.
     */
    public function download(?Kelompok $kelompok = null): BinaryFileResponse
    {
        $query = Kelompok::query()
            ->with([
                'anggota_kelompoks.pelaku_usaha.jabatanProfesi',
                'kolam_budidayas',
                'latestRiwayatRegistrasi',
            ]);

        if ($kelompok !== null) {
            $query->whereKey($kelompok->getKey());
        } else {
            $query->orderByDesc('created_at');
        }

        /** @var Collection<int, Kelompok> $kelompoks */
        $kelompoks = $query->get();

        $exportDir = storage_path('app/exports');
        File::ensureDirectoryExists($exportDir);
        $xlsxPath = $exportDir.DIRECTORY_SEPARATOR.'pokdakan_export_'.Str::uuid().'.xlsx';

        $writer = new Writer;
        $writer->openToFile($xlsxPath);

        $titleStyle = (new Style)
            ->setFontBold()
            ->setFontSize(13)
            ->setFontColor(Color::DARK_BLUE);

        $subtitleStyle = (new Style)
            ->setFontBold()
            ->setFontSize(10);

        $headerStyle = (new Style)
            ->setFontBold()
            ->setFontColor(Color::WHITE)
            ->setBackgroundColor(Color::DARK_BLUE);

        // =========================================================================
        // SHEET 1: Rekap Data Pokdakan & Kartu KUSUKA
        // =========================================================================
        $sheet1 = $writer->getCurrentSheet();
        $sheet1->setName('Data Pokdakan');

        $writer->addRow(Row::fromValues([
            'DINAS KETAHANAN PANGAN, PERIKANAN, DAN PERTANIAN KOTA BONTANG',
        ], $titleStyle));
        $writer->addRow(Row::fromValues([
            'Rekapitulasi Sistem Pendaftaran Kelompok Pembudidaya Ikan (Pokdakan)',
        ], $subtitleStyle));
        $writer->addRow(Row::fromValues([
            'Tanggal Cetak: '.now()->format('d/m/Y H:i'),
        ]));
        $writer->addRow(Row::fromValues([]));

        $writer->addRow(Row::fromValues([
            'No.',
            'No. Registrasi / SK',
            'Nomor Kartu KUSUKA',
            'Nama Pokdakan',
            'Status Kelompok',
            'Status Pendaftaran',
            'Keterangan Status',
            'Ketua Kelompok',
            'NIK Ketua',
            'No. HP Ketua',
            'Jumlah Pengurus & Anggota',
            'Jumlah Kolam',
            'Total Luas Kolam (m2)',
            'Total Rata-rata Produksi/Bulan (kg)',
            'Bidang Usaha',
            'Jenis Usaha / Komoditas',
            'Alamat Sekretariat',
            'RT',
            'Kelurahan',
            'Kecamatan',
            'Tanggal Berdiri',
            'Tanggal Pengesahan SK',
        ], $headerStyle));

        foreach ($kelompoks as $index => $item) {
            $ketuaAnggota = $item->anggota_kelompoks->first(function ($agt): bool {
                return str_contains(strtolower($agt->jabatan ?? ''), 'ketua');
            });

            $latestRiwayat = $item->latestRiwayatRegistrasi;
            $isApproved = $item->isApprovedByKadis();
            $nomorKusuka = $isApproved
                ? ($latestRiwayat?->nomor_kartu_kusuka ?: ($ketuaAnggota?->pelaku_usaha?->no_kartu_kusuka ?: '-'))
                : '-';
            $tglPengesahan = $isApproved
                ? ($item->tanggal_pengesahan ?? $latestRiwayat?->tanggal_ttd_kadis)
                : null;

            $totalLuas = (float) $item->kolam_budidayas->sum('luas_kolam');
            $totalProduksi = (float) $item->kolam_budidayas->sum('rata_rata_produksi_per_bulan');

            $writer->addRow(Row::fromValues([
                $index + 1,
                $item->no_registrasi ?? '-',
                $nomorKusuka,
                $item->nama_kelompok,
                $item->status ?? 'Aktif',
                $latestRiwayat?->status_pengajuan ?? '-',
                $item->keterangan_status ?? '-',
                $ketuaAnggota?->pelaku_usaha?->nama ?? '-',
                $ketuaAnggota?->pelaku_usaha?->nik ?? '-',
                $ketuaAnggota?->pelaku_usaha?->no_hp ?? '-',
                $item->anggota_kelompoks->count(),
                $item->kolam_budidayas->count(),
                $totalLuas,
                $totalProduksi,
                $item->bidang_usaha ?? '-',
                $item->jenis_usaha ?? '-',
                $item->alamat_sekretariat ?? '-',
                $item->rt ?? '-',
                $item->kelurahan ?? '-',
                $item->kecamatan ?? '-',
                $item->tanggal_didirikan ? $item->tanggal_didirikan->format('d/m/Y') : '-',
                $tglPengesahan ? $tglPengesahan->format('d/m/Y') : '-',
            ]));
        }

        // =========================================================================
        // SHEET 2: Daftar Pengurus & Anggota (Jabatan)
        // =========================================================================
        $sheet2 = $writer->addNewSheetAndMakeItCurrent();
        $sheet2->setName('Pengurus & Jabatan');

        $writer->addRow(Row::fromValues([
            'No.',
            'Nama Pokdakan',
            'NIK',
            'No. KK',
            'No. BPJS Ketenagakerjaan',
            'Nama Lengkap',
            'Jabatan',
            'No. HP',
            'No. Kartu KUSUKA',
            'Alamat Domisili',
            'RT',
            'Kelurahan',
            'Tanggal Bergabung',
        ], $headerStyle));

        $rowNumber = 1;
        foreach ($kelompoks as $item) {
            $isApproved = $item->isApprovedByKadis();
            foreach ($item->anggota_kelompoks as $anggota) {
                $pelaku = $anggota->pelaku_usaha;
                $jabatanLabel = $pelaku?->jabatanProfesi?->nama_profesi
                    ?: ($anggota->jabatan ?: ($pelaku?->getRawOriginal('profesi') ?: '-'));

                $writer->addRow(Row::fromValues([
                    $rowNumber++,
                    $item->nama_kelompok,
                    $pelaku?->nik ?? '-',
                    $pelaku?->no_kk ?? '-',
                    $pelaku?->no_bpjs_ketenagakerjaan ?? '-',
                    $pelaku?->nama ?? '-',
                    $jabatanLabel,
                    $pelaku?->no_hp ?? '-',
                    $isApproved ? ($pelaku?->no_kartu_kusuka ?? '-') : '-',
                    $pelaku?->alamat_jalan ?? '-',
                    $pelaku?->rt ?? '-',
                    $pelaku?->kelurahan ?? '-',
                    $anggota->tanggal_bergabung ? $anggota->tanggal_bergabung->format('d/m/Y') : '-',
                ]));
            }
        }

        // =========================================================================
        // SHEET 3: Daftar Luasan Kolam Budidaya
        // =========================================================================
        $sheet3 = $writer->addNewSheetAndMakeItCurrent();
        $sheet3->setName('Luasan Kolam Budidaya');

        $writer->addRow(Row::fromValues([
            'No.',
            'Nama Pokdakan',
            'Nama Kolam',
            'Luas Kolam (m2)',
            'Komoditas Budidaya',
            'Rata-rata Produksi / Bulan (kg)',
        ], $headerStyle));

        $kolamRow = 1;
        foreach ($kelompoks as $item) {
            foreach ($item->kolam_budidayas as $kolam) {
                $writer->addRow(Row::fromValues([
                    $kolamRow++,
                    $item->nama_kelompok,
                    $kolam->nama_kolam,
                    $kolam->luas_kolam !== null ? (float) $kolam->luas_kolam : 0.0,
                    $kolam->komoditas_budidaya ?? '-',
                    $kolam->rata_rata_produksi_per_bulan !== null ? (float) $kolam->rata_rata_produksi_per_bulan : 0.0,
                ]));
            }
        }

        $writer->close();

        $filename = $kelompok !== null
            ? 'pokdakan_'.Str::slug($kelompok->nama_kelompok).'_'.now()->format('Ymd_His').'.xlsx'
            : 'rekap_pendaftaran_pokdakan_bontang_'.now()->format('Ymd_His').'.xlsx';

        return response()
            ->download($xlsxPath, $filename, [
                'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
            ])
            ->deleteFileAfterSend(true);
    }
}
