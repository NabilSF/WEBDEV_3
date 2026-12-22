<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * BL-09 Pengembalian.
 * Satu baris = satu kali proses pengembalian (boleh sebagian).
 * Satu peminjaman bisa punya beberapa baris pengembalian (BR-05, BR-08).
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('loan_returns', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('loan_id')
                ->constrained('loans')
                ->restrictOnDelete(); // riwayat tidak ikut terhapus (BR-10)
            $table->unsignedInteger('quantity');
            $table->string('condition', 30)->index(); // Baik / Rusak Ringan / Rusak Berat
            $table->text('notes')->nullable();        // catatan kerusakan
            $table->dateTime('returned_at');          // tanggal & waktu kembali aktual
            $table->foreignId('recorded_by')          // admin yang mencatat
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('loan_returns');
    }
};
