<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('accounts_receivable', function (Blueprint $table) { $table->id(); $table->foreignId('company_id')->constrained()->cascadeOnDelete(); $table->foreignId('customer_id')->nullable()->constrained()->nullOnDelete(); $table->foreignId('sale_id')->unique()->constrained()->cascadeOnDelete(); $table->decimal('amount',14,2); $table->decimal('paid_amount',14,2)->default(0); $table->date('due_date'); $table->string('status')->default('open'); $table->timestamps(); $table->index(['company_id','status']); });
        Schema::create('accounts_payable', function (Blueprint $table) { $table->id(); $table->foreignId('company_id')->constrained()->cascadeOnDelete(); $table->foreignId('supplier_id')->nullable()->constrained()->nullOnDelete(); $table->foreignId('purchase_order_id')->unique()->constrained()->cascadeOnDelete(); $table->decimal('amount',14,2); $table->decimal('paid_amount',14,2)->default(0); $table->date('due_date'); $table->string('status')->default('open'); $table->timestamps(); $table->index(['company_id','status']); });
        Schema::create('employee_schedules', function (Blueprint $table) { $table->id(); $table->foreignId('company_id')->constrained()->cascadeOnDelete(); $table->foreignId('employee_id')->constrained()->cascadeOnDelete(); $table->string('weekday'); $table->time('starts_at'); $table->time('ends_at'); $table->timestamps(); $table->unique(['employee_id','weekday']); });
        Schema::create('employee_documents', function (Blueprint $table) { $table->id(); $table->foreignId('company_id')->constrained()->cascadeOnDelete(); $table->foreignId('employee_id')->constrained()->cascadeOnDelete(); $table->string('type'); $table->string('name'); $table->string('path'); $table->date('expires_on')->nullable(); $table->timestamps(); });
    }
    public function down(): void { foreach(['employee_documents','employee_schedules','accounts_payable','accounts_receivable'] as $table) Schema::dropIfExists($table); }
};
