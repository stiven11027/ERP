<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class SaleReturn extends Model { protected $fillable=['company_id','sale_id','user_id','total','reason']; protected function casts(): array { return ['total'=>'decimal:2']; } public function items(){return $this->hasMany(SaleReturnItem::class);} }
