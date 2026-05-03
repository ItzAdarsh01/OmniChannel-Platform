<?php

namespace App\Services;

use Illuminate\Support\Facades\View;
use Exception;

class EmailService
{
    public static function sendEmail($email, $template, $data, $subject = 'XXXXX - Notification')
    {
        try {
            // Render the Blade template with data
            $message = View::make($template, $data)->render();
            $postData = [
                "username" => "XXXXX",
                "api_password" => "XXXXXXXXXXXX",
                "sender" => "XXXXXXXXXX@gmail.com",
                "replyto" => "XXXXXXXXXX@gmail.com",
                "cright" => "XXXXX",
                "display" => "XXXXX",
                'subject' => $data['subject'],
                'message' => $message,
                'to' => $email
            ];
            $url = "XXXXXXXApiURL";
            $ch = curl_init();
            curl_setopt_array($ch, [
                CURLOPT_URL => $url,
                CURLOPT_RETURNTRANSFER => true,
                CURLOPT_POST => true,
                CURLOPT_POSTFIELDS => $postData,
                CURLOPT_FOLLOWLOCATION => true,
                CURLOPT_SSL_VERIFYHOST => 0,
                CURLOPT_SSL_VERIFYPEER => 0
            ]);
            $output = curl_exec($ch);
            if (curl_errno($ch)) {
                throw new Exception('CURL Error: ' . curl_error($ch));
            }
            curl_close($ch);
            return (object) [
                'statusCode' => 200,
                'message' => 'Email sent successfully'
            ];            
        } catch (Exception $e) {
            return response()->json([
                'status' => 500,
                'message' => 'Failed to send email.',
                'error' => $e->getMessage()
            ], 500);
        }
    }
}
