<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('lab_clearance_letters', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('student_id')->constrained('users')->restrictOnDelete();
            $table->foreignId('issued_by')->constrained('users')->restrictOnDelete();
            $table->string('student_name');
            $table->string('nim', 30);
            $table->text('address');
            $table->string('letter_number')->unique();
            $table->timestamp('issued_at');
            $table->timestamps();
            $table->index(['student_id', 'issued_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('lab_clearance_letters');
    }
};
