<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class InventoryTransfer extends Model { protected $fillable=['company_id','from_branch_id','to_branch_id','user_id','status','notes']; public function items(){return $this->hasMany(InventoryTransferItem::class);} }
