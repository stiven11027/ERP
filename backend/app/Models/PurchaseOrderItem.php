<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class PurchaseOrderItem extends Model { protected $fillable=['purchase_order_id','product_id','quantity','unit_cost','line_total']; protected function casts(): array { return ['unit_cost'=>'decimal:2','line_total'=>'decimal:2']; } }
