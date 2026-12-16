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
        $jabatans = [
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
        ];

        foreach ($jabatans as $item) {
            Profesi::updateOrCreate(
                ['nama_profesi' => $item['nama_profesi']],
                [
                    'deskripsi' => $item['deskripsi'],
                    'is_active' => $item['is_active'],
                ]
            );
        }

        // Nonaktifkan opsi lama di luar 4 jabatan inti Pokdakan
        Profesi::whereNotIn('nama_profesi', Profesi::ALLOWED_JABATAN)
            ->update(['is_active' => false]);
    }
}
