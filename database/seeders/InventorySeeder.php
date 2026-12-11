<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Inventory;
use App\Models\Location;
use Illuminate\Database\Seeder;

class InventorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = Category::pluck('id', 'name');
        $locations = Location::pluck('id', 'name');

        $inventories = [
            [
                'code' => 'PTIK-PC-001',
                'name' => 'PC Praktikum Dell OptiPlex 7090',
                'category' => 'Komputer & Monitor',
                'location' => 'Lab Pemrograman Dasar',
                'quantity' => 30,
                'condition' => 'Baik',
                'description' => 'Intel Core i5 Gen 11, RAM 16GB DDR4, SSD NVMe 512GB, Monitor 24 inci.',
            ],
            [
                'code' => 'PTIK-NET-004',
                'name' => 'Router MikroTik RB951Ui-2HnD',
                'category' => 'Perangkat Jaringan',
                'location' => 'Lab Jaringan Komputer',
                'quantity' => 16,
                'condition' => 'Baik',
                'description' => 'Router praktikum jaringan 5 port Fast Ethernet dengan wireless 2.4GHz.',
            ],
            [
                'code' => 'PTIK-NET-009',
                'name' => 'Switch Cisco Catalyst 2960-X',
                'category' => 'Perangkat Jaringan',
                'location' => 'Lab Jaringan Komputer',
                'quantity' => 4,
                'condition' => 'Dalam Perbaikan',
                'description' => 'Switch manageable 24-port Gigabit; 1 unit sedang reset firmware di ruang teknisi.',
            ],
            [
                'code' => 'PTIK-MM-002',
                'name' => 'Proyektor Epson EB-X51',
                'category' => 'Perangkat Presentasi & Multimedia',
                'location' => 'Lab Multimedia & RPL',
                'quantity' => 3,
                'condition' => 'Baik',
                'description' => '3800 lumens XGA 3LCD, lengkap dengan kabel HDMI dan remote kontrol.',
            ],
            [
                'code' => 'PTIK-TL-007',
                'name' => 'LAN Cable Tester & Crimping Kit',
                'category' => 'Alat Ukur & Perkakas Lab',
                'location' => 'Lab Jaringan Komputer',
                'quantity' => 12,
                'condition' => 'Rusak Ringan',
                'description' => 'Paket tang crimping RJ45 dan tester kabel UTP; beberapa unit butuh penggantian baterai 9V.',
            ],
            [
                'code' => 'PTIK-MM-011',
                'name' => 'Webcam Logitech C922 Pro Stream',
                'category' => 'Perangkat Presentasi & Multimedia',
                'location' => 'Lab Multimedia & RPL',
                'quantity' => 6,
                'condition' => 'Baik',
                'description' => 'Full HD 1080p dengan tripod mini untuk dokumentasi dan kelas hybrid.',
            ],
            [
                'code' => 'PTIK-PC-018',
                'name' => 'Monitor LG 22MK430H-B IPS',
                'category' => 'Komputer & Monitor',
                'location' => 'Lab Pemrograman Dasar',
                'quantity' => 2,
                'condition' => 'Rusak Berat',
                'description' => 'Panel layar bergaris vertikal, dijadwalkan untuk pengajuan penggantian unit.',
            ],
        ];

        foreach ($inventories as $item) {
            $categoryId = $categories[$item['category']] ?? null;
            $locationId = $locations[$item['location']] ?? null;

            if ($categoryId === null || $locationId === null) {
                continue;
            }

            Inventory::updateOrCreate(
                ['code' => $item['code']],
                [
                    'name' => $item['name'],
                    'category_id' => $categoryId,
                    'location_id' => $locationId,
                    'quantity' => $item['quantity'],
                    'condition' => $item['condition'],
                    'description' => $item['description'],
                ]
            );
        }
    }
}
