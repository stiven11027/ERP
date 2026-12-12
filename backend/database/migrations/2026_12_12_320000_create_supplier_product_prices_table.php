<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
    public function up(): void { Schema::create('supplier_product_prices', function(Blueprint $table){$table->id();$table->foreignId('company_id')->constrained()->cascadeOnDelete();$table->foreignId('supplier_id')->constrained()->cascadeOnDelete();$table->foreignId('product_id')->constrained()->cascadeOnDelete();$table->decimal('unit_cost',14,2);$table->date('valid_from')->nullable();$table->date('valid_until')->nullable();$table->timestamps();$table->unique(['supplier_id','product_id']);}); }
    public function down(): void { Schema::dropIfExists('supplier_product_prices'); }
};
