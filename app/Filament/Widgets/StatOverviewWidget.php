<?php

namespace App\Filament\Widgets;

use App\Models\Kelompok;
use App\Models\PelakuUsaha;
use App\Models\RiwayatRegistrasi;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class StatOverviewWidget extends StatsOverviewWidget
{
    protected function getStats(): array
    {
        $totalAktif = Kelompok::where('status', 'Aktif')->count();
        $totalTidakAktif = Kelompok::where('status', 'Tidak Aktif')->count();
        $totalProses = RiwayatRegistrasi::whereNotIn('status_pengajuan', ['Selesai', 'Diterima', 'Ditolak'])->count();
        $totalPelaku = PelakuUsaha::count();

        return [
            Stat::make('Pokdakan Aktif', $totalAktif)
                ->description('Kelompok terdaftar & beroperasi')
                ->descriptionIcon('heroicon-m-check-circle')
                ->color('success'),

            Stat::make('Dalam Alur Verifikasi', $totalProses)
                ->description('Menunggu verifikasi/persetujuan')
                ->descriptionIcon('heroicon-m-clock')
                ->color('warning'),

            Stat::make('Pokdakan Tidak Aktif', $totalTidakAktif)
                ->description('Kelompok vakum/keterangan tersimpan')
                ->descriptionIcon('heroicon-m-pause-circle')
                ->color('danger'),

            Stat::make('Total Pelaku Usaha', $totalPelaku)
                ->description('Pengurus & anggota terdata')
                ->descriptionIcon('heroicon-m-user-group')
                ->color('info'),
        ];
    }
}
