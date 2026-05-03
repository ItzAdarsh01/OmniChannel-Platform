<?php

namespace App\Services;

use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
class SmartMeterApiService
{
    public function getSmartMeterComplaintRaised($hdTicketId,$hdTicketDate,$hdTicketType,$hdTicketDescription,$consumerNumber,$meterno,$complaintRaisedBy,$mobileNumber)
    {
        // $url = 'https://api.dgvclinfra.in/dgvcl-external-api/push-hd-ticket';
        $url = 'https://apitest.dgvclinfra.in/dgvcl-staging-external-api/push-hd-ticket';

        $payload = [
            "HDticketID"           => $hdTicketId,
            "HDTicketDate"         => $hdTicketDate,
            "HDTicketType"         => $hdTicketType,
            "HDTicketDescription"  => $hdTicketDescription,
            "ConsumerID"           => $consumerNumber,
            "Meter_No"             => $meterno,
            "Complaint_raised_by"  => $complaintRaisedBy,
            "Raised_by_mobile_No"  => $mobileNumber,
            // "complaint_no"         => $complaintNumber?? "CMP20255879417",
        ];

        // dd($payload);

        $jsonData = json_encode($payload);

        // Initialize cURL
        $ch = curl_init();

        curl_setopt_array($ch, [
            CURLOPT_URL => $url,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_POST => true,
            CURLOPT_POSTFIELDS => $jsonData,
            CURLOPT_HTTPHEADER => [
                "Content-Type: application/json",
                "Accept: application/json",
                "Content-Length: " . strlen($jsonData),
                "Authorization: Bearer " . $this->getToken(),

            ],
            CURLOPT_TIMEOUT => 30,
            CURLOPT_SSL_VERIFYHOST => 0,
            CURLOPT_SSL_VERIFYPEER => 0,
        ]);

        $response = curl_exec($ch);

        if (curl_errno($ch)) {
            $error = curl_error($ch);

            DB::table('smart_meter_api_logs')->insert([
            'api_url'      => $url,
            'payload'      => $jsonData,
            'api_response' => $error,
            'created_at'   => now(),
            'updated_at'   => now(),
        ]);

            Log::error('Smart Meter API CURL Error Ticket Post', [
                'consumer_number' => $consumerNumber,
                'payload' => $payload,
                'error' => $error,
                'timestamp' => now()
            ]);
            curl_close($ch);
            return [
                'status' => 'exception',
                'message' => $error,
            ];
        }

        // dd($response);

        curl_close($ch);

        $responseArray = json_decode($response, true);

        if (isset($responseArray[0])) {
            $cleanData = $responseArray[0];
        } else {
            $cleanData = $responseArray;
        }

        // dd($cleanData);

        return [
            'data' => $cleanData['data'] ?? null,
            'status' => $cleanData['status'] ?? null,
            'description' => $cleanData['description'] ?? null,
        ];
    }

    public function getSmartMeterData($consumerNumber){
        $url = 'https://dgvclmdmtestsoa.dgvclinfra.in:7007/GetConsumerMeterStatusToMDMS/GetConsumerStatusRestService/api/v1/GetConsumerStatus';
        $username = 'Intellismart_acc';
        $password = 'Web$oaAccQ@';

        $payload = [
            "Discom" => "DGVCL",
            "ConsumerID" => $consumerNumber??"06200029014",     //05641007544 
            "Operation" => "GetConsumerMeterStatus"
        ];

        // Encode payload to JSON
        $jsonData = json_encode($payload);

        // Initialize cURL
        $ch = curl_init();

        // Set cURL options
        curl_setopt_array($ch, [
            CURLOPT_URL => $url,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_POST => true,
            CURLOPT_POSTFIELDS => $jsonData,
            CURLOPT_USERPWD => "$username:$password", // Basic Auth
            CURLOPT_HTTPHEADER => [
                "Content-Type: application/json",
                "Accept: application/json",
                "Content-Length: " . strlen($jsonData)
            ],
            CURLOPT_TIMEOUT => 30, // seconds
            CURLOPT_SSL_VERIFYHOST => 0,
            CURLOPT_SSL_VERIFYPEER => 0,
        ]);

        // Execute cURL request
        $response = curl_exec($ch);

        // dd($response);

        // Handle errors
        if (curl_errno($ch)) {
            $error = curl_error($ch);
            curl_close($ch);
            return response()->json([
                'status' => 'exception',
                'message' => $error
            ], 500);
        }

        // Close the connection
        curl_close($ch);
        // Decode and return the JSON response
        $responseArray = json_decode($response, true);
        // dd($responseArray);
        if (!empty($responseArray['Status']) && strtolower($responseArray['Status']) == 'failed') {
            return response()->json([
                'status' => 'failed',
                'error' => $responseArray['Error'] ?? 'Unknown error',
                'consumerID' => $responseArray['ConsumerID'] ?? null,
            ], 400); // HTTP 400 Bad Request for failure
        }

        return response()->json([
            'status' => 'success',
            'data' => $responseArray,
        ]);

    }

