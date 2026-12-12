<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class Opportunity extends Model { protected $fillable=['company_id','customer_id','title','stage','value','probability','expected_close_at','notes']; protected function casts(): array { return ['value'=>'decimal:2','expected_close_at'=>'date']; } }
