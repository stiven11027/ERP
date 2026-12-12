<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Sale extends Model
{
    protected $fillable = ['company_id', 'customer_id', 'user_id', 'number', 'document_type', 'legal_status', 'dian_cufe', 'dian_status', 'status', 'subtotal', 'tax', 'discount', 'total', 'payment_method', 'sold_at'];
    protected function casts(): array { return ['subtotal' => 'decimal:2', 'tax' => 'decimal:2', 'discount' => 'decimal:2', 'total' => 'decimal:2', 'sold_at' => 'datetime']; }
    public function items() { return $this->hasMany(SaleItem::class); }
    public function payments() { return $this->hasMany(SalePayment::class); }
}
