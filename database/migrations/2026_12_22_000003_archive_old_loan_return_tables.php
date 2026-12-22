<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Menyelaraskan database lama. Tidak menghapus data.
 * Pada database baru, migration ini tidak melakukan apa pun.
 */
return new class extends Migration
{
    public function up(): void
    {
        // Salin jumlah rusak dari kolom lama ke kolom baru.
        if (Schema::hasColumns('inventories', ['quantity_damaged', 'damaged_quantity'])) {
            DB::table('inventories')
                ->where('damaged_quantity', 0)
                ->where('quantity_damaged', '>', 0)
                ->update(['damaged_quantity' => DB::raw('quantity_damaged')]);
        }

        // Hanya arsipkan loan_returns jika strukturnya versi lama.
        if (! Schema::hasTable('loan_returns') || Schema::hasColumn('loan_returns', 'quantity')) {
            return;
        }

        // Nama foreign key lama harus dilepas agar tidak bentrok dengan tabel baru.
        foreach (Schema::getForeignKeys('loan_returns') as $foreignKey) {
            Schema::table('loan_returns', function (Blueprint $table) use ($foreignKey): void {
                $table->dropForeign($foreignKey['name']);
            });
        }

        Schema::rename('loan_returns', 'loan_returns_lama');

        if (Schema::hasTable('loan_return_details')) {
            Schema::rename('loan_return_details', 'loan_return_details_lama');
        }
    }

    public function down(): void
    {
        // Sengaja kosong: arsip dipulihkan dari backup bila perlu.
    }
};
