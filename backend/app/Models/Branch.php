<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class Branch extends Model { protected $fillable=['company_id','name','address','active']; protected function casts(): array { return ['active'=>'boolean']; } }
