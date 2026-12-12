<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class SaleReturnItem extends Model { protected $fillable=['sale_return_id','product_id','quantity','unit_price','line_total']; protected function casts(): array { return ['unit_price'=>'decimal:2','line_total'=>'decimal:2']; } }
