<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AuditLog extends Model
{
    protected $fillable = ['company_id', 'user_id', 'action', 'auditable_type', 'auditable_id', 'ip_address', 'metadata'];
    protected function casts(): array { return ['metadata' => 'array']; }
}
