<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('attendance', function (Blueprint $table) {
            $table->id();
            
            // Employee and shift reference
            $table->foreignId('employee_id')->constrained()->onDelete('cascade');
            $table->foreignId('shift_allocation_id')->constrained()->onDelete('cascade');
            
            // Attendance info
            $table->date('date'); // Date of attendance
            $table->enum('status', ['present', 'absent'])->default('present'); // default is present
            
            // Audit fields
            $table->foreignId('created_by')->nullable()->constrained('users')->onDelete('set null');
            $table->foreignId('updated_by')->nullable()->constrained('users')->onDelete('set null');

            $table->timestamps(); // created_at & updated_at
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('attendance');
    }
};
