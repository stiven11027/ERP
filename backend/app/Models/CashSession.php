<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class CashSession extends Model { protected $fillable=['company_id','user_id','opening_amount','closing_amount','status','opened_at','closed_at']; protected function casts(): array { return ['opening_amount'=>'decimal:2','closing_amount'=>'decimal:2','opened_at'=>'datetime','closed_at'=>'datetime']; } }
