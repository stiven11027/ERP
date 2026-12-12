<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class EmployeePayment extends Model { protected $fillable=['company_id','employee_id','amount','payment_date','concept','status']; protected function casts(): array { return ['amount'=>'decimal:2','payment_date'=>'date']; } }
