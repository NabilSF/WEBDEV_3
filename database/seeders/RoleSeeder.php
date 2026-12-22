<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

/**
 * Menyiapkan role Spatie dan akun admin laboratorium awal.
 * Aman dijalankan berkali-kali (tidak membuat data ganda).
 *
 * Jalankan: php artisan db:seed --class=RoleSeeder
 */
class RoleSeeder extends Seeder
{
    public function run(): void
    {
        // Bersihkan cache permission Spatie sebelum membuat role
        app(PermissionRegistrar::class)->forgetCachedPermissions();

        foreach (['admin', 'mahasiswa'] as $roleName) {
            Role::firstOrCreate([
                'name' => $roleName,
                'guard_name' => 'web',
            ]);
        }

        $admin = User::firstOrCreate(
            ['email' => 'admin.lab@ptik.uns.ac.id'],
            [
                'name' => 'Admin Laboratorium',
                'password' => Hash::make('password'),
            ]
        );

        $admin->syncRoles(['admin']);
    }
}