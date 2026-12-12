<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class SalePayment extends Model { protected $fillable=['sale_id','method','amount']; protected function casts(): array { return ['amount'=>'decimal:2']; } }
