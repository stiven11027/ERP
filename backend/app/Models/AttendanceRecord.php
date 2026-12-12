<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class AttendanceRecord extends Model { protected $fillable=['company_id','employee_id','attendance_date','check_in','check_out','status']; protected function casts(): array { return ['attendance_date'=>'date','check_in'=>'datetime','check_out'=>'datetime']; } }
