<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;

class ComplaintFeedbackMail extends Mailable
{
    use Queueable, SerializesModels;

    public $complaintMailData;
    public $feedback_link;

    public function __construct($complaintMailData,$feedback_link)
    {
        Log::warning('Get the complaint inside Mail configration.');
        $this->complaint = $complaintMailData;
        $this->feedback_link = $feedback_link;
    }

    public function build()
    {
        Log::warning('Mail Build Start!.');
        return $this->subject('DGVCL - Complaint Resolved -'.$this->complaint['id'])
                    ->view('mailTemplate.consumerMail.ComplaintFeeback')
                    ->with(['complaint' => $this->complaint, 'feedback_link' => $this->feedback_link]);
        Log::info('Mail Build End!.');
    }
}

