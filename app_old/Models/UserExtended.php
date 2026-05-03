<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class UserExtended extends Model
{
    use HasFactory;
    protected $table = 'user_extended';
    protected $fillable = [
        'user_id',
        'type',
        'ho_code',
        'co_code',
        'do_code',
        'sdo_code'
    ];
}