    public function getSmartMeterDataProduction($consumerNumber){
        $url = 'https://osb.dgvclinfra.in/GetConsumerMeterStatusToMDMS/GetConsumerStatusRestService/api/v1/GetConsumerStatus';
        $username = 'Intellismart_acc';
        $password = 'Intelliprd@cc#1234';

        $payload = [
            "Discom" => "DGVCL",
            "ConsumerID" => $consumerNumber,     //05641007544 
            "Operation" => "GetConsumerMeterStatus"
        ];

        // Encode payload to JSON
        $jsonData = json_encode($payload);

        // Initialize cURL
        $ch = curl_init();

        // Set cURL options
        curl_setopt_array($ch, [
            CURLOPT_URL => $url,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_POST => true,
            CURLOPT_POSTFIELDS => $jsonData,
            CURLOPT_USERPWD => "$username:$password", // Basic Auth
            CURLOPT_HTTPHEADER => [
                "Content-Type: application/json",
                "Accept: application/json",
                "Content-Length: " . strlen($jsonData)
            ],
            CURLOPT_TIMEOUT => 45, // seconds
            CURLOPT_SSL_VERIFYHOST => 0,
            CURLOPT_SSL_VERIFYPEER => 0,
        ]);

        // Execute cURL request
        $response = curl_exec($ch);

        // dd($response);

        // Handle errors
        // if (curl_errno($ch)) {
        //     $error = curl_error($ch);
        //     curl_close($ch);
        //     return response()->json([
        //         'status' => 'exception',
        //         'message' => $error
        //     ], 500);
        // }
        if (curl_errno($ch)) {
            $error = curl_error($ch);

            DB::table('smart_meter_api_logs')->insert([
            'api_url'      => $url,
            'payload'      => $jsonData,
            'api_response' => $error,
            'created_at'   => now(),
            'updated_at'   => now(),
        ]);
            Log::error('Smart Meter API CURL Error', [
                'consumer_number' => $consumerNumber,
                'payload' => $payload,
                'error' => $error,
                'timestamp' => now()
            ]);

            curl_close($ch);

            return response()->json([
                'status' => 'exception',
                'message' => $error
            ], 500);
        }

        // Close the connection
        curl_close($ch);
        // Decode and return the JSON response
        $responseArray = json_decode($response, true);
        // dd($responseArray);
        if (!empty($responseArray['Status']) && strtolower($responseArray['Status']) == 'failed') {

            Log::error('Smart Meter API Returned FAILED Status', [
            'consumer_number' => $consumerNumber,
            'payload' => $payload,
            'api_response' => $responseArray,
            'timestamp' => now()
            ]);

            return response()->json([
                'status' => 'failed',
                'error' => $responseArray['Error'] ?? 'Unknown error',
                'consumerID' => $responseArray['ConsumerID'] ?? null,
            ], 400); // HTTP 400 Bad Request for failure
        }

        return response()->json([
            'status' => 'success',
            'data' => $responseArray,
        ]);

    }

