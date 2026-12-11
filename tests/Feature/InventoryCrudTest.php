<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Inventory;
use App\Models\Location;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class InventoryCrudTest extends TestCase
{
    use RefreshDatabase;

    public function test_can_list_search_and_filter_inventories(): void
    {
        $catNet = Category::create(['name' => 'Perangkat Jaringan']);
        $catPc = Category::create(['name' => 'Komputer & Monitor']);
        $loc = Location::create(['name' => 'Lab Jaringan Komputer']);

        Inventory::create([
            'code' => 'PTIK-NET-004',
            'name' => 'Router MikroTik RB951Ui-2HnD',
            'category_id' => $catNet->id,
            'location_id' => $loc->id,
            'quantity' => 10,
            'condition' => 'Baik',
        ]);

        Inventory::create([
            'code' => 'PTIK-PC-018',
            'name' => 'Monitor LG 22MK430H-B IPS',
            'category_id' => $catPc->id,
            'location_id' => $loc->id,
            'quantity' => 2,
            'condition' => 'Rusak Berat',
        ]);

        // Search by code
        $this->get(route('inventories.index', ['q' => 'PTIK-NET-004']))
            ->assertOk()
            ->assertSee('Router MikroTik RB951Ui-2HnD')
            ->assertDontSee('Monitor LG 22MK430H-B IPS');

        // Search by category name
        $this->get(route('inventories.index', ['q' => 'Komputer']))
            ->assertOk()
            ->assertSee('Monitor LG 22MK430H-B IPS')
            ->assertDontSee('Router MikroTik RB951Ui-2HnD');

        // Filter by category_id
        $this->get(route('inventories.index', ['category_id' => $catNet->id]))
            ->assertOk()
            ->assertSee('PTIK-NET-004')
            ->assertDontSee('PTIK-PC-018');

        // Filter by condition
        $this->get(route('inventories.index', ['condition' => 'Rusak Berat']))
            ->assertOk()
            ->assertSee('PTIK-PC-018')
            ->assertDontSee('PTIK-NET-004');
    }

    public function test_can_create_inventory(): void
    {
        $category = Category::create(['name' => 'Perangkat Presentasi']);
        $location = Location::create(['name' => 'Lab Multimedia']);

        $response = $this->post(route('inventories.store'), [
            'code' => 'PTIK-MM-050',
            'name' => 'Proyektor BenQ MX560',
            'category_id' => $category->id,
            'location_id' => $location->id,
            'quantity' => 4,
            'condition' => 'Baik',
            'description' => '4000 lumens XGA dengan HDMI.',
        ]);

        $response->assertRedirect(route('inventories.index'))
            ->assertSessionHas('success');

        $this->assertDatabaseHas('inventories', [
            'code' => 'PTIK-MM-050',
            'name' => 'Proyektor BenQ MX560',
            'category_id' => $category->id,
            'location_id' => $location->id,
            'quantity' => 4,
            'condition' => 'Baik',
        ]);
    }

    public function test_store_inventory_validates_fields_and_constraints(): void
    {
        $category = Category::create(['name' => 'Komputer']);
        $location = Location::create(['name' => 'Lab 1']);

        Inventory::create([
            'code' => 'PTIK-DUP-001',
            'name' => 'PC Existing',
            'category_id' => $category->id,
            'location_id' => $location->id,
            'quantity' => 5,
            'condition' => 'Baik',
        ]);

        $response = $this->post(route('inventories.store'), [
            'code' => 'PTIK-DUP-001',
            'name' => '',
            'category_id' => 9999,
            'location_id' => 9999,
            'quantity' => 0,
            'condition' => 'Hilang',
        ]);

        $response->assertSessionHasErrors([
            'code',
            'name',
            'category_id',
            'location_id',
            'quantity',
            'condition',
        ]);
    }

    public function test_can_show_and_update_inventory(): void
    {
        $category = Category::create(['name' => 'Perangkat Jaringan']);
        $location = Location::create(['name' => 'Lab Jaringan']);

        $inventory = Inventory::create([
            'code' => 'PTIK-NET-020',
            'name' => 'Switch TP-Link 16 Port',
            'category_id' => $category->id,
            'location_id' => $location->id,
            'quantity' => 8,
            'condition' => 'Baik',
        ]);

        $this->get(route('inventories.show', $inventory))
            ->assertOk()
            ->assertSee('PTIK-NET-020')
            ->assertSee('Switch TP-Link 16 Port')
            ->assertSee('Lab Jaringan');

        $response = $this->put(route('inventories.update', $inventory), [
            'code' => 'PTIK-NET-020',
            'name' => 'Switch TP-Link 16 Port Gigabit',
            'category_id' => $category->id,
            'location_id' => $location->id,
            'quantity' => 7,
            'condition' => 'Dalam Perbaikan',
            'description' => '1 port bermasalah, sedang diperiksa.',
        ]);

        $response->assertRedirect(route('inventories.index'))
            ->assertSessionHas('success');

        $this->assertDatabaseHas('inventories', [
            'id' => $inventory->id,
            'code' => 'PTIK-NET-020',
            'name' => 'Switch TP-Link 16 Port Gigabit',
            'quantity' => 7,
            'condition' => 'Dalam Perbaikan',
        ]);
    }

    public function test_can_delete_inventory(): void
    {
        $category = Category::create(['name' => 'Alat Ukur']);
        $location = Location::create(['name' => 'Lab Jaringan']);

        $inventory = Inventory::create([
            'code' => 'PTIK-TL-099',
            'name' => 'Multimeter Digital',
            'category_id' => $category->id,
            'location_id' => $location->id,
            'quantity' => 3,
            'condition' => 'Rusak Ringan',
        ]);

        $response = $this->delete(route('inventories.destroy', $inventory));

        $response->assertRedirect(route('inventories.index'))
            ->assertSessionHas('success');

        $this->assertDatabaseMissing('inventories', [
            'id' => $inventory->id,
        ]);
    }
}
