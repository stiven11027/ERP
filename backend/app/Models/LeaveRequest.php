<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class LeaveRequest extends Model { protected $fillable=['company_id','employee_id','starts_on','ends_on','type','status','reason']; protected function casts(): array { return ['starts_on'=>'date','ends_on'=>'date']; } }
