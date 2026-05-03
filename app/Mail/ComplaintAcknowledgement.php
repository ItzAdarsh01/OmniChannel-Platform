<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\URL;

class ComplaintAcknowledgement extends Mailable
{
    use Queueable, SerializesModels;

    /**
     * Create a new message instance.
     */
    public $conversationId;
    public $subjectLine;

    public function __construct($conversationId, $subjectLine)
    {
        //
        $this->conversationId = $conversationId;
        $this->subjectLine = $subjectLine;
    }

    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Complaint Acknowledgement - Ticket ' . $this->conversationId,
        );
    }

    /**
     * Get the message content definition.
     */
    public function content(): Content
    {
        // 2. 15 minutes ke liye temporary signed route generate karein
        $signedUrl = URL::temporarySignedRoute(
            'complaint.register',
            now()->addMinutes(15), 
            ['conversation_id' => $this->conversationId]
        );
        return new Content(
            view: 'mailTemplate.complaint_ack',
            with: [
                'conversationId' => $this->conversationId,
                'subjectLine'    => $this->subjectLine,
                'signedUrl'      => $signedUrl,
            ],
        );
    }

    /**
     * Get the attachments for the message.
     *
     * @return array<int, \Illuminate\Mail\Mailables\Attachment>
     */
    public function attachments(): array
    {
        return [];
    }
}
