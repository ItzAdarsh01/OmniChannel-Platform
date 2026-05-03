<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SlaMaster extends Model
{
    use HasFactory;
    protected $table = 'sla_master';

    protected $fillable = ['name', 'sla_time', 'status'];
}
