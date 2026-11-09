<?php

namespace App\Filament\Widgets;

use App\Models\RiwayatRegistrasi;
use Filament\Widgets\ChartWidget as BaseChartWidget;

class ChartWidget extends BaseChartWidget
{
    protected ?string $heading = 'Tren Pengajuan Registrasi Pokdakan Tahun Ini';

    protected static ?int $sort = 2;

    protected function getData(): array
    {
        $bulanList = range(1, 12);
        $data = [];

        foreach ($bulanList as $bulan) {
            $data[] = RiwayatRegistrasi::whereYear('tanggal_pengajuan', now()->year)
                ->whereMonth('tanggal_pengajuan', $bulan)
                ->count();
        }

        return [
            'datasets' => [
                [
                    'label' => 'Pengajuan Masuk',
                    'data' => $data,
                    'backgroundColor' => 'rgba(6, 182, 212, 0.2)',
                    'borderColor' => 'rgb(6, 182, 212)',
                    'fill' => true,
                ],
            ],
            'labels' => ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'],
        ];
    }

    protected function getType(): string
    {
        return 'line';
    }
}
