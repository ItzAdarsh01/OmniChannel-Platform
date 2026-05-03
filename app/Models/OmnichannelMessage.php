<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OmnichannelMessage extends Model
{
    protected $table = 'omnichannel_messages';

    protected $fillable = [
        'conversation_id',
        'external_thread_id',
        'channel',
        'direction',
        'from_identity',
        'from_name',
        'to_identity',
        'external_message_id',
        'in_reply_to',
        'customer_ref',
        'subject',
        'body_text',
        'body_html',
        'attachments_json',
        'ticket_status',
        'priority',
        'assigned_to',
        'source_ip',
        'raw_payload_json',
        'is_replied',
    ];

    protected $casts = [
        'attachments_json' => 'array',
        'raw_payload_json' => 'array',
    ];
}
