<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class InventoryMovement extends Model
{
    protected $fillable = ['company_id', 'product_id', 'user_id', 'type', 'quantity', 'reference', 'notes'];
}
