<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
    public function up(): void { Schema::table('employees', fn(Blueprint $table)=>$table->decimal('base_salary',14,2)->default(0)->after('position')); }
    public function down(): void { Schema::table('employees', fn(Blueprint $table)=>$table->dropColumn('base_salary')); }
};
