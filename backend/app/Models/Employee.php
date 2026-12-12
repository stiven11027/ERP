<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
class Employee extends Model { use SoftDeletes; protected $fillable=['company_id','identification','name','email','department','position','base_salary','hired_at','status']; protected function casts(): array { return ['hired_at'=>'date','base_salary'=>'decimal:2']; } }
