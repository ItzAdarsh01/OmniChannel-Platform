<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CobrowseSession extends Model
{
    use HasFactory;

    protected $fillable = [
        'room_id', 'agent_id', 'customer_name',
        'customer_mobile', 'customer_email',
        'status', 'ip_address', 'session_start', 'session_end',
    ];
}
