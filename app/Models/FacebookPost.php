<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\FacebookComment;
class FacebookPost extends Model
{
    use HasFactory;
    protected $fillable = ['fb_post_id','message','created_time'];
    public function comments() {
        return $this->hasMany(FacebookComment::class, 'fb_post_id', 'fb_post_id');
    }
}
