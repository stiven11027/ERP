<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class BranchProductStock extends Model { protected $fillable=['company_id','branch_id','product_id','quantity']; protected function casts(): array { return ['quantity'=>'integer']; } }
