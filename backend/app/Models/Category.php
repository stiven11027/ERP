<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    protected $fillable = ['company_id', 'name', 'active'];
    protected function casts(): array { return ['active' => 'boolean']; }
}
