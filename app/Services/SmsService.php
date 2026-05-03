<?php

namespace App\Services;
use Illuminate\Support\Str;

use Exception;
use DB;

class SmsService
{
    public static function sendSms($mobile, $template_id, $message)
    {
        $url = 'ApiURL';
        $api_id = 'XXXXXXXXXXX';
        $api_password = 'XXXXXXXXXXX';
        $sender = 'XXXXXXXXXXX';
        
        // Prepare data
        $postData = array(
            "api_id" => $api_id,
            "api_password" => $api_password,
            "sms_type" => "Transactional",
            "sms_encoding" => "Text",
            "sender" => $sender,
            "number" => $mobile,
            "message" => $message,
            "template_id" => $template_id
        );

        // Convert to JSON
        $jsonData = json_encode($postData);

        // cURL Initialization
        $ch = curl_init();
        
        curl_setopt_array($ch, array(
            CURLOPT_URL => $url,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_POST => true,
            CURLOPT_POSTFIELDS => $jsonData,
            CURLOPT_HTTPHEADER => array(
                "Content-Type: application/json",
                "Content-Length: " . strlen($jsonData)
            ),
            CURLOPT_FOLLOWLOCATION => true,
            CURLOPT_SSL_VERIFYHOST => 0,
            CURLOPT_SSL_VERIFYPEER => 0,
        ));

        // Execute cURL request
        $output = curl_exec($ch);
        
        if (curl_errno($ch)) {
            echo 'Error: ' . curl_error($ch);
        } else {
            return json_decode($output, true);
        }

        curl_close($ch);

        return json_decode($output, true);
    }
    // OLD API Working But now Stop
    public static function sendAclgatewaySms_OLD($mobile_no, $message, $mesageText=null, $complaintNo=null)
    {
                       
            $url = "https://push3.aclgateway.com/servlet/com.aclwireless.pushconnectivity.listeners.TextListener";
            $params = [
                'appid' => 'dgujalt',
                'userId' => 'dgujalt',
                'pass' => 'dgujalt11',
                'contenttype' => 1,
                'from' => 'DGVCLG',
                'to' => $mobile_no,
                'text' => $message,
                'alert' => 1,
                'selfid' => 'true',
                'dlrreq' => 'true',
                'intflag' => 'false'
            ];
            //dd($params);
            $ch = curl_init();
            curl_setopt($ch, CURLOPT_URL, $url . '?' . http_build_query($params));
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
            $response = curl_exec($ch);
            $error = curl_error($ch);
            curl_close($ch);
            
            if ($error) {
                DB::table('email_sms_logs')->insert([
                    'email_sms' => $mesageText,
                    'user_to' => $mobile_no,
                    'user_send' => $complaintNo,
                    'status' => 0, 
                    'mode' => 'SMS',
                    'api_response' => $error,
                ]);
                return "cURL Error: " . $error;
            } else {
                DB::table('email_sms_logs')->insert([
                    'email_sms' => $mesageText,
                    'user_send' => $complaintNo,
                    'user_to' => $mobile_no,
                    'status' => 1, 
                    'mode' => 'SMS',
                    'api_response' => $response,
                ]);
                return "SMS Sent Successfully: " . $response;
            }
    }
    // New API with Template ID, july-2025
    public static function sendAclgatewaySms($mobile_no, $message, $mesageText=null, $complaintNo=null, $templateId =null)
    {
        // Main values
        $sender      = 'DGVCLG';
        $number      = '91' . $mobile_no;
        $msgType     = 'TXT';
        $apiKey      = '5352f6-7a80b7-0622f9-c14603-4801f5';
        $dltEntityId = '1201158046618994965';
        $dltTempId   =  $templateId;
        $encodedMessage = urlencode($message);
        $url = "https://api.pinnacle.in/index.php/sms/send/{$sender}/{$number}/{$encodedMessage}/{$msgType}";
            $query = http_build_query([
                'apikey'      => $apiKey,
                'dltentityid' => $dltEntityId,
                'dlttempid'   => $dltTempId,
            ]);
        $finalUrl = $url . '?' . $query;
                       
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $finalUrl);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        $response = curl_exec($ch);
        $error = curl_error($ch);
        curl_close($ch);

        if ($error) {
            DB::table('email_sms_logs')->insert([
                'email_sms' => $mesageText,
                'user_to' => $mobile_no,
                'user_send' => $complaintNo,
                'status' => 0, 
                'mode' => 'SMS',
                'api_response' => $error,
            ]);
            return "cURL Error: " . $error;
        } else {
            DB::table('email_sms_logs')->insert([
                'email_sms' => $mesageText,
                'user_send' => $complaintNo,
                'user_to' => $mobile_no,
                'status' => 1, 
                'mode' => 'SMS',
                'api_response' => $response,
            ]);
            return "SMS Sent Successfully: " . $response;
        }
    }

    /// New API Indroduce Develope by Adarsh
    public static function sendPinnacleSms($mobile_no, $message, $mesageText = null, $complaintNo = null, $templateId =null)
        {
            // Main values
            $sender      = 'DGVCLG';
            $number      = '91' . $mobile_no;
            $msgType     = 'TXT';
            $apiKey      = '5352f6-7a80b7-0622f9-c14603-4801f5';
            $dltEntityId = '1201158046618994965';
            $dltTempId   =  $templateId;
        
            // URL Encode message to handle spaces and special characters
            $encodedMessage = urlencode($message);
        
            // Build full URL as per documentation
            $url = "https://api.pinnacle.in/index.php/sms/send/{$sender}/{$number}/{$encodedMessage}/{$msgType}";
            $query = http_build_query([
                'apikey'      => $apiKey,
                'dltentityid' => $dltEntityId,
                'dlttempid'   => $dltTempId,
            ]);
        
            $finalUrl = $url . '?' . $query;
        
            // dd($finalUrl);
        
            // cURL setup
            $ch = curl_init();
            curl_setopt($ch, CURLOPT_URL, $finalUrl);
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
            $response = curl_exec($ch);
            // dd($response);
            $error = curl_error($ch);
            curl_close($ch);
        
            // Log to DB
            DB::table('email_sms_logs')->insert([
                'email_sms'    => $mesageText,
                'user_to'      => $mobile_no,
                'user_send'    => $complaintNo,
                'status'       => $error ? 0 : 1,
                'mode'         => 'SMS',
                'api_response' => $error ?: $response,
            ]);
        
            // Return response
            return $error ? "cURL Error: " . $error : "SMS Sent Successfully: " . $response;
        }

}
