<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;

class ForgetPassword extends Mailable
{
    use Queueable;
    use SerializesModels;

    public $MailData;

    /**
     * Create a new message instance.
     *
     * @return void
     */
    public function __construct($MailData)
    {
        $this->MailData = $MailData;
    }

    /**
     * Build the message.
     *
     * @return $this
     */
    public function build()
    {
        Log::warning('Mail Build Start For Forgot Password !!.');
        return $this->subject('DGVCL - Forgot Password !')
                    ->view('mailTemplate.forgetPassword')
                    ->with('data', $this->MailData);
        Log::info('Mail Build End For Forgot Password !!.');
    }
}
