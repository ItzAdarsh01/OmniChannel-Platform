<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FacebookReply extends Model
{
    use HasFactory;
    protected $fillable = ['fb_reply_id','fb_comment_id','message','created_time'];
}
