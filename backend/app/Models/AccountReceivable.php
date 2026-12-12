<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class AccountReceivable extends Model { protected $table='accounts_receivable'; protected $fillable=['company_id','customer_id','sale_id','amount','paid_amount','due_date','status']; protected function casts(): array { return ['amount'=>'decimal:2','paid_amount'=>'decimal:2','due_date'=>'date']; } }
