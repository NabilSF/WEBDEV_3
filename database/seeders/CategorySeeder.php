<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            [
                'name' => 'Komputer & Monitor',
                'description' => 'PC praktikum, laptop lab, dan monitor LED untuk kegiatan perkuliahan.',
            ],
            [
                'name' => 'Perangkat Jaringan',
                'description' => 'Router, switch manageable, access point, dan perangkat praktikum jaringan.',
            ],
            [
                'name' => 'Perangkat Presentasi & Multimedia',
                'description' => 'Proyektor LCD, webcam HD, mikrofon, dan perangkat pendukung kelas.',
            ],
            [
                'name' => 'Alat Ukur & Perkakas Lab',
                'description' => 'Crimping tool, LAN cable tester, multimeter, dan toolkit perawatan PC.',
            ],
            [
                'name' => 'Aksesoris Cadangan',
                'description' => 'Kabel HDMI, konverter USB-C, dan peripheral cadangan (belum terpakai).',
            ],
        ];

        foreach ($categories as $category) {
            Category::updateOrCreate(
                ['name' => $category['name']],
                ['description' => $category['description']]
            );
        }
    }
}
