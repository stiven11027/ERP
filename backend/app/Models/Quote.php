<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class Quote extends Model { protected $fillable=['company_id','customer_id','user_id','number','status','subtotal','tax','total','valid_until']; protected function casts(): array { return ['subtotal'=>'decimal:2','tax'=>'decimal:2','total'=>'decimal:2','valid_until'=>'date']; } public function items(){return $this->hasMany(QuoteItem::class);} }
