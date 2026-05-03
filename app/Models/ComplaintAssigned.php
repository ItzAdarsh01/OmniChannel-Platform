<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ComplaintAssigned extends Model
{
    use HasFactory;
    protected $table="complaint_assigned";
    protected $fillable = ['complaint_id','assigned_user_id'];
}
