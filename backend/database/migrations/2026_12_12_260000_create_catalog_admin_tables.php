<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('brands', function (Blueprint $table) { $table->id(); $table->foreignId('company_id')->constrained()->cascadeOnDelete(); $table->string('name'); $table->boolean('active')->default(true); $table->timestamps(); $table->unique(['company_id','name']); });
        Schema::table('products', function (Blueprint $table) { $table->foreignId('brand_id')->nullable()->after('category_id')->constrained()->nullOnDelete(); });
    }
    public function down(): void { Schema::table('products', fn (Blueprint $table) => $table->dropConstrainedForeignId('brand_id')); Schema::dropIfExists('brands'); }
};
