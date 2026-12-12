<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class BankAccount extends Model { protected $fillable=['company_id','name','bank','account_number','opening_balance','active']; protected function casts(): array { return ['opening_balance'=>'decimal:2','active'=>'boolean']; } }
