<?php

namespace Database\Seeders;

use App\Models\Location;
use Illuminate\Database\Seeder;

class LocationSeeder extends Seeder
{
    public function run(): void
    {
        $locations = [
            [
                'name' => 'Lab Pemrograman Dasar',
                'room' => 'Gedung A Pabelan Lt. 2 — R.201',
                'description' => 'Ruang praktikum pemrograman web, desktop, dan basis data.',
            ],
            [
                'name' => 'Lab Jaringan Komputer',
                'room' => 'Gedung A Pabelan Lt. 2 — R.203',
                'description' => 'Ruang praktikum routing, switching, dan administrasi server.',
            ],
            [
                'name' => 'Lab Multimedia & RPL',
                'room' => 'Gedung B Pabelan Lt. 1 — R.104',
                'description' => 'Ruang praktikum desain antarmuka, animasi, dan rekayasa perangkat lunak.',
            ],
            [
                'name' => 'Lemari Asisten Lab (Cadangan)',
                'room' => 'Ruang Aslab — R.205',
                'description' => 'Penyimpanan perangkat cadangan dan barang baru masuk.',
            ],
        ];

        foreach ($locations as $location) {
            Location::updateOrCreate(
                ['name' => $location['name']],
                [
                    'room' => $location['room'],
                    'description' => $location['description'],
                ]
            );
        }
    }
}
