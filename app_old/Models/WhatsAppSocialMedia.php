<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class WhatsAppSocialMedia extends Model
{
    use HasFactory;
    protected $table = 'whatsapp_social_media';
    protected $fillable = [
        'api_provider',
        'phone_number',
        'phone_number_id',
        'business_account_id',
        'api_key',
        'status',
    ];
}
