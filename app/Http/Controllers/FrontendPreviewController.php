<?php

namespace App\Http\Controllers;

use App\Models\Loan;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * Controller sementara untuk pratinjau UI Frontend tahap UTS.
 * Struktur data (stdClass) disamakan dengan Model Eloquent agar mudah
 * diganti oleh controller backend (Vanessa) tanpa mengubah Blade views.
 */
class FrontendPreviewController extends Controller
{
    public const CONDITIONS = [
        'Baik',
        'Rusak Ringan',
        'Rusak Berat',
        'Dalam Perbaikan',
    ];

    public function dashboard(): View
    {
        $categories = $this->sampleCategories();
        $locations = $this->sampleLocations();
        $inventories = $this->sampleInventories();

        $conditionSummary = array_fill_keys(self::CONDITIONS, 0);
        $totalUnits = 0;

        foreach ($inventories as $item) {
            $totalUnits += $item->quantity;
            if (isset($conditionSummary[$item->condition])) {
                $conditionSummary[$item->condition]++;
            }
        }

        return view('dashboard.index', [
            'recentLoans' => Loan::with('inventory')->latest('id')->limit(8)->get(),
            'stats' => [
                'total_inventories' => count($inventories),
                'total_units' => $totalUnits,
                'total_categories' => count($categories),
                'total_locations' => count($locations),
            ],
            'conditionSummary' => $conditionSummary,
            'recentInventories' => array_slice($inventories, 0, 5),
        ]);
    }

    /* ---------------- Kategori ---------------- */

    public function categoriesIndex(Request $request): View
    {
        $query = trim((string) $request->query('q', ''));
        $categories = $this->sampleCategories();

        if ($query !== '') {
            $categories = array_values(array_filter($categories, function (object $category) use ($query): bool {
                return str_contains(mb_strtolower($category->name), mb_strtolower($query))
                    || str_contains(mb_strtolower($category->description), mb_strtolower($query));
            }));
        }

        return view('categories.index', [
            'categories' => $categories,
        ]);
    }

    public function categoriesCreate(): View
    {
        return view('categories.create');
    }

    public function categoriesEdit(int $id): View
    {
        $category = $this->findById($this->sampleCategories(), $id);
        abort_if($category === null, 404);

        return view('categories.edit', [
            'category' => $category,
        ]);
    }

