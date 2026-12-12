<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('companies', function (Blueprint $table) {
            $table->id(); $table->string('name'); $table->string('legal_name')->nullable(); $table->string('tax_id')->nullable();
            $table->string('currency', 3)->default('COP'); $table->string('timezone')->default('America/Bogota'); $table->json('settings')->nullable(); $table->timestamps();
            $table->index('tax_id');
        });
        Schema::create('company_user', function (Blueprint $table) {
            $table->foreignId('company_id')->constrained()->cascadeOnDelete(); $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->boolean('is_owner')->default(false); $table->timestamps(); $table->primary(['company_id', 'user_id']);
        });
        Schema::create('roles', function (Blueprint $table) { $table->id(); $table->foreignId('company_id')->nullable()->constrained()->cascadeOnDelete(); $table->string('name'); $table->string('slug'); $table->timestamps(); $table->unique(['company_id', 'slug']); });
        Schema::create('permissions', function (Blueprint $table) { $table->id(); $table->string('name'); $table->string('slug')->unique(); $table->timestamps(); });
        Schema::create('permission_role', function (Blueprint $table) { $table->foreignId('permission_id')->constrained()->cascadeOnDelete(); $table->foreignId('role_id')->constrained()->cascadeOnDelete(); $table->primary(['permission_id', 'role_id']); });
        Schema::create('role_user', function (Blueprint $table) { $table->foreignId('role_id')->constrained()->cascadeOnDelete(); $table->foreignId('user_id')->constrained()->cascadeOnDelete(); $table->foreignId('company_id')->constrained()->cascadeOnDelete(); $table->primary(['role_id', 'user_id', 'company_id']); });
        Schema::create('branches', function (Blueprint $table) { $table->id(); $table->foreignId('company_id')->constrained()->cascadeOnDelete(); $table->string('name'); $table->string('address')->nullable(); $table->boolean('active')->default(true); $table->timestamps(); $table->index(['company_id', 'active']); });
        Schema::create('categories', function (Blueprint $table) { $table->id(); $table->foreignId('company_id')->constrained()->cascadeOnDelete(); $table->string('name'); $table->boolean('active')->default(true); $table->timestamps(); $table->unique(['company_id', 'name']); });
        Schema::create('products', function (Blueprint $table) {
            $table->id(); $table->foreignId('company_id')->constrained()->cascadeOnDelete(); $table->foreignId('category_id')->nullable()->constrained()->nullOnDelete();
            $table->string('name'); $table->string('sku'); $table->string('barcode')->nullable(); $table->text('description')->nullable();
            $table->decimal('unit_price', 14, 2)->default(0); $table->decimal('cost_price', 14, 2)->default(0); $table->integer('stock')->default(0); $table->integer('min_stock')->default(0); $table->boolean('active')->default(true); $table->timestamps(); $table->softDeletes();
            $table->unique(['company_id', 'sku']); $table->index(['company_id', 'active', 'stock']);
        });
        Schema::create('customers', function (Blueprint $table) { $table->id(); $table->foreignId('company_id')->constrained()->cascadeOnDelete(); $table->string('type')->default('CC'); $table->string('identification'); $table->string('name'); $table->string('email')->nullable(); $table->string('phone')->nullable(); $table->string('address')->nullable(); $table->boolean('active')->default(true); $table->timestamps(); $table->softDeletes(); $table->unique(['company_id', 'identification']); });
        Schema::create('suppliers', function (Blueprint $table) { $table->id(); $table->foreignId('company_id')->constrained()->cascadeOnDelete(); $table->string('tax_id'); $table->string('name'); $table->string('email')->nullable(); $table->string('phone')->nullable(); $table->string('address')->nullable(); $table->boolean('active')->default(true); $table->timestamps(); $table->softDeletes(); $table->unique(['company_id', 'tax_id']); });
        Schema::create('sales', function (Blueprint $table) { $table->id(); $table->foreignId('company_id')->constrained()->cascadeOnDelete(); $table->foreignId('customer_id')->nullable()->constrained()->nullOnDelete(); $table->foreignId('user_id')->constrained()->restrictOnDelete(); $table->string('number'); $table->string('status')->default('completed'); $table->decimal('subtotal', 14, 2); $table->decimal('tax', 14, 2)->default(0); $table->decimal('discount', 14, 2)->default(0); $table->decimal('total', 14, 2); $table->string('payment_method')->default('cash'); $table->timestamp('sold_at'); $table->timestamps(); $table->unique(['company_id', 'number']); $table->index(['company_id', 'sold_at']); });
        Schema::create('sale_items', function (Blueprint $table) { $table->id(); $table->foreignId('sale_id')->constrained()->cascadeOnDelete(); $table->foreignId('product_id')->constrained()->restrictOnDelete(); $table->integer('quantity'); $table->decimal('unit_price', 14, 2); $table->decimal('discount', 14, 2)->default(0); $table->decimal('tax', 14, 2)->default(0); $table->decimal('line_total', 14, 2); $table->timestamps(); });
        Schema::create('inventory_movements', function (Blueprint $table) { $table->id(); $table->foreignId('company_id')->constrained()->cascadeOnDelete(); $table->foreignId('product_id')->constrained()->cascadeOnDelete(); $table->foreignId('user_id')->constrained()->restrictOnDelete(); $table->string('type'); $table->integer('quantity'); $table->string('reference')->nullable(); $table->text('notes')->nullable(); $table->timestamps(); $table->index(['company_id', 'product_id', 'created_at']); });
        Schema::create('audit_logs', function (Blueprint $table) { $table->id(); $table->foreignId('company_id')->nullable()->constrained()->nullOnDelete(); $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete(); $table->string('action'); $table->string('auditable_type')->nullable(); $table->unsignedBigInteger('auditable_id')->nullable(); $table->ipAddress('ip_address')->nullable(); $table->json('metadata')->nullable(); $table->timestamps(); $table->index(['company_id', 'created_at']); });
    }
    public function down(): void { foreach (['audit_logs','inventory_movements','sale_items','sales','suppliers','customers','products','categories','branches','role_user','permission_role','permissions','roles','company_user','companies'] as $table) Schema::dropIfExists($table); }
};
