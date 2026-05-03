<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FacebookSocialMedia extends Model
{
    use HasFactory;
    protected $table = 'facebook_social_media';
    protected $fillable = [
        'app_id',
        'app_secret',
        'threads_app_id',
        'threads_app_secret',
    ];
}
