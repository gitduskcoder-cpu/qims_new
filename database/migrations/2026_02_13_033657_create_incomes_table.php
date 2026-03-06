<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateIncomesTable extends Migration
{
    public function up()
    {
        Schema::create('incomes', function (Blueprint $table) {
            $table->id();

            // Relations
            $table->unsignedBigInteger('finance_group_id');
            $table->unsignedBigInteger('finance_category_id');
            $table->unsignedBigInteger('mcompany_id');
            $table->unsignedBigInteger('bank_account_id')->nullable();

            // Main fields
            $table->string('income_name');
            $table->date('income_date');
            $table->date('for_month'); // Income is for which month
            $table->decimal('qty', 15, 2)->nullable(); // optional
            $table->decimal('price', 15, 2)->nullable(); // optional
            $table->decimal('amount', 15, 2)->nullable(); // user can give direct amount
            $table->decimal('discount', 15, 2)->nullable(); // optional discount

            // GST fields
            $table->enum('gst_type', ['GST', 'NGST'])->default('NGST');
            $table->decimal('gst_amount', 15, 2)->default(0);
            $table->decimal('total_amount', 15, 2)->default(0);

            // Bank info
            $table->date('bankin_date')->nullable();
            $table->date('bankin_month')->nullable();
            $table->integer('ageing_days')->default(0);

            $table->text('remarks')->nullable();
            $table->timestamps();

            // Foreign keys
            $table->foreign('finance_group_id')->references('id')->on('finance_groups')->onDelete('cascade');
            $table->foreign('finance_category_id')->references('id')->on('finance_categories')->onDelete('cascade');
            $table->foreign('mcompany_id')->references('id')->on('mcompanies')->onDelete('cascade');
            $table->foreign('bank_account_id')->references('id')->on('bank_accounts')->onDelete('set null');
        });
    }

    public function down()
    {
        Schema::dropIfExists('incomes');
    }
}