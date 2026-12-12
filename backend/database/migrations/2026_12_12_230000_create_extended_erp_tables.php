<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('bank_accounts', function (Blueprint $table) { $table->id(); $table->foreignId('company_id')->constrained()->cascadeOnDelete(); $table->string('name'); $table->string('bank')->nullable(); $table->string('account_number')->nullable(); $table->decimal('opening_balance', 14, 2)->default(0); $table->boolean('active')->default(true); $table->timestamps(); });
        Schema::create('cash_transactions', function (Blueprint $table) { $table->id(); $table->foreignId('company_id')->constrained()->cascadeOnDelete(); $table->foreignId('bank_account_id')->nullable()->constrained()->nullOnDelete(); $table->foreignId('user_id')->constrained()->restrictOnDelete(); $table->string('type'); $table->string('category'); $table->string('description'); $table->decimal('amount', 14, 2); $table->date('transaction_date'); $table->timestamps(); $table->index(['company_id', 'transaction_date']); });
        Schema::create('employees', function (Blueprint $table) { $table->id(); $table->foreignId('company_id')->constrained()->cascadeOnDelete(); $table->string('identification'); $table->string('name'); $table->string('email')->nullable(); $table->string('department')->nullable(); $table->string('position')->nullable(); $table->date('hired_at')->nullable(); $table->string('status')->default('active'); $table->timestamps(); $table->softDeletes(); $table->unique(['company_id', 'identification']); });
        Schema::create('opportunities', function (Blueprint $table) { $table->id(); $table->foreignId('company_id')->constrained()->cascadeOnDelete(); $table->foreignId('customer_id')->nullable()->constrained()->nullOnDelete(); $table->string('title'); $table->string('stage')->default('lead'); $table->decimal('value', 14, 2)->default(0); $table->unsignedTinyInteger('probability')->default(10); $table->date('expected_close_at')->nullable(); $table->text('notes')->nullable(); $table->timestamps(); $table->index(['company_id', 'stage']); });
        Schema::create('purchase_orders', function (Blueprint $table) { $table->id(); $table->foreignId('company_id')->constrained()->cascadeOnDelete(); $table->foreignId('supplier_id')->constrained()->restrictOnDelete(); $table->foreignId('user_id')->constrained()->restrictOnDelete(); $table->string('number'); $table->string('status')->default('draft'); $table->decimal('subtotal', 14, 2)->default(0); $table->decimal('tax', 14, 2)->default(0); $table->decimal('total', 14, 2)->default(0); $table->date('ordered_at')->nullable(); $table->date('received_at')->nullable(); $table->timestamps(); $table->unique(['company_id', 'number']); });
        Schema::create('purchase_order_items', function (Blueprint $table) { $table->id(); $table->foreignId('purchase_order_id')->constrained()->cascadeOnDelete(); $table->foreignId('product_id')->constrained()->restrictOnDelete(); $table->integer('quantity'); $table->decimal('unit_cost', 14, 2); $table->decimal('line_total', 14, 2); $table->timestamps(); });
    }
    public function down(): void { foreach (['purchase_order_items','purchase_orders','opportunities','employees','cash_transactions','bank_accounts'] as $table) Schema::dropIfExists($table); }
};
