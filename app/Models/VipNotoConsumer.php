<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class VipNotoConsumer extends Model
{
    use HasFactory;

    // Specify the table name (optional if Laravel follows naming conventions)
    protected $table = 'vip_noto_consumers';

    // Columns that are mass assignable
    protected $fillable = [
        'mobile_no',
        'consumer_no',
        'type',
        'status',
    ];
}
