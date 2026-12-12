<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Company extends Model
{
    use HasFactory;
    protected $fillable = ['name', 'legal_name', 'tax_id', 'currency', 'timezone', 'settings'];
    protected function casts(): array { return ['settings' => 'array']; }
    public function users() { return $this->belongsToMany(User::class)->withPivot(['is_owner'])->withTimestamps(); }
    public function products() { return $this->hasMany(Product::class); }
}
