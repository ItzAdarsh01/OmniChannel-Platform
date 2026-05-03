<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ComplaintHistory extends Model
{
    use HasFactory;
    protected $table = "complaint_history_detail";
    protected $fillable = [  
        'complain_no',  
        'last_complain_owner',  
        'current_complain_owner',  
        'remarks',  
        'original-create-date',
        'update_sts_date',
        'complain_sts',
        
    ];  

}
