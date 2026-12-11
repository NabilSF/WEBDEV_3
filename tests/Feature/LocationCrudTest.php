<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Inventory;
use App\Models\Location;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LocationCrudTest extends TestCase
{
    use RefreshDatabase;

    public function test_can_list_and_search_locations(): void
    {
        Location::create([
            'name' => 'Lab Jaringan Komputer',
            'room' => 'Gedung A R.203',
            'description' => 'Ruang praktikum jaringan',
        ]);

        Location::create([
            'name' => 'Lab Multimedia',
            'room' => 'Gedung B R.104',
            'description' => 'Ruang praktikum desain',
        ]);

        $this->get(route('locations.index'))
            ->assertOk()
            ->assertSee('Lab Jaringan Komputer')
            ->assertSee('Lab Multimedia');

        $this->get(route('locations.index', ['q' => 'R.203']))
            ->assertOk()
            ->assertSee('Lab Jaringan Komputer')
            ->assertDontSee('Lab Multimedia');
    }

    public function test_can_create_location(): void
    {
        $response = $this->post(route('locations.store'), [
            'name' => 'Lab Basis Data',
            'room' => 'Gedung A Lt. 3 — R.301',
            'description' => 'Ruang praktikum basis data dan sistem informasi.',
        ]);

        $response->assertRedirect(route('locations.index'))
            ->assertSessionHas('success');

        $this->assertDatabaseHas('locations', [
            'name' => 'Lab Basis Data',
            'room' => 'Gedung A Lt. 3 — R.301',
        ]);
    }

    public function test_store_location_validates_required_and_unique_name(): void
    {
        Location::create([
            'name' => 'Lab Pemrograman',
            'room' => 'R.201',
        ]);

        $this->post(route('locations.store'), [
            'name' => '',
        ])->assertSessionHasErrors(['name']);

        $this->post(route('locations.store'), [
            'name' => 'Lab Pemrograman',
        ])->assertSessionHasErrors(['name']);
    }

    public function test_can_update_location_and_keep_same_name(): void
    {
        $location = Location::create([
            'name' => 'Lab Lama',
            'room' => 'R.101',
            'description' => 'Deskripsi lama',
        ]);

        $response = $this->put(route('locations.update', $location), [
            'name' => 'Lab Lama',
            'room' => 'R.102',
            'description' => 'Deskripsi diperbarui',
        ]);

        $response->assertRedirect(route('locations.index'))
            ->assertSessionHas('success');

        $this->assertDatabaseHas('locations', [
            'id' => $location->id,
            'name' => 'Lab Lama',
            'room' => 'R.102',
            'description' => 'Deskripsi diperbarui',
        ]);
    }

    public function test_can_delete_unused_location(): void
    {
        $location = Location::create([
            'name' => 'Lemari Cadangan',
            'room' => 'R.205',
        ]);

        $response = $this->delete(route('locations.destroy', $location));

        $response->assertRedirect(route('locations.index'))
            ->assertSessionHas('success');

        $this->assertDatabaseMissing('locations', [
            'id' => $location->id,
        ]);
    }

    public function test_cannot_delete_location_still_used_by_inventory(): void
    {
        $category = Category::create(['name' => 'Perangkat Jaringan']);
        $location = Location::create(['name' => 'Lab Jaringan']);

        Inventory::create([
            'code' => 'PTIK-NET-100',
            'name' => 'Router MikroTik',
            'category_id' => $category->id,
            'location_id' => $location->id,
            'quantity' => 5,
            'condition' => 'Baik',
        ]);

        $response = $this->delete(route('locations.destroy', $location));

        $response->assertRedirect(route('locations.index'))
            ->assertSessionHas('error');

        $this->assertDatabaseHas('locations', [
            'id' => $location->id,
        ]);
    }
}
