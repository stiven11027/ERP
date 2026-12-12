<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('cash_sessions', function (Blueprint $table) { $table->id(); $table->foreignId('company_id')->constrained()->cascadeOnDelete(); $table->foreignId('user_id')->constrained()->restrictOnDelete(); $table->decimal('opening_amount',14,2); $table->decimal('closing_amount',14,2)->nullable(); $table->string('status')->default('open'); $table->timestamp('opened_at'); $table->timestamp('closed_at')->nullable(); $table->timestamps(); $table->index(['company_id','status']); });
        Schema::create('quotes', function (Blueprint $table) { $table->id(); $table->foreignId('company_id')->constrained()->cascadeOnDelete(); $table->foreignId('customer_id')->nullable()->constrained()->nullOnDelete(); $table->foreignId('user_id')->constrained()->restrictOnDelete(); $table->string('number'); $table->string('status')->default('draft'); $table->decimal('subtotal',14,2)->default(0); $table->decimal('tax',14,2)->default(0); $table->decimal('total',14,2)->default(0); $table->date('valid_until')->nullable(); $table->timestamps(); $table->unique(['company_id','number']); });
        Schema::create('quote_items', function (Blueprint $table) { $table->id(); $table->foreignId('quote_id')->constrained()->cascadeOnDelete(); $table->foreignId('product_id')->constrained()->restrictOnDelete(); $table->integer('quantity'); $table->decimal('unit_price',14,2); $table->decimal('line_total',14,2); $table->timestamps(); });
        Schema::create('sale_returns', function (Blueprint $table) { $table->id(); $table->foreignId('company_id')->constrained()->cascadeOnDelete(); $table->foreignId('sale_id')->constrained()->restrictOnDelete(); $table->foreignId('user_id')->constrained()->restrictOnDelete(); $table->decimal('total',14,2); $table->text('reason')->nullable(); $table->timestamps(); $table->unique('sale_id'); });
        Schema::create('sale_return_items', function (Blueprint $table) { $table->id(); $table->foreignId('sale_return_id')->constrained()->cascadeOnDelete(); $table->foreignId('product_id')->constrained()->restrictOnDelete(); $table->integer('quantity'); $table->decimal('unit_price',14,2); $table->decimal('line_total',14,2); $table->timestamps(); });
        Schema::create('attendance_records', function (Blueprint $table) { $table->id(); $table->foreignId('company_id')->constrained()->cascadeOnDelete(); $table->foreignId('employee_id')->constrained()->cascadeOnDelete(); $table->date('attendance_date'); $table->timestamp('check_in')->nullable(); $table->timestamp('check_out')->nullable(); $table->string('status')->default('present'); $table->timestamps(); $table->unique(['employee_id','attendance_date']); });
        Schema::create('leave_requests', function (Blueprint $table) { $table->id(); $table->foreignId('company_id')->constrained()->cascadeOnDelete(); $table->foreignId('employee_id')->constrained()->cascadeOnDelete(); $table->date('starts_on'); $table->date('ends_on'); $table->string('type'); $table->string('status')->default('pending'); $table->text('reason')->nullable(); $table->timestamps(); });
        Schema::table('customers', function (Blueprint $table) { $table->string('segment')->nullable()->after('address'); $table->unsignedInteger('loyalty_points')->default(0)->after('segment'); });
    }
    public function down(): void { Schema::table('customers', fn(Blueprint $table)=>$table->dropColumn(['segment','loyalty_points'])); foreach(['leave_requests','attendance_records','sale_return_items','sale_returns','quote_items','quotes','cash_sessions'] as $table) Schema::dropIfExists($table); }
};
