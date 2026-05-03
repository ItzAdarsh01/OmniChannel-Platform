<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;

class AssignedDGVCLUserMail extends Mailable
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
        return $this->subject('DGVCL - Received new complaint -'.$this->complaint['id'])
                    ->view('mailTemplate.complaintAssign.ComplaintAssignDgvclUserMail')
                    ->with(['complaint' => $this->complaint]);
        Log::info('Mail Build End!.');
    }
}

