<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Userpermission extends Model
{
    use HasFactory;
    protected $table='user_permissions';
    protected $fillable = ['user_id','module_id','add','view','edit','delete'];
}
