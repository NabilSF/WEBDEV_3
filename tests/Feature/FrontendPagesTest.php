<?php

namespace Tests\Feature;

use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class FrontendPagesTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(DatabaseSeeder::class);
    }
    public function test_dashboard_page_renders_successfully(): void
    {
        $response = $this->get(route('dashboard'));

        $response->assertOk();
        $response->assertSee('Dashboard Inventaris');
        $response->assertSee('Laboratorium Komputer PTIK UNS');
        $response->assertSee('PTIK-PC-001');
    }

    public function test_categories_pages_render_successfully(): void
    {
        $this->get(route('categories.index'))
            ->assertOk()
            ->assertSee('Kategori Inventaris')
            ->assertSee('Perangkat Jaringan');

        $this->get(route('categories.create'))
            ->assertOk()
            ->assertSee('Formulir Kategori Baru');

        $this->get(route('categories.edit', 1))
            ->assertOk()
            ->assertSee('Edit Kategori');
    }

    public function test_locations_pages_render_successfully(): void
    {
        $this->get(route('locations.index'))
            ->assertOk()
            ->assertSee('Lokasi Penyimpanan')
            ->assertSee('Lab Jaringan Komputer');

        $this->get(route('locations.create'))
            ->assertOk()
            ->assertSee('Formulir Lokasi Baru');

        $this->get(route('locations.edit', 1))
            ->assertOk()
            ->assertSee('Edit Lokasi');
    }

    public function test_inventories_pages_and_search_render_successfully(): void
    {
        $this->get(route('inventories.index'))
            ->assertOk()
            ->assertSee('Inventaris Alat Laboratorium')
            ->assertSee('PTIK-NET-004');

        $this->get(route('inventories.index', ['q' => 'MikroTik']))
            ->assertOk()
            ->assertSee('Router MikroTik RB951Ui-2HnD')
            ->assertDontSee('Proyektor Epson EB-X51');

        $this->get(route('inventories.create'))
            ->assertOk()
            ->assertSee('Formulir Inventaris Baru');

        $this->get(route('inventories.show', 1))
            ->assertOk()
            ->assertSee('Detail Inventaris Alat')
            ->assertSee('PTIK-PC-001');

        $this->get(route('inventories.edit', 1))
            ->assertOk()
            ->assertSee('Edit Inventaris');
    }
}
