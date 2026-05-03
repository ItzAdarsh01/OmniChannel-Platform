<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\FacebookReply;

class FacebookComment extends Model
{
    use HasFactory;
    protected $fillable = ['fb_comment_id','fb_post_id','from_name','from_id','message','created_time','status'];
    public function replies() {
        return $this->hasMany(FacebookReply::class, 'fb_comment_id', 'fb_comment_id');
    }
}
