<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Product extends Model
{
    use HasFactory, SoftDeletes;
    protected $fillable = ['company_id', 'category_id', 'brand_id', 'name', 'sku', 'barcode', 'description', 'unit_price', 'cost_price', 'stock', 'min_stock', 'active'];
    protected function casts(): array { return ['unit_price' => 'decimal:2', 'cost_price' => 'decimal:2', 'stock' => 'integer', 'min_stock' => 'integer', 'active' => 'boolean']; }
    public function company() { return $this->belongsTo(Company::class); }
    public function category() { return $this->belongsTo(Category::class); }
    public function brand() { return $this->belongsTo(Brand::class); }
    public function scopeForCompany($query, int $companyId) { return $query->where('company_id', $companyId); }
}
