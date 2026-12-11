<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        User::firstOrCreate(
            ['email' => 'admin.lab@ptik.uns.ac.id'],
            [
                'name' => 'Admin Lab PTIK',
                'password' => 'password',
            ]
        );

        $this->call([
            CategorySeeder::class,
            LocationSeeder::class,
            InventorySeeder::class,
        ]);
    }
}
