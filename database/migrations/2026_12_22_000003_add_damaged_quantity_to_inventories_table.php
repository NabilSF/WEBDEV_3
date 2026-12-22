<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * BL-09 Pengembalian.
 * Menambah jumlah unit rusak/dalam perbaikan pada inventaris.
 * Unit ini tetap tercatat sebagai aset fisik (quantity), tetapi
 * TIDAK dihitung sebagai stok siap dipinjam (BR-06).
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('inventories', function (Blueprint $table): void {
            $table->unsignedInteger('damaged_quantity')
                ->default(0)
                ->after('quantity');
        });
    }

    public function down(): void
    {
        Schema::table('inventories', function (Blueprint $table): void {
            $table->dropColumn('damaged_quantity');
        });
    }
};
