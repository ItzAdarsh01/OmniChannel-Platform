<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SystemDowntime extends Model
{
    use HasFactory;
    protected $fillable = [
        'issue_type', 
        'description', 
        'start_time', 
        'end_time',
    ];
}
