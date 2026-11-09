<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class UserRolePermissionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // 1. Daftar seluruh Permission
        $permissions = [
            // User & Role Management
            'View Any User', 'View User', 'Create User', 'Update User', 'Delete User', 'Restore User', 'Force Delete User',
            'View Any Role', 'View Role', 'Create Role', 'Update Role', 'Delete Role', 'Restore Role', 'Force Delete Role',
            'View Any Permission', 'View Permission', 'Create Permission', 'Update Permission', 'Delete Permission', 'Restore Permission', 'Force Delete Permission',

            // Resource Permissions
            'View Any Kelompok', 'View Kelompok', 'Create Kelompok', 'Update Kelompok', 'Delete Kelompok',
            'View Any Pelaku Usaha', 'View Pelaku Usaha', 'Create Pelaku Usaha', 'Update Pelaku Usaha', 'Delete Pelaku Usaha',
            'View Any Penyuluh', 'View Penyuluh', 'Create Penyuluh', 'Update Penyuluh', 'Delete Penyuluh',
            'View Any Profesi', 'View Profesi', 'Create Profesi', 'Update Profesi', 'Delete Profesi',
            'View Any Riwayat Registrasi', 'View Riwayat Registrasi', 'Create Riwayat Registrasi', 'Update Riwayat Registrasi', 'Delete Riwayat Registrasi',

            // Workflow Stage Permissions
            'Verifikasi Lapangan Pokdakan',   // Dilakukan Penyuluh di lapangan
            'Verifikasi Berkas Pokdakan',     // Dilakukan Staf Pembudidaya di kantor
            'Persetujuan Kabid Pokdakan',     // Dilakukan Kabid
            'TTD Kadis Pokdakan',             // Dilakukan Kadis
            'Finalisasi Registrasi Pokdakan', // Staf kantor merekap & menerbitkan SK
            'Tolak Registrasi Pokdakan',      // Menolak / mengembalikan berkas

            // Special Business Rule Permissions
            'Kelola Status Kelompok',         // Mengubah status Aktif, Tidak Aktif, Bubar
            'Rekap Laporan Pokdakan',         // Ekspor excel dan laporan berkala
            'Ajukan Mutasi Pokdakan',         // Perubahan data setelah 1 tahun
        ];

        foreach ($permissions as $permission) {
            Permission::firstOrCreate(['name' => $permission]);
        }

        // 2. Pemetaan Role & Permission
        $roles = [
            'Administrator' => $permissions, // Administrator memiliki semua hak akses

            'Staf Pembudidaya' => [
                'View Any Kelompok', 'View Kelompok', 'Create Kelompok', 'Update Kelompok', 'Delete Kelompok',
                'View Any Pelaku Usaha', 'View Pelaku Usaha', 'Create Pelaku Usaha', 'Update Pelaku Usaha',
                'View Any Penyuluh', 'View Penyuluh',
                'View Any Profesi', 'View Profesi', 'Create Profesi', 'Update Profesi',
                'View Any Riwayat Registrasi', 'View Riwayat Registrasi', 'Create Riwayat Registrasi', 'Update Riwayat Registrasi',
                'Verifikasi Berkas Pokdakan',
                'Finalisasi Registrasi Pokdakan',
                'Tolak Registrasi Pokdakan',
                'Kelola Status Kelompok',
                'Rekap Laporan Pokdakan',
                'Ajukan Mutasi Pokdakan',
            ],

            'Penyuluh' => [
                'View Any Kelompok', 'View Kelompok',
                'View Any Pelaku Usaha', 'View Pelaku Usaha',
                'View Any Riwayat Registrasi', 'View Riwayat Registrasi',
                'Verifikasi Lapangan Pokdakan',
            ],

            'Kabid' => [
                'View Any Kelompok', 'View Kelompok',
                'View Any Riwayat Registrasi', 'View Riwayat Registrasi',
                'Persetujuan Kabid Pokdakan',
                'Tolak Registrasi Pokdakan',
                'Rekap Laporan Pokdakan',
            ],

            'Kadis' => [
                'View Any Kelompok', 'View Kelompok',
                'View Any Riwayat Registrasi', 'View Riwayat Registrasi',
                'TTD Kadis Pokdakan',
                'Rekap Laporan Pokdakan',
            ],

            'Ketua Kelompok' => [
                'View Kelompok',
                'View Pelaku Usaha',
                'View Riwayat Registrasi',
                'Ajukan Mutasi Pokdakan',
            ],

            'User' => [],
        ];

        foreach ($roles as $roleName => $rolePermissions) {
            $role = Role::firstOrCreate(['name' => $roleName]);
            $role->syncPermissions(array_filter($rolePermissions));
        }

        // 3. Akun Pengguna Default untuk Pengujian & Operasional
        $users = [
            [
                'name' => 'Administrator SI-DKP3',
                'email' => 'admin@starter.com',
                'password' => Hash::make('12345678'),
                'role' => 'Administrator',
            ],
            [
                'name' => 'Staf Bidang Perikanan Budidaya',
                'email' => 'staf@dkp3.bontang.go.id',
                'password' => Hash::make('12345678'),
                'role' => 'Staf Pembudidaya',
            ],
            [
                'name' => 'Penyuluh Perikanan Lapangan',
                'email' => 'penyuluh@dkp3.bontang.go.id',
                'password' => Hash::make('12345678'),
                'role' => 'Penyuluh',
            ],
            [
                'name' => 'Kepala Bidang Perikanan Budidaya',
                'email' => 'kabid@dkp3.bontang.go.id',
                'password' => Hash::make('12345678'),
                'role' => 'Kabid',
            ],
            [
                'name' => 'Kepala Dinas Perikanan DKP3',
                'email' => 'kadis@dkp3.bontang.go.id',
                'password' => Hash::make('12345678'),
                'role' => 'Kadis',
            ],
        ];

        foreach ($users as $userData) {
            $user = User::firstOrCreate(
                ['email' => $userData['email']],
                [
                    'name' => $userData['name'],
                    'password' => $userData['password'],
                ]
            );

            $user->syncRoles([$userData['role']]);
        }
    }
}
