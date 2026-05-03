<?php 
namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class ApiErrorAlert extends Mailable
{
    use Queueable, SerializesModels;

    public $errorDetails;

    public function __construct($errorDetails)
    {
        $this->errorDetails = $errorDetails;
    }

    public function build()
    {
        return $this->subject('API Error Notification')
                    ->view('mailTemplate.api_error')
                    ->with(['errorDetails' => $this->errorDetails]);
    }
}
