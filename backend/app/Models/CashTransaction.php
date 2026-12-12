<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class CashTransaction extends Model { protected $fillable=['company_id','bank_account_id','user_id','type','category','description','amount','transaction_date']; protected function casts(): array { return ['amount'=>'decimal:2','transaction_date'=>'date']; } }
