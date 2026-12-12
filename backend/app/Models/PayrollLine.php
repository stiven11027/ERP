<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class PayrollLine extends Model { protected $fillable=['payroll_run_id','employee_id','base_salary','deductions','net_amount']; protected function casts(): array { return ['base_salary'=>'decimal:2','deductions'=>'decimal:2','net_amount'=>'decimal:2']; } }
