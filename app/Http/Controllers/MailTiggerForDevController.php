<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Mail\ComplaintRegisterMail;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log;
use App\Services\Dgvclapi;
use App\Services\SmsService;
use App\Services\SmartMeterApiService;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\DB;
class MailTiggerForDevController extends Controller
{
    public function index(){

        return view('api-text');
    }
    public function apiTest(Request $request){
        $consumerNumber = $request->input('consumer_number');
        $apiType = $request->input('apiType');

        if ($apiType=='cdc' && $consumerNumber) {
            $data = Dgvclapi::dgvclConsumerDetailsApi($consumerNumber);
        }elseif($apiType=='cdcm' && $consumerNumber){
            $funcall = new Dgvclapi();
            $data = $funcall->getConsumerDetailbyMobile($consumerNumber);
        }elseif($apiType=='cdcb' && $consumerNumber){
            $data = Dgvclapi::BillingHistory($consumerNumber);
           // dd($data);
        }elseif($apiType=='cdco' && $consumerNumber){
            $data = Dgvclapi::dgvclAreaOutageApi($consumerNumber);
        }elseif($apiType=='crbym' && $consumerNumber){
            $funcall = new Dgvclapi();
            $data = $funcall->getConsumerRecodingCall($consumerNumber);
        }else{
            $data ='';
        }
        
        if ($data !='') {
            return $data;
        } else {
            return 'Not FoundAA';
        }
    }
    public function sendComplaintMailForTest($complaintId ='12345')
    {
        // Fetch complaint details from database
        $complaintMailData = [
            'id' => $complaintId,
            'customer_name' => 'Brijesh Sharma',
            'category' => 'Voltage Related',
            'subcategory' => 'Voltage High',
            'status' => 'Resolved',
            'remarks' => 'Issue has been resolved successfully'
        ];
        // Send email
        Mail::to('brijeshcyfuture10@gmail.com')->send(new ComplaintRegisterMail($complaintMailData));
        Log::info('Complaint email sent successfully! with Complaint ID: '.$complaintId);

        return "Complaint email sent successfully!";
    }
    public function getConsumerDetailsApi(){
        return Dgvclapi::dgvclConsumerDetailsApi('45953014511');
    }
    public function getdgvcl(){
        return Dgvclapi::dgvclConsumerDetailsApi();
    }
    public function getAreaOutageDgvcl(){
        return Dgvclapi::dgvclAreaOutageApi();
    }
    public function getBillingHistory(){
        return Dgvclapi::BillingHistory('12808224737');
    }

    public function smsSend(){
        $message = 'Dear Gaurav, Your complaint is successfully registered with us. Your complaint number is CMP20255395369 Thank You - DGVCL';
        //$message = 'Dear PARVATIBEN PRAVIN CHAUDHARI, Your complaint CMP20255395369 is now resolved. - DGVCL';
        $mobile_no = 7778075841;
        $templateId = '1207174297700520062';
        $mesageText = 'New Complaint';
        $complaintNo = 'TEXT2025789876';
        return SmsService::sendAclgatewaySms($mobile_no, $message, $mesageText, $complaintNo, $templateId);
    }

    public function smsSend2(){
        $message = 'Dear ADARSH, Your complaint is successfully registered with us. Your complaint number is CMP20255395369. Thank You - DGVCL';
        $mobile = 9305790345;
        // $response = SmsService::sendPinnacleSms($mobile, $message);
        // dd($response); 
        return SmsService::sendPinnacleSms($mobile, $message,null,null,'1207174297700520062');
    }

    public function SmartMeterGetComplainFromConsumerNo()
    {
        return Dgvclapi::SmartMeterGetComplainFromConsumerNoApi('12345678912');

    }

   public function getSmartMeterStatus()
    {
        // Sample request payload
        $payload = [
            "Discom"     => "DGVCL",
            "ConsumerID" => "06200029014",
            "Operation"  => "GetConsumerMeterStatus"
        ];

        // External API URL
        $url = "https://dgvclmdmtestsoa.dgvclinfra.in:7007/GetConsumerMeterStatusToMDMS/GetConsumerStatusRestService/api/v1/GetConsumerStatus";
        // Laravel HTTP client se POST request
        $response = Http::withoutVerifying() 
                        ->timeout(30) 
                        ->post($url, $payload);

        // dd($response);

        // Response return
        return response()->json($response->json());
    }
    public function getSmartMeterData(Request $request){
        $consumerNumber = $request->input('consumer_number');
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

    public function getSmartMeterDataProduction(Request $request){
         
        $consumerNumber = $request->input('consumer_number');
        $url = 'https://osb.dgvclinfra.in/GetConsumerMeterStatusToMDMS/GetConsumerStatusRestService/api/v1/GetConsumerStatus';
        $username = 'Intellismart_acc';
        $password = 'Intelliprd@cc#1234';

        $payload = [
            "Discom" => "DGVCL",
            // "ConsumerID" => $consumerNumber??"06203267023",     
            "ConsumerID" => $consumerNumber,   
            // "ConsumerID" =>"06203267023",     
            "Operation" => "GetConsumerMeterStatus"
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
            CURLOPT_USERPWD => "$username:$password", // Basic Auth
            CURLOPT_HTTPHEADER => [
                "Content-Type: application/json",
                "Accept: application/json",
                "Content-Length: " . strlen($jsonData)
            ],
            CURLOPT_TIMEOUT => 45   , // seconds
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
                'error' => $responseArray['Error'] ?? '',
                'consumerID' => $responseArray['ConsumerID'] ?? null,
            ], 400); // HTTP 400 Bad Request for failure
        }

