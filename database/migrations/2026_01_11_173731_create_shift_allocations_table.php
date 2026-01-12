<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('shift_allocations', function (Blueprint $table) {
            $table->id();

            $table->foreignId('employee_id')
                  ->constrained()
                  ->cascadeOnDelete();

            $table->foreignId('shift_id')
                  ->constrained()
                  ->cascadeOnDelete();

            // Status-based history
            $table->enum('status', ['active', 'inactive'])->default('active');

            // When this shift became effective
            $table->date('effective_date');

            $table->timestamps();

            // Prevent multiple active shifts per employee
            $table->index(['employee_id', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('shift_allocations');
    }
};
