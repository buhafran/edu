<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['user_id', 'action', 'entity_type', 'entity_id', 'payload_json', 'created_at'])]
class AuditLog extends Model
{
    use HasFactory;

    public $timestamps = false;

  

    protected $casts = [
        'payload_json' => 'array',
        'created_at' => 'datetime',
    ];
}