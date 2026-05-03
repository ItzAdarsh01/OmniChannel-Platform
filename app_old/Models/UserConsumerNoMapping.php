<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class UserConsumerNoMapping extends Model
{
    use HasFactory;
    protected $table = 'user_consumer_no_mapping';
    protected $fillable = [
        'user_id',
        'mobile_no',
        'consumer_no'
    ];
}