        return response()->json([
            'status' => 'success',
            'data' => $responseArray,
        ]);

    }
    
    //Complaint post
    public function getSmartMeterComplaintRaised(){
        
        $url = 'https://api.dgvclinfra.in/dgvcl-external-api/push-hd-ticket';
       
        // $payload = [
        //     "HDticketID"           => "DGVcl123412",
        //     "HDTicketDate"         => "2023-12-26 17:33:09",
        //     "HDTicketType"         => "Non-Communicating Meters",
        //     "HDTicketDescription"  => "Meter is not communicating testing",
        //     "ConsumerID"           => "13010096410",
        //     "Meter_No"             => "GP202002",
        //     "Complaint_raised_by"  => "Padma",
        //     "Raised_by_mobile_No"  => 9987878878,
        //     "complaint_no"  =>  "CMP20255879417",
        // ];
        
        $payload = [
            "HDticketID"           => "DGVcl20254498049",
            "HDTicketDate"         => "2025-12-17 11:12:00",
            "HDTicketType"         => "Smart Meter Bill Related",
            "HDTicketDescription"  => "test complaint for smart meter",
            "ConsumerID"           => "12808224737",
            "Meter_No"             => "DSMSSU0130605",
            "Complaint_raised_by"  => "Admin",
            "Raised_by_mobile_No"  => 9987878878,
            "complaint_no"  =>  "CMP20254498049",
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
            CURLOPT_HTTPHEADER => [
                "Content-Type: application/json",
                "Accept: application/json",
                "Content-Length: " . strlen($jsonData),
                "Authorization: Bearer " . $this->getToken(),
                ],
            CURLOPT_TIMEOUT => 45, // seconds
            CURLOPT_SSL_VERIFYHOST => 0,
            CURLOPT_SSL_VERIFYPEER => 0,
        ]);

        // $token = $this->getToken();
        // dd($token);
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
        if (isset($responseArray[0])) {
            $cleanData = $responseArray[0];
        } else {
            $cleanData = $responseArray;
        }
        return response()->json([
            'data' => $cleanData['data'] ?? null,
            'status' => $cleanData['status'] ?? null,
            'description' => $cleanData['description'] ?? null,
        ]);
    } 

    
    public function getSmartMeterComplaintStatus(){
        
    //    $url = 'https://api.dgvclinfra.in/dgvcl-external-api/push-status-for-hd-ticket';
       $url = 'https://apitest.dgvclinfra.in/dgvcl-staging-external-api/push-status-for-hd-ticket';
        $payload = [
            "HDticketID" => "DGVcl20255122860",
            "SMOticketID" => 9851526,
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
            CURLOPT_HTTPHEADER => [
                "Content-Type: application/json",
                "Accept: application/json",
                "Content-Length: " . strlen($jsonData),
                "Authorization: Bearer " . $this->getToken(),            
            ],
            CURLOPT_TIMEOUT => 45, // seconds
            CURLOPT_SSL_VERIFYHOST => 0,
            CURLOPT_SSL_VERIFYPEER => 0,
        ]);
        // Execute cURL request
        $response = curl_exec($ch);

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

    public function storeIp(Request $request)
    {
        $request->validate([
            'ip' => 'required|ip',
        ]);

        // Store IP in session
        session(['client_ip' => $request->ip]);

        return response()->json([
            'message' => 'Client IP stored in session',
            'ip' => $request->ip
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
        Cache::put('smart_meter_access_token', $token, now()->addHours(24));
        // Cache::put('dgvcl_access_token', $token, now()->addSeconds(30));

        return $token;
    }

    // ================================
    //   GET TOKEN (AUTO REFRESH)
    // ================================
    public function getToken()
    {
        $token = Cache::get('smart_meter_access_token');

        if (!$token) {
            $token = $this->generateAccessToken();
        }

        return $token;
    }


    
}

