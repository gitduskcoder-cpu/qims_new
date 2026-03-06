<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('finance_categories', function (Blueprint $table) {
            $table->id();

            $table->foreignId('finance_group_id')
                  ->constrained('finance_groups')
                  ->onDelete('cascade');

            $table->string('name');

            $table->enum('type', ['Fixed', 'Variable'])
                  ->default('Variable');

            $table->boolean('status')->default(1);

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('finance_categories');
    }
};