<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TwitterSocialMedia extends Model
{
    use HasFactory;
    protected $table = 'twitter_social_media';
    protected $fillable = [
    'bearer_token_twitter',
    'access_token',
    'access_token_secret',
    'api_key',
    'api_key_secret',
    'username',
];


}
