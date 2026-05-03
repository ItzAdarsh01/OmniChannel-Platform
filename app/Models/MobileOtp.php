<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MobileOtp extends Model
{
    use HasFactory;

    // Specify the table name (optional, Laravel will infer it)
    protected $table = 'mobile_otp';

    // Specify which fields are mass assignable
    protected $fillable = [
        'mobile_no',
        'expiry_date',
        'otp',
        'is_verified'
    ];

    // Optional: Specify any dates that should be treated as Carbon instances (e.g. expiry_date)
    protected $dates = [
        'expiry_date',
    ];
}