    public function getSmartMeterComplaintStatus($hdticketid,$smoticketid){
        
        // $url = 'https://api.dgvclinfra.in/dgvcl-external-api/push-status-for-hd-ticket';
        $url = 'https://apitest.dgvclinfra.in/dgvcl-staging-external-api/push-status-for-hd-ticket';
       
        $payload = [
            "HDticketID" => $hdticketid ,
            "SMOticketID" => $smoticketid ,
        ];
        // dd($payload);
        
        // Encode payload to JSON
        $jsonData = json_encode($payload);

        // Initialize cURL
        $ch = curl_init();

        // Set cURL options
        curl_setopt_array($ch, [
            CURLOPT_URL => $url,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_POST => true,
            CURLOPT_POSTFIELDS => $jsonData,
            CURLOPT_HTTPHEADER => [
                "Content-Type: application/json",
                "Accept: application/json",
                "Content-Length: " . strlen($jsonData),
                "Authorization: Bearer " . $this->getToken(),
            ],
            CURLOPT_TIMEOUT => 30, // seconds
            CURLOPT_SSL_VERIFYHOST => 0,
            CURLOPT_SSL_VERIFYPEER => 0,
        ]);
        // Execute cURL request
        $response = curl_exec($ch);

        // dd($response);

        // Handle errors
        if (curl_errno($ch)) {
            $error = curl_error($ch);

            DB::table('smart_meter_api_logs')->insert([
            'api_url'      => $url,
            'payload'      => $jsonData,
            'api_response' => $error,
            'created_at'   => now(),
            'updated_at'   => now(),
        ]);

            Log::error('Smart Meter API CURL Error Get Status', [
                'payload' => $payload,
                'error' => $error,
                'timestamp' => now()
            ]);
            curl_close($ch);
            return response()->json([
                'status' => 'exception',
                'message' => $error
            ], 500);
        }

        

        // Close the connection
        curl_close($ch);

        // Decode and return the JSON response
        //dd($response);
       $responseArray = json_decode($response, true);

        // Handle both array and object response formats
        if (isset($responseArray[0]) && is_array($responseArray[0])) {
            $cleanData = $responseArray[0];
        } else {
            $cleanData = $responseArray;
        }

        // Return consistently formatted response
        return response()->json([
            'data' => $cleanData['data'] ?? null,
            'status' => $cleanData['status'] ?? 'failed',
            'description' => $cleanData['description'] ?? 'No description provided'
        ]);

    } 

    // ================================
    //  GENERATE & CACHE ACCESS TOKEN
    // ================================
    public function generateAccessToken()
    {
        $url = "https://api.dgvclinfra.in/dgvcl-external-api/get-access-token";

        $payload = [
            "username" => "styra_user",
            "password" => "Ajh#!ge^g!95L"
        ];

        $jsonData = json_encode($payload);

        $ch = curl_init();

        curl_setopt_array($ch, [
            CURLOPT_URL => $url,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_POST => true,
            CURLOPT_POSTFIELDS => $jsonData,
            CURLOPT_HTTPHEADER => [
                "Content-Type: application/json",
                "Accept: application/json",
                "Content-Length: " . strlen($jsonData),
            ],
            CURLOPT_SSL_VERIFYHOST => 0,
            CURLOPT_SSL_VERIFYPEER => 0,
        ]);

        $response = curl_exec($ch);

        if (curl_errno($ch)) {
            Log::error("Token API Error: " . curl_error($ch));
            curl_close($ch);
            return null;
        }

        curl_close($ch);

        $data = json_decode($response, true);

        if (!isset($data['data']['jwt'])) {
            Log::error("Invalid Token Response: " . $response);
            return null;
        }

        $token = $data['data']['jwt'];

        // Store token for 24 hours
        Cache::put('dgvcl_access_token', $token, now()->addHours(24));

        return $token;
    }

    // ================================
    //   GET TOKEN (AUTO REFRESH)
    // ================================
    public function getToken()
    {
        $token = Cache::get('dgvcl_access_token');

        if (!$token) {
            $token = $this->generateAccessToken();
        }

        return $token;
    }

    
}
