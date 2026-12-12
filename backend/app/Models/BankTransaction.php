<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class BankTransaction extends Model { protected $fillable=['company_id','bank_account_id','transaction_date','description','amount','external_reference','reconciled']; protected function casts(): array { return ['amount'=>'decimal:2','transaction_date'=>'date','reconciled'=>'boolean']; } }
