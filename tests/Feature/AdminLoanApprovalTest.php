<?php

namespace Tests\Feature;

use App\Models\Inventory;
use App\Models\Loan;
use App\Support\MahasiswaLoanStatus;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminLoanApprovalTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(DatabaseSeeder::class);
    }

    private function borrowableInventory(): Inventory
    {
        return Inventory::where('condition', 'Baik')
            ->where('quantity', '>=', 3)
            ->firstOrFail();
    }

    public function test_student_submission_appears_in_admin_index_and_detail(): void
    {
        $inventory = $this->borrowableInventory();

        $this->withSession(['student' => ['nama' => 'Siti Aminah', 'nim' => 'K3522010']])
            ->post(route('mahasiswa.loans.store'), [
                'inventory_id' => $inventory->id,
                'jumlah' => 2,
                'tanggal_peminjaman' => now()->addDay()->toDateString(),
                'jam_mulai' => '08:00',
                'jam_selesai' => '10:00',
            ])->assertRedirect(route('mahasiswa.history'));

        $loan = Loan::firstOrFail();

        $this->get(route('admin.loans.index'))
            ->assertOk()
            ->assertSee('Siti Aminah')
            ->assertSee('K3522010')
            ->assertSee($inventory->name);

        $this->get(route('admin.loans.show', $loan))
            ->assertOk()
            ->assertSee('Setujui Pengajuan')
            ->assertSee('Tolak Pengajuan');
    }

    public function test_admin_can_approve_loan_and_available_stock_updates_without_mutating_physical_quantity(): void
    {
        $inventory = $this->borrowableInventory();
        $initialQty = $inventory->quantity;

        $loan = Loan::create([
            'nama' => 'Budi Santoso',
            'nim' => 'K3522001',
            'inventory_id' => $inventory->id,
            'barang' => $inventory->name,
            'jumlah' => 2,
            'tanggal_peminjaman' => now()->addDay()->toDateString(),
            'jam_mulai' => '09:00',
            'jam_selesai' => '11:00',
            'status' => MahasiswaLoanStatus::MENUNGGU,
        ]);

        $this->patch(route('admin.loans.approve', $loan), [
            'catatan_admin' => 'Ambil di ruang aslab.',
        ])->assertRedirect(route('admin.loans.show', $loan));

        $loan->refresh();
        $inventory->refresh();

        $this->assertSame(MahasiswaLoanStatus::DISETUJUI, $loan->status);
        $this->assertNotNull($loan->approved_at);
        $this->assertSame('Ambil di ruang aslab.', $loan->catatan_admin);

        // Opsi 2: aset fisik tetap, stok tersedia berkurang.
        $this->assertSame($initialQty, $inventory->quantity);
        $this->assertSame(2, $inventory->reservedQuantity());
        $this->assertSame($initialQty - 2, $inventory->availableQuantity());

        // Perubahan status & catatan tampil di riwayat mahasiswa.
        $this->withSession(['student' => ['nama' => 'Budi Santoso', 'nim' => 'K3522001']])
            ->get(route('mahasiswa.history'))
            ->assertOk()
            ->assertSee('Disetujui')
            ->assertSee('Ambil di ruang aslab.');
    }

    public function test_admin_cannot_approve_when_available_stock_is_insufficient(): void
    {
        $inventory = Inventory::where('condition', 'Baik')->orderBy('quantity')->firstOrFail();

        $loan = Loan::create([
            'nama' => 'Andi',
            'nim' => 'K3522002',
            'inventory_id' => $inventory->id,
            'barang' => $inventory->name,
            'jumlah' => $inventory->quantity + 5,
            'tanggal_peminjaman' => now()->addDay()->toDateString(),
            'jam_mulai' => '09:00',
            'jam_selesai' => '11:00',
            'status' => MahasiswaLoanStatus::MENUNGGU,
        ]);

        $this->from(route('admin.loans.show', $loan))
            ->patch(route('admin.loans.approve', $loan))
            ->assertSessionHasErrors(['jumlah']);

        $this->assertSame(MahasiswaLoanStatus::MENUNGGU, $loan->refresh()->status);
    }

    public function test_admin_cannot_approve_non_baik_inventory(): void
    {
        $inventory = Inventory::where('condition', '!=', 'Baik')->firstOrFail();

        $loan = Loan::create([
            'nama' => 'Citra',
            'nim' => 'K3522003',
            'inventory_id' => $inventory->id,
            'barang' => $inventory->name,
            'jumlah' => 1,
            'tanggal_peminjaman' => now()->addDay()->toDateString(),
            'jam_mulai' => '09:00',
            'jam_selesai' => '11:00',
            'status' => MahasiswaLoanStatus::MENUNGGU,
        ]);

        $this->from(route('admin.loans.show', $loan))
            ->patch(route('admin.loans.approve', $loan))
            ->assertSessionHasErrors(['inventory_id']);

        $this->assertSame(MahasiswaLoanStatus::MENUNGGU, $loan->refresh()->status);
    }

    public function test_admin_rejection_requires_reason_and_preserves_stock(): void
    {
        $inventory = $this->borrowableInventory();
        $initialQty = $inventory->quantity;

        $loan = Loan::create([
            'nama' => 'Dina',
            'nim' => 'K3522004',
            'inventory_id' => $inventory->id,
            'barang' => $inventory->name,
            'jumlah' => 2,
            'tanggal_peminjaman' => now()->addDay()->toDateString(),
            'jam_mulai' => '09:00',
            'jam_selesai' => '11:00',
            'status' => MahasiswaLoanStatus::MENUNGGU,
        ]);

        // Wajib isi alasan.
        $this->from(route('admin.loans.show', $loan))
            ->patch(route('admin.loans.reject', $loan), ['catatan_admin' => ''])
            ->assertSessionHasErrors(['catatan_admin']);

        $this->assertSame(MahasiswaLoanStatus::MENUNGGU, $loan->refresh()->status);

        // Tolak dengan alasan.
        $this->patch(route('admin.loans.reject', $loan), [
            'catatan_admin' => 'Bentrok dengan jadwal praktikum.',
        ])->assertRedirect(route('admin.loans.show', $loan));

        $loan->refresh();
        $this->assertSame(MahasiswaLoanStatus::DITOLAK, $loan->status);
        $this->assertNotNull($loan->rejected_at);
        $this->assertSame('Bentrok dengan jadwal praktikum.', $loan->catatan_admin);
        $this->assertSame($initialQty, $inventory->refresh()->availableQuantity());

        // Tampil di riwayat mahasiswa.
        $this->withSession(['student' => ['nama' => 'Dina', 'nim' => 'K3522004']])
            ->get(route('mahasiswa.history'))
            ->assertOk()
            ->assertSee('Ditolak')
            ->assertSee('Bentrok dengan jadwal praktikum.');
    }

    public function test_processed_loan_cannot_be_approved_or_rejected_again(): void
    {
        $inventory = $this->borrowableInventory();

        $loan = Loan::create([
            'nama' => 'Eko',
            'nim' => 'K3522005',
            'inventory_id' => $inventory->id,
            'barang' => $inventory->name,
            'jumlah' => 1,
            'tanggal_peminjaman' => now()->addDay()->toDateString(),
            'jam_mulai' => '09:00',
            'jam_selesai' => '11:00',
            'status' => MahasiswaLoanStatus::MENUNGGU,
        ]);

        $this->patch(route('admin.loans.approve', $loan))->assertRedirect();

        $this->from(route('admin.loans.show', $loan))
            ->patch(route('admin.loans.approve', $loan))
            ->assertSessionHasErrors(['status']);

        $this->from(route('admin.loans.show', $loan))
            ->patch(route('admin.loans.reject', $loan), ['catatan_admin' => 'Ubah keputusan'])
            ->assertSessionHasErrors(['status']);
    }

    public function test_public_loan_form_has_csrf_token_inside_form(): void
    {
        $response = $this->get(route('loans.create'))->assertOk();
        $content = $response->getContent();

        $this->assertMatchesRegularExpression('/<form[^>]*action="[^"]*\/peminjaman"[^>]*>.*name="_token".*<\/form>/s', $content);
    }
}
