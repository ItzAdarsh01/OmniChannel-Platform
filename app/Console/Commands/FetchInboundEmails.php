<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Webklex\IMAP\Facades\Client;
use App\Models\OmnichannelMessage;
use Illuminate\Support\Facades\Mail;
use App\Mail\ComplaintAcknowledgement;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Config;

class FetchInboundEmails extends Command
{
    protected $signature = 'emails:fetch';
    protected $description = 'Fetch inbound emails from Gmail IMAP and insert into omnichannel_messages';

    public function handle()
    {
        try {
            $this->info("Connecting to IMAP...");

            //  STEP 1: Get latest IMAP config from DB
            $imap = DB::selectOne("SELECT * FROM imap_settings ORDER BY id DESC LIMIT 1");

            //  STEP 2: Override config if DB exists, else fallback to .env
            if ($imap) {

                $this->info("Using IMAP config from DB `".$imap->email."`");

                Config::set('imap.accounts.default.host', $imap->host);
                Config::set('imap.accounts.default.port', $imap->port);
                Config::set('imap.accounts.default.encryption', $imap->encryption);
                Config::set('imap.accounts.default.validate_cert', $imap->validate_cert);
                Config::set('imap.accounts.default.username', $imap->email);
                Config::set(
                    'imap.accounts.default.password',
                    $imap->password ? Crypt::decrypt($imap->password) : null
                );
                Config::set('imap.accounts.default.protocol', $imap->protocol);

            } else {

                $this->warn("No DB config found. Using .env IMAP configuration `" . env('IMAP_USERNAME') . "`");
            }

            //  STEP 3: Use same original logic
            $client = Client::account('default');
            $client->connect();

            $inbox = $client->getFolder('INBOX');

            // Only unread emails
            $messages = $inbox->query()->unseen()->get();

            $this->info("Unread mails: " . $messages->count());

            foreach ($messages as $message) {

                // 1) Extract sender
                $fromEmail = $message->getFrom()[0]->mail ?? null;
                $fromName  = $message->getFrom()[0]->personal ?? null;

                // 2) Subject/body
                $subject   = $message->getSubject() ?? '(No Subject)';
                $bodyText  = $message->getTextBody();
                $bodyHtml  = $message->getHTMLBody();

                // 3) Message IDs
                $messageId = $message->getMessageId();
                $inReplyTo = $message->getInReplyTo();

                //  Safe fallback for TO email
                $toEmail = $imap->email ?? config('imap.accounts.default.username');

                // Safety
                if (!$messageId) {
                    $messageId = "NO-MSG-ID-" . md5($fromEmail . $subject . microtime(true));
                }

                // Duplicate check
                $already = OmnichannelMessage::where('channel', 'email')
                    ->where('external_message_id', $messageId)
                    ->exists();

                if ($already) {
                    $this->warn("Duplicate skipped: $messageId");
                    $message->setFlag('Seen');
                    continue;
                }

                // Conversation logic
                $conversationId = null;

                if (!empty($inReplyTo)) {
                    $old = OmnichannelMessage::where('channel', 'email')
                        ->where('external_message_id', $inReplyTo)
                        ->orderBy('id', 'desc')
                        ->first();

                    if ($old) {
                        $conversationId = $old->conversation_id;
                    }
                }

                if (!$conversationId) {
                    $conversationId = 'CRM-EMAIL-' . now()->format('YmdHis') . '-' . rand(100, 999);
                }

                $externalThreadId = $inReplyTo ?: $messageId;

                // Insert message
                OmnichannelMessage::create([
                    'conversation_id'      => $conversationId,
                    'external_thread_id'   => $externalThreadId,

                    'channel'              => 'email',
                    'direction'            => 'inbound',

                    'from_identity'        => $fromEmail,
                    'from_name'            => $fromName,
                    'to_identity'          => $toEmail,

                    'external_message_id'  => $messageId,
                    'in_reply_to'          => $inReplyTo,

                    'customer_ref'         => $fromEmail,
                    'subject'              => $subject,

                    'body_text'            => $bodyText,
                    'body_html'            => $bodyHtml,

                    'attachments_json'     => null,
                    'ticket_status'        => 'open',
                    'priority'             => 'normal',
                    'assigned_to'          => null,

                    'raw_payload_json' => [
                        'headers_raw' => $message->getHeader()->raw ?? null,
                    ],
                ]);

                // Optional acknowledgement email
                /*
                if ($fromEmail) {
                    try {
                        Mail::to($fromEmail)->send(
                            new ComplaintAcknowledgement($conversationId, $subject)
                        );
                    } catch (\Exception $mailEx) {
                        \Log::error("Ack mail failed", [
                            'email' => $fromEmail,
                            'error' => $mailEx->getMessage()
                        ]);
                    }
                }
                */

                // Mark mail as read
                $message->setFlag('Seen');

                $this->info("Inserted mail: $messageId -> conversation: $conversationId");
            }

            $this->info("Done!");
            return 0;

        } catch (\Throwable $e) {
            $this->error("Error: " . $e->getMessage());
            \Log::error('emails:fetch error', ['error' => $e]);
            return 1;
        }
    }
}
