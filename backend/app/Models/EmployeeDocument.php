<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class EmployeeDocument extends Model { protected $fillable=['company_id','employee_id','type','name','path','expires_on']; protected function casts(): array { return ['expires_on'=>'date']; } }
