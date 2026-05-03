<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SmartMeterAppComplaint extends Model
{
    use HasFactory;

    protected $table = 'smart_meter_app_complaint';
    protected $fillable = [
        'complain_no',
        'consumer_no',
        'mobile_no',
        'complain_type_id',
        'consumer_name',
        'landmark',
        'description',
        'isatlocation',
        'complain_type',
        'userid',
        'hd_ticket_id',
        'smo_ticket_id',
        'complaint_date',
        'latitude',
        'longitude',
        'status'
    ];
}