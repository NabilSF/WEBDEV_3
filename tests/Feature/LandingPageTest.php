<?php

namespace Tests\Feature;

use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LandingPageTest extends TestCase
{
    use RefreshDatabase;

    public function test_landing_page_renders_admin_and_mahasiswa_choices(): void
    {
        $response = $this->get('/');

        $response->assertOk()
            ->assertSee('Inventra')
            ->assertSee('Admin')
            ->assertSee('Mahasiswa')
            ->assertSee(route('dashboard'), false)
            ->assertSee(route('mahasiswa.login'), false);
    }

    public function test_admin_dashboard_is_accessible_at_admin_url(): void
    {
        $this->seed(DatabaseSeeder::class);

        $this->assertSame(url('/admin'), route('dashboard'));

        $this->get('/admin')
            ->assertOk()
            ->assertSee('Dashboard Inventaris')
            ->assertSee('PTIK-PC-001');
    }
}
