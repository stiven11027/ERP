<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class AccountPayable extends Model { protected $table='accounts_payable'; protected $fillable=['company_id','supplier_id','purchase_order_id','amount','paid_amount','due_date','status']; protected function casts(): array { return ['amount'=>'decimal:2','paid_amount'=>'decimal:2','due_date'=>'date']; } }
