<?php

namespace Database\Seeders;

use App\Models\Profesi;
use Illuminate\Database\Seeder;

class ProfesiSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $profesis = [
            [
                'nama_profesi' => 'Ketua Pokdakan',
                'deskripsi' => 'Ketua penanggung jawab kelompok pembudidaya ikan',
                'is_active' => true,
            ],
            [
                'nama_profesi' => 'Sekretaris',
                'deskripsi' => 'Sekretaris administrasi kelompok pembudidaya ikan',
                'is_active' => true,
            ],
            [
                'nama_profesi' => 'Bendahara',
                'deskripsi' => 'Bendahara keuangan kelompok pembudidaya ikan',
                'is_active' => true,
            ],
            [
                'nama_profesi' => 'Anggota Pokdakan',
                'deskripsi' => 'Anggota kelompok pembudidaya ikan',
                'is_active' => true,
            ],
            [
                'nama_profesi' => 'Pembudidaya Ikan',
                'deskripsi' => 'Pelaku usaha budidaya perikanan air tawar / payau / laut',
                'is_active' => true,
            ],
            [
                'nama_profesi' => 'Nelayan Tangkap',
                'deskripsi' => 'Pelaku penangkapan ikan di laut atau perairan umum',
                'is_active' => true,
            ],
            [
                'nama_profesi' => 'Pengolah Hasil Perikanan',
                'deskripsi' => 'Pelaku pengolahan dan hilirisasi produk perikanan',
                'is_active' => true,
            ],
            [
                'nama_profesi' => 'Pemasar Hasil Perikanan',
                'deskripsi' => 'Pelaku pemasaran dan distribusi komoditas perikanan',
                'is_active' => true,
            ],
        ];

        foreach ($profesis as $item) {
            Profesi::firstOrCreate(
                ['nama_profesi' => $item['nama_profesi']],
                [
                    'deskripsi' => $item['deskripsi'],
                    'is_active' => $item['is_active'],
                ]
            );
        }
    }
}
