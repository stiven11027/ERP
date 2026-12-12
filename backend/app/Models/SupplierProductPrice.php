<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class SupplierProductPrice extends Model { protected $fillable=['company_id','supplier_id','product_id','unit_cost','valid_from','valid_until']; protected function casts(): array { return ['unit_cost'=>'decimal:2','valid_from'=>'date','valid_until'=>'date']; } }
