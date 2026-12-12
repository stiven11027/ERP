<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class Budget extends Model { protected $fillable=['company_id','name','category','amount','period_start','period_end','status']; protected function casts(): array { return ['amount'=>'decimal:2','period_start'=>'date','period_end'=>'date']; } }
