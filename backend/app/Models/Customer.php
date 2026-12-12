<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Customer extends Model
{
    use HasFactory, SoftDeletes;
    protected $fillable = ['company_id', 'type', 'identification', 'name', 'email', 'phone', 'address', 'segment', 'loyalty_points', 'active'];
    protected function casts(): array { return ['active' => 'boolean']; }
}
