<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class RolePermissionSeeder extends Seeder
{
public function run(): void
    {
        // Reset cached roles and permissions
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        // 1. DEFINISIKAN SEMUA PERMISSION
        $permissions = [
            'kelola user',
            'kelola role',
            'kelola pasien',
            'kelola dokter',
            'kelola poli',
            'kelola jadwal',
            'kelola pendaftaran',
            'lihat laporan',
            'lihat dashboard',
            'cetak dokumen'
        ];

        foreach ($permissions as $permission) {
            Permission::create(['name' => $permission]);
        }

        // 2. BUAT ROLE & ALOKASIKAN PERMISSION
        
        // Super Admin (Semua Hak Akses)
        $roleSuperAdmin = Role::create(['name' => 'Super Admin']);
        $roleSuperAdmin->givePermissionTo(Permission::all());

        // Petugas Pendaftaran
        $rolePetugas = Role::create(['name' => 'Petugas Pendaftaran']);
        $rolePetugas->givePermissionTo([
            'kelola pasien',
            'kelola pendaftaran',
            'cetak dokumen'
        ]);

        // Direktur
        $roleDirektur = Role::create(['name' => 'Direktur']);
        $roleDirektur->givePermissionTo([
            'lihat dashboard',
            'lihat laporan',
            'cetak dokumen'
        ]);

        // 3. BUAT USER DEFAULT UNTUK MASING-MASING ROLE
        
        $superAdmin = User::create([
            'name' => 'Super Admin Utama',
            'email' => 'admin@sistem.com',
            'password' => Hash::make('password123'),
        ]);
        $superAdmin->assignRole($roleSuperAdmin);

        $petugas = User::create([
            'name' => 'Siti Aminah (Petugas)',
            'email' => 'petugas@sistem.com',
            'password' => Hash::make('password123'),
        ]);
        $petugas->assignRole($rolePetugas);

        $direktur = User::create([
            'name' => 'Dr. dr. Budi Santoso, Sp.PD (Direktur)',
            'email' => 'direktur@sistem.com',
            'password' => Hash::make('password123'),
        ]);
        $direktur->assignRole($roleDirektur);
    }
}
