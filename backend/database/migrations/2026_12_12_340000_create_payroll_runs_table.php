<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
    public function up(): void { Schema::create('payroll_runs', function(Blueprint $table){$table->id();$table->foreignId('company_id')->constrained()->cascadeOnDelete();$table->date('period_start');$table->date('period_end');$table->decimal('total',14,2)->default(0);$table->string('status')->default('pending');$table->foreignId('created_by')->constrained('users')->restrictOnDelete();$table->timestamps();$table->unique(['company_id','period_start','period_end']);}); Schema::create('payroll_lines', function(Blueprint $table){$table->id();$table->foreignId('payroll_run_id')->constrained()->cascadeOnDelete();$table->foreignId('employee_id')->constrained()->cascadeOnDelete();$table->decimal('base_salary',14,2);$table->decimal('deductions',14,2)->default(0);$table->decimal('net_amount',14,2);$table->timestamps();$table->unique(['payroll_run_id','employee_id']);}); }
    public function down(): void { Schema::dropIfExists('payroll_lines'); Schema::dropIfExists('payroll_runs'); }
};
