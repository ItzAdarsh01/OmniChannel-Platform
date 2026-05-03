<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Mail\ComplaintRegisterMail;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log;
use App\Services\Dgvclapi;
use App\Services\SmsService;
use Illuminate\Support\Facades\Http;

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
            return 'Not Found';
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
        $message = 'Dear PARVATIBEN PRAVIN CHAUDHARI, Your complaint CMP20255395369 is now resolved. - DGVCL';
        $mobile = 9305790345;
        return SmsService::sendAclgatewaySms($mobile, $message);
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

        dd($response);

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
    
    //Complaint post
    public function getSmartMeterComplaintRaised(){
        
        $url = 'https://apitest.dgvclinfra.in/dgvcl-staging-external-api/push-hd-ticket';
       
        $payload = [
            "HDticketID"           => "DGVcl123410",
            "HDTicketDate"         => "2023-12-26 17:33:09",
            "HDTicketType"         => "Non-Communicating Meters",
            "HDTicketDescription"  => "Meter is not communicating testing",
            "ConsumerID"           => "13010096410",
            "Meter_No"             => "GP202002",
            "Complaint_raised_by"  => "Padma",
            "Raised_by_mobile_No"  => 9987878878,
            "complaint_no"  =>  "CMP20255879417",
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
                "Content-Length: " . strlen($jsonData)
            ],
            CURLOPT_TIMEOUT => 30, // seconds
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
        
        $url = 'https://apitest.dgvclinfra.in/dgvcl-staging-external-api/push-status-for-hd-ticket';
       
        $payload = [
            "HDticketID" => "DGVcl123410",
            "SMOticketID" => 18694,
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
                "Content-Length: " . strlen($jsonData)
            ],
            CURLOPT_TIMEOUT => 30, // seconds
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
}

