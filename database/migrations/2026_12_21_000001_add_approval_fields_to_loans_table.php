<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('loans', function (Blueprint $table): void {
            $table->foreignId('inventory_id')
                ->nullable()
                ->after('barang')
                ->constrained('inventories')
                ->nullOnDelete();
            $table->unsignedInteger('jumlah')
                ->default(1)
                ->after('inventory_id');
            $table->text('catatan_admin')
                ->nullable()
                ->after('status');
            $table->timestamp('approved_at')
                ->nullable()
                ->after('catatan_admin');
            $table->timestamp('rejected_at')
                ->nullable()
                ->after('approved_at');

            $table->index('status');
            $table->index('nim');
        });
    }

    public function down(): void
    {
        Schema::table('loans', function (Blueprint $table): void {
            $table->dropIndex(['status']);
            $table->dropIndex(['nim']);
            $table->dropConstrainedForeignId('inventory_id');
            $table->dropColumn([
                'jumlah',
                'catatan_admin',
                'approved_at',
                'rejected_at',
            ]);
        });
    }
};