    public function categoriesStore(Request $request): RedirectResponse
    {
        $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'description' => ['nullable', 'string', 'max:500'],
        ], [
            'name.required' => 'Nama kategori wajib diisi.',
        ]);

        return redirect()
            ->route('categories.index')
            ->with('info', 'Mode Pratinjau UI: Validasi form kategori berhasil. Penyimpanan ke database akan aktif setelah integrasi backend.');
    }

    public function categoriesUpdate(Request $request, int $id): RedirectResponse
    {
        $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'description' => ['nullable', 'string', 'max:500'],
        ], [
            'name.required' => 'Nama kategori wajib diisi.',
        ]);

        return redirect()
            ->route('categories.index')
            ->with('info', 'Mode Pratinjau UI: Perubahan kategori tervalidasi. Pembaruan database akan aktif setelah integrasi backend.');
    }

    public function categoriesDestroy(int $id): RedirectResponse
    {
        return redirect()
            ->route('categories.index')
            ->with('info', 'Mode Pratinjau UI: Aksi hapus kategori akan terhubung ke database setelah integrasi backend.');
    }

    /* ---------------- Lokasi ---------------- */

    public function locationsIndex(Request $request): View
    {
        $query = trim((string) $request->query('q', ''));
        $locations = $this->sampleLocations();

        if ($query !== '') {
            $locations = array_values(array_filter($locations, function (object $location) use ($query): bool {
                return str_contains(mb_strtolower($location->name), mb_strtolower($query))
                    || str_contains(mb_strtolower($location->room), mb_strtolower($query))
                    || str_contains(mb_strtolower($location->description), mb_strtolower($query));
            }));
        }

        return view('locations.index', [
            'locations' => $locations,
        ]);
    }

    public function locationsCreate(): View
    {
        return view('locations.create');
    }

    public function locationsEdit(int $id): View
    {
        $location = $this->findById($this->sampleLocations(), $id);
        abort_if($location === null, 404);

        return view('locations.edit', [
            'location' => $location,
        ]);
    }

    public function locationsStore(Request $request): RedirectResponse
    {
        $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'room' => ['nullable', 'string', 'max:120'],
            'description' => ['nullable', 'string', 'max:500'],
        ], [
            'name.required' => 'Nama lokasi wajib diisi.',
        ]);

        return redirect()
            ->route('locations.index')
            ->with('info', 'Mode Pratinjau UI: Validasi form lokasi berhasil. Penyimpanan ke database akan aktif setelah integrasi backend.');
    }

    public function locationsUpdate(Request $request, int $id): RedirectResponse
    {
        $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'room' => ['nullable', 'string', 'max:120'],
            'description' => ['nullable', 'string', 'max:500'],
        ], [
            'name.required' => 'Nama lokasi wajib diisi.',
        ]);

        return redirect()
            ->route('locations.index')
            ->with('info', 'Mode Pratinjau UI: Perubahan lokasi tervalidasi. Pembaruan database akan aktif setelah integrasi backend.');
    }

    public function locationsDestroy(int $id): RedirectResponse
    {
        return redirect()
            ->route('locations.index')
            ->with('info', 'Mode Pratinjau UI: Aksi hapus lokasi akan terhubung ke database setelah integrasi backend.');
    }

    /* ---------------- Inventaris ---------------- */

    public function inventoriesIndex(Request $request): View
    {
        $query = trim((string) $request->query('q', ''));
        $categoryId = $request->query('category_id');
        $condition = $request->query('condition');

        $inventories = $this->sampleInventories();

        if ($query !== '') {
            $needle = mb_strtolower($query);
            $inventories = array_values(array_filter($inventories, function (object $item) use ($needle): bool {
                return str_contains(mb_strtolower($item->code), $needle)
                    || str_contains(mb_strtolower($item->name), $needle)
                    || str_contains(mb_strtolower($item->category->name), $needle);
            }));
        }

        if ($categoryId !== null && $categoryId !== '') {
            $inventories = array_values(array_filter($inventories, function (object $item) use ($categoryId): bool {
                return (string) $item->category_id === (string) $categoryId;
            }));
        }

        if ($condition !== null && $condition !== '') {
            $inventories = array_values(array_filter($inventories, function (object $item) use ($condition): bool {
                return $item->condition === $condition;
            }));
        }

        return view('inventories.index', [
            'inventories' => $inventories,
            'categories' => $this->sampleCategories(),
            'conditions' => self::CONDITIONS,
        ]);
    }

    public function inventoriesCreate(): View
    {
        return view('inventories.create', [
            'categories' => $this->sampleCategories(),
            'locations' => $this->sampleLocations(),
            'conditions' => self::CONDITIONS,
        ]);
    }

    public function inventoriesShow(int $id): View
    {
        $inventory = $this->findById($this->sampleInventories(), $id);
        abort_if($inventory === null, 404);

        return view('inventories.show', [
            'inventory' => $inventory,
        ]);
    }

    public function inventoriesEdit(int $id): View
    {
        $inventory = $this->findById($this->sampleInventories(), $id);
        abort_if($inventory === null, 404);

        return view('inventories.edit', [
            'inventory' => $inventory,
            'categories' => $this->sampleCategories(),
            'locations' => $this->sampleLocations(),
            'conditions' => self::CONDITIONS,
        ]);
    }

    public function inventoriesStore(Request $request): RedirectResponse
    {
        $request->validate([
            'code' => ['required', 'string', 'max:50'],
            'name' => ['required', 'string', 'max:150'],
            'category_id' => ['required', 'integer'],
            'location_id' => ['required', 'integer'],
            'quantity' => ['required', 'integer', 'min:1'],
            'condition' => ['required', 'in:'.implode(',', self::CONDITIONS)],
            'description' => ['nullable', 'string', 'max:1000'],
        ], [
            'code.required' => 'Kode alat wajib diisi.',
            'name.required' => 'Nama alat wajib diisi.',
            'category_id.required' => 'Kategori wajib dipilih.',
            'location_id.required' => 'Lokasi penyimpanan wajib dipilih.',
            'quantity.min' => 'Jumlah unit minimal 1.',
            'condition.in' => 'Kondisi alat tidak valid.',
        ]);

        return redirect()
            ->route('inventories.index')
            ->with('info', 'Mode Pratinjau UI: Validasi form inventaris berhasil. Penyimpanan ke database akan aktif setelah integrasi backend.');
    }

    public function inventoriesUpdate(Request $request, int $id): RedirectResponse
    {
        $request->validate([
            'code' => ['required', 'string', 'max:50'],
            'name' => ['required', 'string', 'max:150'],
            'category_id' => ['required', 'integer'],
            'location_id' => ['required', 'integer'],
            'quantity' => ['required', 'integer', 'min:1'],
            'condition' => ['required', 'in:'.implode(',', self::CONDITIONS)],
            'description' => ['nullable', 'string', 'max:1000'],
        ], [
            'code.required' => 'Kode alat wajib diisi.',
            'name.required' => 'Nama alat wajib diisi.',
            'quantity.min' => 'Jumlah unit minimal 1.',
        ]);

        return redirect()
            ->route('inventories.index')
            ->with('info', 'Mode Pratinjau UI: Perubahan inventaris tervalidasi. Pembaruan database akan aktif setelah integrasi backend.');
    }

    public function inventoriesDestroy(int $id): RedirectResponse
    {
        return redirect()
            ->route('inventories.index')
            ->with('info', 'Mode Pratinjau UI: Aksi hapus inventaris akan terhubung ke database setelah integrasi backend.');
    }

    /* ---------------- Sample Data (Lab Komputer PTIK UNS) ---------------- */

    private function sampleCategories(): array
    {
        return [
            (object) [
                'id' => 1,
                'name' => 'Komputer & Monitor',
                'description' => 'PC praktikum, laptop lab, dan monitor LED untuk kegiatan perkuliahan.',
                'inventories_count' => 2,
            ],
            (object) [
                'id' => 2,
                'name' => 'Perangkat Jaringan',
                'description' => 'Router, switch manageable, access point, dan perangkat praktikum jaringan.',
                'inventories_count' => 2,
            ],
            (object) [
                'id' => 3,
                'name' => 'Perangkat Presentasi & Multimedia',
                'description' => 'Proyektor LCD, webcam HD, mikrofon, dan perangkat pendukung kelas.',
                'inventories_count' => 2,
            ],
            (object) [
                'id' => 4,
                'name' => 'Alat Ukur & Perkakas Lab',
                'description' => 'Crimping tool, LAN cable tester, multimeter, dan toolkit perawatan PC.',
                'inventories_count' => 1,
            ],
            (object) [
                'id' => 5,
                'name' => 'Aksesoris Cadangan',
                'description' => 'Kabel HDMI, konverter USB-C, dan peripheral cadangan (belum terpakai).',
                'inventories_count' => 0,
            ],
        ];
    }

    private function sampleLocations(): array
    {
        return [
            (object) [
                'id' => 1,
                'name' => 'Lab Pemrograman Dasar',
                'room' => 'Gedung A Pabelan Lt. 2 — R.201',
                'description' => 'Ruang praktikum pemrograman web, desktop, dan basis data.',
                'inventories_count' => 2,
            ],
            (object) [
                'id' => 2,
                'name' => 'Lab Jaringan Komputer',
                'room' => 'Gedung A Pabelan Lt. 2 — R.203',
                'description' => 'Ruang praktikum routing, switching, dan administrasi server.',
                'inventories_count' => 3,
            ],
            (object) [
                'id' => 3,
                'name' => 'Lab Multimedia & RPL',
                'room' => 'Gedung B Pabelan Lt. 1 — R.104',
                'description' => 'Ruang praktikum desain antarmuka, animasi, dan rekayasa perangkat lunak.',
                'inventories_count' => 2,
            ],
            (object) [
                'id' => 4,
                'name' => 'Lemari Asisten Lab (Cadangan)',
                'room' => 'Ruang Aslab — R.205',
                'description' => 'Penyimpanan perangkat cadangan dan barang baru masuk.',
                'inventories_count' => 0,
            ],
        ];
    }

    private function sampleInventories(): array
    {
        $categories = $this->indexById($this->sampleCategories());
        $locations = $this->indexById($this->sampleLocations());

        return [
            (object) [
                'id' => 1,
                'code' => 'PTIK-PC-001',
                'name' => 'PC Praktikum Dell OptiPlex 7090',
                'category_id' => 1,
                'location_id' => 1,
                'category' => $categories[1],
                'location' => $locations[1],
                'quantity' => 30,
                'condition' => 'Baik',
                'description' => 'Intel Core i5 Gen 11, RAM 16GB DDR4, SSD NVMe 512GB, Monitor 24 inci.',
            ],
            (object) [
                'id' => 2,
                'code' => 'PTIK-NET-004',
                'name' => 'Router MikroTik RB951Ui-2HnD',
                'category_id' => 2,
                'location_id' => 2,
                'category' => $categories[2],
                'location' => $locations[2],
                'quantity' => 16,
                'condition' => 'Baik',
                'description' => 'Router praktikum jaringan 5 port Fast Ethernet dengan wireless 2.4GHz.',
            ],
            (object) [
                'id' => 3,
                'code' => 'PTIK-NET-009',
                'name' => 'Switch Cisco Catalyst 2960-X',
                'category_id' => 2,
                'location_id' => 2,
                'category' => $categories[2],
                'location' => $locations[2],
                'quantity' => 4,
                'condition' => 'Dalam Perbaikan',
                'description' => 'Switch manageable 24-port Gigabit; 1 unit sedang reset firmware di ruang teknisi.',
            ],
            (object) [
                'id' => 4,
                'code' => 'PTIK-MM-002',
                'name' => 'Proyektor Epson EB-X51',
                'category_id' => 3,
                'location_id' => 3,
                'category' => $categories[3],
                'location' => $locations[3],
                'quantity' => 3,
                'condition' => 'Baik',
                'description' => '3800 lumens XGA 3LCD, lengkap dengan kabel HDMI dan remote kontrol.',
            ],
            (object) [
                'id' => 5,
                'code' => 'PTIK-TL-007',
                'name' => 'LAN Cable Tester & Crimping Kit',
                'category_id' => 4,
                'location_id' => 2,
                'category' => $categories[4],
                'location' => $locations[2],
                'quantity' => 12,
                'condition' => 'Rusak Ringan',
                'description' => 'Paket tang crimping RJ45 dan tester kabel UTP; beberapa unit butuh penggantian baterai 9V.',
            ],
            (object) [
                'id' => 6,
                'code' => 'PTIK-MM-011',
                'name' => 'Webcam Logitech C922 Pro Stream',
                'category_id' => 3,
                'location_id' => 3,
                'category' => $categories[3],
                'location' => $locations[3],
                'quantity' => 6,
                'condition' => 'Baik',
                'description' => 'Full HD 1080p dengan tripod mini untuk dokumentasi dan kelas hybrid.',
            ],
            (object) [
                'id' => 7,
                'code' => 'PTIK-PC-018',
                'name' => 'Monitor LG 22MK430H-B IPS',
                'category_id' => 1,
                'location_id' => 1,
                'category' => $categories[1],
                'location' => $locations[1],
                'quantity' => 2,
                'condition' => 'Rusak Berat',
                'description' => 'Panel layar bergaris vertikal, dijadwalkan untuk pengajuan penggantian unit.',
            ],
        ];
    }

    private function indexById(array $items): array
    {
        $indexed = [];
        foreach ($items as $item) {
            $indexed[$item->id] = $item;
        }

        return $indexed;
    }

    private function findById(array $items, int $id): ?object
    {
        foreach ($items as $item) {
            if ($item->id === $id) {
                return $item;
            }
        }

        return null;
    }
}
