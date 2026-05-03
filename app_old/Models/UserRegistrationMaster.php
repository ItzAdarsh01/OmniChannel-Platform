<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Laravel\Sanctum\HasApiTokens;

class UserRegistrationMaster extends Model
{
    use HasFactory, HasApiTokens;
    protected $table="user_registration_master";
    protected $fillable=['f_name','l_name','mobile_no','email','password','created_date','is_verified','last_login_date','ip_address','active','hash_key','device_reg_id','deactivate_date'];
}
