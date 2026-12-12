<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class PayrollRun extends Model { protected $fillable=['company_id','period_start','period_end','total','status','created_by']; protected function casts(): array { return ['period_start'=>'date','period_end'=>'date','total'=>'decimal:2']; } public function lines(){return $this->hasMany(PayrollLine::class);} }
