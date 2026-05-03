<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Carbon\Carbon;

class SendReminderEmails extends Command
{
    //* * * * * cd /path-to-your-project && php artisan schedule:run >> /dev/null 2>&1
    protected $signature = 'emails:send-reminder-emails';
    protected $description = 'Check complaints and send escalation emails based on SLA times.';

    public function handle()
    {
        $now = Carbon::now();

        $complaints = DB::table('complaint_master')
                    ->select(
                    'complaint_master.*',
                        DB::raw("DATE_FORMAT(complaint_master.complain_date, '%d/%m/%Y %H:%i:%s') as complain_date")
                    )
                    ->whereNotNull('co_code')
                    ->whereNotNull('do_code')
                    ->whereNotNull('sdo_code')
                    ->where('scheduled_email_sent', 0)
                    ->whereIn('complain_status', [1, 2])
                    ->whereDate('complain_date', '>', '2025-06-17')
                    ->get();
        //dd($complaints);
        foreach ($complaints as $complaint) {
            // $complainTime = Carbon::parse($complaint->complain_date);
            // $diffInMinutes = $complainTime->diffInMinutes($now);
            $complainTime = Carbon::createFromFormat('d/m/Y H:i:s', $complaint->complain_date);
            $diffInMinutes = $complainTime->diffInMinutes(now());
            if ($diffInMinutes >= 90 && $diffInMinutes < 120) {
                $table = 'scheduled_emails_one_half_hours';
                $level = '1.5H';
                $designation = 'DE';
            } elseif ($diffInMinutes >= 120 && $diffInMinutes < 240) {
                $table = 'scheduled_emails_two_hours';
                $level = '2H';
                $designation = 'EE';
            } elseif ($diffInMinutes >= 240 && $diffInMinutes < 360) {
                $table = 'scheduled_emails_four_hours';
                $level = '4H';
                $designation = 'CEO/SE';
            } elseif ($diffInMinutes >= 360) {
                $table = 'scheduled_emails_six_hours';
                $level = '6H';
                $designation = 'Corporate Office EE';
            } else {
                continue;
            }
            $SentToMail = DB::table($table)
                ->select('email_id', 'mobile_no')
                ->where('co_code', $complaint->co_code)
                ->where('do_code', $complaint->do_code)
                ->where('sdo_code', $complaint->sdo_code)
                ->first();
            
            if (!$SentToMail) {
                DB::table('scheduled_emails_logs')->insert([
                    'email_type' => 'No',
                    'complaint_no' => $complaint->complain_no,
                    'recipient_email' => 'No Mail',
                    'subject' => "No escalation email found for Complaint #{$complaint->complain_no}",
                    'status' => 'failed',
                    'error_message' => 'Error',
                ]);
                \Log::warning("No escalation email found for Complaint #{$complaint->complain_no}");
                continue;
            }
            //dd($SentToMail->email_id);
            $this->sendEscalation($complaint, $designation, $SentToMail->email_id, $level);
        }
    }

    protected function sendEscalation($complaint, $designation, $emails, $level)
    {
        
        //$sendemails = is_array($emails) ? $emails : [$emails];
        try {
            $statusLabels = [
                1 => 'Open',
                2 => 'Pending',
            ];
            
            $statusText = $statusLabels[$complaint->complain_status] ?? 'Unknown';
            $sendemails = $emails;
            //dd($complaint->complainant_name);
            Mail::raw(
                "Complaint No: {$complaint->complain_no}\n" .
                "Escalated To: {$designation}\n" .
                "Complaint Date: {$complaint->complain_date}\n" .
                "Consumer Name: {$complaint->complainant_name}\n" .
                "Consumer Mobile No: {$complaint->mobile_no}\n" .
                "Address: {$complaint->exact_location}\n" .
                "Complaint Status: {$statusText}\n\n" .
                "Please take the necessary action.",
                function ($message) use ($sendemails, $designation) {
                    $message->to($sendemails)
                            ->bcc(['brijeshcyfuture10@gmail.com'])
                            ->subject("Complaint SLA Escalation Alert - {$designation}");
                }
            );
            
            DB::table('complaint_master')->where('id', $complaint->id)
                    ->update(['scheduled_email_sent' => 1
                ]);
            DB::table('scheduled_emails_logs')->insert([
                'email_type' => $level,
                'complaint_no' => $complaint->complain_no,
                'recipient_email' => $sendemails,
                'subject' => "Complaint SLA Escalation Alert - {$designation}",
                'status' => 'sent', 
                'error_message' =>'success',
            ]);
        } catch (\Exception $e) {
            //dd($e->getMessage());
            DB::table('scheduled_emails_logs')->insert([
                'email_type' => $level,
                'complaint_no' => $complaint->complain_no,
                'recipient_email' => $sendemails,
                'subject' => "Complaint SLA Escalation Alert - {$designation}",
                'status' => 'failed',
                'error_message' => $e->getMessage(),
            ]);
        }
        \Log::info("Escalation sent to {$designation} for Complaint #{$complaint->complain_no} to: " . $sendemails);
    }
}
