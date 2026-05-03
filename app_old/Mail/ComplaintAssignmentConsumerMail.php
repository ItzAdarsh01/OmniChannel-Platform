<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;

class ComplaintAssignmentConsumerMail extends Mailable
{
    use Queueable, SerializesModels;

    public $complaintMailData;

    public function __construct($complaintMailData)
    {
        
        Log::warning('Get the complaint inside Mail configration.');
        $this->complaint = $complaintMailData;
        
    }

    public function build()
    {
        Log::warning('Mail Build Start!.');
        return $this->subject('DGVCL - Updates on your complaint -'.$this->complaint['id'])
                    ->view('mailTemplate.consumerMail.ComplaintAssignment')
                    ->with(['complaint' => $this->complaint]);
        Log::info('Mail Build End!.');
    }
}

