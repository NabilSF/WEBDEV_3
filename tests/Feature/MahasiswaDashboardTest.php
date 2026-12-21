<?php

namespace Tests\Feature;

use App\Models\Inventory;
use App\Models\Loan;
use App\Support\MahasiswaLoanStatus;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class MahasiswaDashboardTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(DatabaseSeeder::class);
    }

    private function asStudent(string $nim = 'K3522001', string $nama = 'Budi Santoso'): static
    {
        return $this->withSession(['student' => ['nama' => $nama, 'nim' => $nim]]);
    }

    private function makeLoan(string $nim, string $barang, string $status = MahasiswaLoanStatus::MENUNGGU): Loan
    {
        return Loan::create([
            'nama' => 'Siapa Saja',
            'nim' => $nim,
            'tanggal_peminjaman' => now()->addDay()->toDateString(),
            'jam_mulai' => '09:00',
            'jam_selesai' => '11:00',
            'barang' => $barang,
            'status' => $status,
        ]);
    }

    public function test_guest_is_redirected_to_mahasiswa_login(): void
    {
        foreach ([
            'mahasiswa.dashboard',
            'mahasiswa.catalog',
            'mahasiswa.history',
            'mahasiswa.loans.create',
        ] as $route) {
            $this->get(route($route))->assertRedirect(route('mahasiswa.login'));
        }
    }

    public function test_login_page_renders_with_student_css(): void
    {
        $this->get(route('mahasiswa.login'))
            ->assertOk()
            ->assertSee('Portal Mahasiswa')
            ->assertSee('css/mahasiswa.css', false);
    }

    public function test_login_requires_name_and_valid_nim(): void
    {
        $this->post(route('mahasiswa.authenticate'), [])
            ->assertSessionHasErrors(['nama', 'nim']);

        $this->post(route('mahasiswa.authenticate'), ['nama' => 'Budi', 'nim' => 'K35 22!'])
            ->assertSessionHasErrors(['nim']);
    }

    public function test_student_can_login_and_logout(): void
    {
        $this->post(route('mahasiswa.authenticate'), ['nama' => 'Budi Santoso', 'nim' => 'k3522001'])
            ->assertRedirect(route('mahasiswa.dashboard'));

        $this->assertSame('K3522001', session('student.nim'));

        $this->post(route('mahasiswa.logout'))->assertRedirect(route('mahasiswa.login'));
        $this->assertNull(session('student.nim'));
    }

    public function test_dashboard_shows_only_own_loans_and_stats(): void
    {
        $this->makeLoan('K3522001', 'Router Milik Budi');
        $this->makeLoan('K3522001', 'Switch Milik Budi', MahasiswaLoanStatus::DISETUJUI);
        $this->makeLoan('K3522001', 'Kabel Milik Budi', MahasiswaLoanStatus::DITOLAK);
        $this->makeLoan('K9999999', 'Barang Milik Orang Lain');

        $response = $this->asStudent()->get(route('mahasiswa.dashboard'));

        $response->assertOk()
            ->assertSee('Halo, Budi Santoso!')
            ->assertSee('Router Milik Budi')
            ->assertSee('Switch Milik Budi')
            ->assertSee('css/mahasiswa.css', false)
            ->assertDontSee('Barang Milik Orang Lain');

        $this->assertSame(3, $response->viewData('stats')['total']);
        $this->assertSame(1, $response->viewData('stats')['menunggu']);
        $this->assertSame(1, $response->viewData('stats')['aktif']);
        $this->assertSame(1, $response->viewData('stats')['ditolak']);
    }

    public function test_dashboard_shows_empty_state_without_loans(): void
    {
        $this->asStudent('K0000001')->get(route('mahasiswa.dashboard'))
            ->assertOk()
            ->assertSee('Belum ada pengajuan');
    }

    public function test_catalog_lists_and_searches_inventory(): void
    {
        $this->asStudent()->get(route('mahasiswa.catalog'))
            ->assertOk()
            ->assertSee('PTIK-PC-001');

        $this->asStudent()->get(route('mahasiswa.catalog', ['q' => 'MikroTik']))
            ->assertOk()
            ->assertSee('Router MikroTik')
            ->assertDontSee('PTIK-PC-001');
    }

    public function test_history_filters_by_status_and_hides_other_students(): void
    {
        $this->makeLoan('K3522001', 'Barang Menunggu');
        $this->makeLoan('K3522001', 'Barang Ditolak', MahasiswaLoanStatus::DITOLAK);
        $this->makeLoan('K9999999', 'Barang Orang Lain');

        $this->asStudent()->get(route('mahasiswa.history'))
            ->assertOk()
            ->assertSee('Barang Menunggu')
            ->assertSee('Barang Ditolak')
            ->assertDontSee('Barang Orang Lain');

        $this->asStudent()->get(route('mahasiswa.history', ['status' => 'ditolak']))
            ->assertOk()
            ->assertSee('Barang Ditolak')
            ->assertDontSee('Barang Menunggu');
    }

    public function test_mahasiswa_loan_form_prefills_and_submits_using_session_identity(): void
    {
        $inventory = Inventory::where('condition', 'Baik')->where('quantity', '>', 0)->firstOrFail();

        $this->asStudent()->get(route('mahasiswa.loans.create', ['inventory_id' => $inventory->id]))
            ->assertOk()
            ->assertSee($inventory->name)
            ->assertSee('value="K3522001"', false)
            ->assertSee('css/mahasiswa.css', false);

        $this->asStudent()->post(route('mahasiswa.loans.store'), [
            'nama' => 'Nama Palsu',
            'nim' => 'K9999999',
            'inventory_id' => $inventory->id,
            'jumlah' => 2,
            'tanggal_peminjaman' => now()->addDay()->toDateString(),
            'jam_mulai' => '09:00',
            'jam_selesai' => '11:00',
        ])->assertRedirect(route('mahasiswa.history'));

        $this->assertDatabaseHas('loans', [
            'nama' => 'Budi Santoso',
            'nim' => 'K3522001',
            'inventory_id' => $inventory->id,
            'barang' => $inventory->name,
            'jumlah' => 2,
            'status' => 'menunggu',
        ]);
    }

    public function test_mahasiswa_loan_form_validates_time_range(): void
    {
        $inventory = Inventory::where('condition', 'Baik')->where('quantity', '>', 0)->firstOrFail();

        $this->asStudent()->post(route('mahasiswa.loans.store'), [
            'inventory_id' => $inventory->id,
            'jumlah' => 1,
            'tanggal_peminjaman' => now()->addDay()->toDateString(),
            'jam_mulai' => '11:00',
            'jam_selesai' => '09:00',
        ])->assertSessionHasErrors(['jam_selesai']);
    }
}
