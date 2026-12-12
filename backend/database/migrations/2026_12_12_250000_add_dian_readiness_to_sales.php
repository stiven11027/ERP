<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void { Schema::table('sales', function (Blueprint $table) { $table->string('document_type')->default('internal_receipt')->after('number'); $table->string('legal_status')->default('internal_only')->after('document_type'); $table->string('dian_cufe')->nullable()->after('legal_status'); $table->string('dian_status')->nullable()->after('dian_cufe'); }); }
    public function down(): void { Schema::table('sales', function (Blueprint $table) { $table->dropColumn(['document_type','legal_status','dian_cufe','dian_status']); }); }
};
