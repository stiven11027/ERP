<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class PurchaseOrder extends Model { protected $fillable=['company_id','supplier_id','user_id','number','status','subtotal','tax','total','ordered_at','received_at']; protected function casts(): array { return ['subtotal'=>'decimal:2','tax'=>'decimal:2','total'=>'decimal:2','ordered_at'=>'date','received_at'=>'date']; } public function items(){return $this->hasMany(PurchaseOrderItem::class);} }
