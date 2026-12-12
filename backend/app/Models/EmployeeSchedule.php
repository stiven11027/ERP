<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class EmployeeSchedule extends Model { protected $fillable=['company_id','employee_id','weekday','starts_at','ends_at']; }
