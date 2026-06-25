<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use App\Models\User;
use App\Models\Admin; // Import model Admin
use Illuminate\Support\Facades\Hash;

class RolePermissionSeeder extends Seeder
{
    public function run(): void
    {
        // Reset cached roles and permissions
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        // 1. DEFINISIKAN PERMISSIONS
        $permissions = [
            'kelola user', 'kelola role', 'kelola pasien', 'kelola dokter',
            'kelola poli', 'kelola jadwal', 'kelola pendaftaran',
            'lihat laporan', 'lihat dashboard', 'cetak dokumen', 'ubah status pendaftaran'
        ];

        foreach ($permissions as $permission) {
            Permission::create(['name' => $permission]);
        }

        // 2. BUAT ROLES
        $roleSuperAdmin = Role::create(['name' => 'Super Admin']);
        $roleSuperAdmin->givePermissionTo(Permission::all());

        $rolePetugas = Role::create(['name' => 'Petugas Pendaftaran']);
        $rolePetugas->givePermissionTo(['kelola pasien', 'kelola pendaftaran', 'cetak dokumen']);

        $roleDirektur = Role::create(['name' => 'Direktur']);
        $roleDirektur->givePermissionTo(['lihat dashboard', 'lihat laporan', 'cetak dokumen']);

        // Tambahkan Role Dokter Baru
        $roleDokter = Role::Create(['name' => 'Dokter']);
        $roleDokter->givePermissionTo(['kelola pendaftaran', 'ubah status pendaftaran']);

        // 3. DATA USER (Array agar lebih ringkas)
        $usersData = [
            [
                'name' => 'Super Admin Utama',
                'email' => 'admin@sistem.com',
                'role' => $roleSuperAdmin
            ],
            [
                'name' => 'Siti Aminah (Petugas)',
                'email' => 'petugas@sistem.com',
                'role' => $rolePetugas
            ],
            [
                'name' => 'Dr. dr. Budi Santoso, Sp.PD (Direktur)',
                'email' => 'direktur@sistem.com',
                'role' => $roleDirektur
            ]
        ];

        // 4. LOOPING UNTUK MEMBUAT USER DAN DUPLIKASI KE TABEL ADMINS
        foreach ($usersData as $userData) {
            $user = User::create([
                'name'     => $userData['name'],
                'email'    => $userData['email'],
                'password' => Hash::make('password123'),
            ]);

            $user->assignRole($userData['role']);

            // Sinkronisasi ke tabel admins
            Admin::create([
                'name'     => $user->name,
                'email'    => $user->email,
                'password' => $user->password, // Password sudah ter-hash dari User
            ]);
        }
    }
}