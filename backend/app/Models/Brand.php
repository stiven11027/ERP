<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class Brand extends Model { protected $fillable=['company_id','name','active']; protected function casts(): array { return ['active'=>'boolean']; } }
