<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FrtAreaDetail extends Model
{
    use HasFactory;

    // Table associated with the model
    protected $table = 'frt_area_details';

    // The attributes that are mass assignable
    protected $fillable = [
        'area_id',
        'frt_number',
        'je_number',
        'ae_number',
        'ee_number',
        'se_number',
        'area_name',
        'sdo_no',
        'chief_engineer_no',
    ];
}
