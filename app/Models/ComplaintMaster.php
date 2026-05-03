<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class ComplaintMaster extends Model
{
    use HasFactory;
    
    protected $table = "complaint_master";
    
    protected $fillable = [  
        'complain_type_id',  
        'description',  
        'complain_no',  
        'consumer_no',  
        'ho_code',  
        'co_code',  
        'do_code',  
        'sdo_code',  
        'complainant_name',  
        'complain_date',  
        'complain_status',  
        'complain_close_date',  
        'closing_comment',  
        'closed_by',  
        'exact_location',  
        'mobile_no',  
        'email',
        'sender_device_id',  
        'closed_by_type',  
        'photo_before',  
        'latitude',  
        'longitude',  
        'is_at_location',  
        'complain_type',  
        'photo_after',  
        'user_master_id',  
        'self_complaint',
        'category',
        'subcategory',
        'district',
        'taluka',
        'area',
        'complaint_image',
        'assigned_reassigned_resolved',
        'complaint_source',
        'is_grievance',
        'complaint_no',
        'user_role_id',
        'complaint_priority',
        'complaint_from',
        'smart_meter_status',
        'hd_ticket_id',
        'callback_required',
        'qa_score',
        'agent_tone',
        'professionalism',
        'clarity',
        'empathy',

    ];  
    public function toArray()
    {
        $data = parent::toArray();
        if (isset($data['complain_date'])) {
            $data['complain_date'] = Carbon::parse($data['complain_date'])->format('d/m/Y H:i:s');
        }
        return $data;
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'user_master_id', 'id');
    }
}
