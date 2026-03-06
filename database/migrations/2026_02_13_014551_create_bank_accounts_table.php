<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
       Schema::create('bank_accounts', function (Blueprint $table) {
    $table->id();

    $table->string('bank_name');
    $table->string('account_name');
    $table->string('account_number');

    $table->enum('account_type', [
        'Saving',
        'Current',
        'Loan',
        'Overdraft'
    ])->default('Saving');

    $table->string('branch')->nullable();
    $table->string('ifsc_code')->nullable();

    $table->decimal('opening_balance', 15, 2)->default(0);

    $table->boolean('status')->default(1);

    $table->timestamps();
});
    }

    public function down(): void
    {
        Schema::dropIfExists('bank_accounts');
    }
};