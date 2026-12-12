<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('budgets', function (Blueprint $table) {
            $table->id(); $table->foreignId('company_id')->constrained()->cascadeOnDelete();
            $table->string('name'); $table->string('category'); $table->decimal('amount', 14, 2);
            $table->date('period_start'); $table->date('period_end'); $table->string('status')->default('active');
            $table->timestamps(); $table->index(['company_id', 'period_start', 'period_end']);
        });
        Schema::create('bank_transactions', function (Blueprint $table) {
            $table->id(); $table->foreignId('company_id')->constrained()->cascadeOnDelete();
            $table->foreignId('bank_account_id')->constrained()->cascadeOnDelete(); $table->date('transaction_date');
            $table->string('description'); $table->decimal('amount', 14, 2); $table->string('external_reference')->nullable();
            $table->boolean('reconciled')->default(false); $table->timestamps();
            $table->index(['company_id', 'reconciled', 'transaction_date']);
        });
        Schema::create('inventory_transfers', function (Blueprint $table) {
            $table->id(); $table->foreignId('company_id')->constrained()->cascadeOnDelete();
            $table->foreignId('from_branch_id')->constrained('branches')->restrictOnDelete(); $table->foreignId('to_branch_id')->constrained('branches')->restrictOnDelete();
            $table->foreignId('user_id')->constrained()->restrictOnDelete(); $table->string('status')->default('completed'); $table->text('notes')->nullable(); $table->timestamps();
        });
        Schema::create('inventory_transfer_items', function (Blueprint $table) {
            $table->id(); $table->foreignId('inventory_transfer_id')->constrained()->cascadeOnDelete();
            $table->foreignId('product_id')->constrained()->restrictOnDelete(); $table->unsignedInteger('quantity'); $table->timestamps();
        });
        Schema::create('employee_payments', function (Blueprint $table) {
            $table->id(); $table->foreignId('company_id')->constrained()->cascadeOnDelete(); $table->foreignId('employee_id')->constrained()->cascadeOnDelete();
            $table->decimal('amount', 14, 2); $table->date('payment_date'); $table->string('concept'); $table->string('status')->default('paid'); $table->timestamps();
            $table->index(['company_id', 'payment_date']);
        });
    }

    public function down(): void
    {
        foreach (['employee_payments','inventory_transfer_items','inventory_transfers','bank_transactions','budgets'] as $table) Schema::dropIfExists($table);
    }
};
