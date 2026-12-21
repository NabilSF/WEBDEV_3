<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $adminRole = Role::firstOrCreate(['name' => 'admin', 'guard_name' => 'web']);
        Role::firstOrCreate(['name' => 'mahasiswa', 'guard_name' => 'web']);

        $admin = User::firstOrCreate(
            ['email' => 'admin.lab@ptik.uns.ac.id'],
            [
                'name' => 'Admin Lab PTIK',
                'password' => 'password',
            ]
        );
        $admin->assignRole($adminRole);

        $this->call([
            CategorySeeder::class,
            LocationSeeder::class,
            InventorySeeder::class,
        ]);
    }
}
