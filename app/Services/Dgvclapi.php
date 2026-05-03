<?php

namespace App\Services;

use App\Mail\ApiErrorAlert;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Http;
use Exception;
use DB;
use Carbon\Carbon;

class Dgvclapi
{
    // public static function dgvclConsumerDetailsApi($consumerNumber=null)
    // {
        
    //     // $url = 'http://das.dgvcl.in/consumerapi/cyfconsumerdetails/'.$consumerNumber;
    //     // $token = 'XXXXXXXXXXX';
        
    //     // // Prepare data
    //     // $postData = array(
    //     //     "consumer_number" => '12808224737, 03066006905',
    //     // );

    //     // // Convert to JSON
    //     // $jsonData = json_encode($postData);

    //     // // cURL Initialization
    //     // $ch = curl_init();
        
    //     // curl_setopt_array($ch, array(
    //     //     CURLOPT_URL => $url,
    //     //     CURLOPT_RETURNTRANSFER => true,
    //     //     CURLOPT_POST => true,
    //     //    // CURLOPT_POSTFIELDS => $jsonData,
    //     //     CURLOPT_HTTPHEADER => array(
    //     //         "Content-Type: application/json",
    //     //         //"Content-Length: " . strlen($jsonData)
    //     //     ),
    //     //     CURLOPT_FOLLOWLOCATION => true,
    //     //     CURLOPT_SSL_VERIFYHOST => 0,
    //     //     CURLOPT_SSL_VERIFYPEER => 0,
    //     // ));
    //     // // Execute cURL request
    //     // $output = curl_exec($ch);
    //     // if (curl_errno($ch)) {
    //     //     DB::table('crm_thirdparty_api_logs')->insert([
    //     //         'api_name' => 'consumerapi/cyfconsumerdetails',
    //     //         'api_request' => $consumerNumber,
    //     //         'api_response' => curl_error($ch),
    //     //         'status' => 1, 
    //     //         'api_mode' => 'Consumer Deatils',
    //     //     ]);
    //     //     $details = "Exception: ".curl_error($ch) ;
    //     //     Mail::to(['brijeshcyfuture10@gmail.com', 'adarsh.kasaudhan@cyfuture.com'])
    //     //     ->send(new ApiErrorAlert($details));
    //     //     echo 'Error: ' . curl_error($ch);
    //     // } else {
    //     //     return json_decode($output, true);
    //     // }

    //     // curl_close($ch);

    //     // // dd($output);

    //     // return json_decode($output, true);


    //     $staticResponse = [
    //         [
    //             "CONNECTION_TYPE" => "SERVICE",
    //             "LT_LOC_CODE" => "030",
    //             "SDO_CODE" => "352625",
    //             "CONS_NO" => "12808224737",
    //             "ADD1" => "NAVI NAGARI",
    //             "ADD2" => "SHERPURA BRH",
    //             "AMR_INDI" => "N",
    //             "BANK_GURANTEE" => "0",
    //             "BOOK" => "08",
    //             "CENCUS_CD" => "01574900",
    //             "CONNECTION_RELEASE_DATE" => "10-MAY-01",
    //             "CONS_AVERAGE_UNIT" => "890",
    //             "CONS_NAME" => "ADARSH KASAUDHAN",
    //             "CONS_CATEGORY" => "BILLING",
    //             "DISTRICT" => "NOIDA",
    //             "LAST_BILL_DATE" => "28-FEB-26",
    //             "LAST_BILL_TOTAL" => "12533.08",
    //             "LAST_PAID_AMT" => "8257.43",
    //             "LAST_PAID_DATE" => "2024-09-17",
    //             "LAST_TOTAL_AMT_DUE" => "25718.5",
    //             "FEEDER_NAME" => "11KV NOIDA",
    //             "METER_NO" => "DSMSCA0110199",
    //             "PHASE" => "S",
    //             "TARIFF" => "RGPR",
    //             "LATEST_BILL_LINK" => "",
    //             "UPDATE_DATE" => "2026-02-13",
    //             "VILLAGE" => "Sherpura",
    //             "TALUKA" => "Bharuch"
    //     ]
    // ];

    // return $staticResponse;
    // }

    public static function dgvclConsumerDetailsApi($consumerNumber = null)
{
    // dd($consumerNumber);
    $staticResponse = [
        [
            "CONNECTION_TYPE" => "SERVICE",
            "LT_LOC_CODE" => "030",
            "SDO_CODE" => "352625",
            "CONS_NO" => $consumerNumber,
            "ADD1" => "NOIDA NSEZ",
            "ADD2" => "CYVERSE",
            "CONNECTION_RELEASE_DATE" => "10-MAY-01",
            "CONS_NAME" => "ADARSH KASAUDHAN",
            "CONS_CATEGORY" => "BILLING",
            "DISTRICT" => "NOIDA",
            "FEEDER_NAME" => "11KV NOIDA",
            "METER_NO" => "DSMSCA0110199",
            "TARIFF" => "RGPR",
            "VILLAGE" => "Sherpura",
            "TALUKA" => "Bharuch"
        ]
    ];

    try {

        try {

        if (!empty($consumerNumber)) {

            //  Step 1: mapping table se mobile lo
            $mobile = DB::table('user_consumer_no_mapping')
                ->where('consumer_no', $consumerNumber)
                ->value('mobile_no');

            //  Step 2: user table se data lo
            if (!empty($mobile)) {

                $user = DB::table('user_registration_master')
                    ->where('mobile_no', $mobile)
                    ->first();

                if ($user && isset($staticResponse[0])) {

                    $staticResponse[0]['CONS_NAME'] = trim($user->f_name . ' ' . $user->l_name);
                    $staticResponse[0]['MOBILE_NO'] = $user->mobile_no;
                    $staticResponse[0]['EMAIL'] = $user->email;
                }
            }
        }

        } catch (\Exception $e) {
            \Log::error('Consumer API Error: ' . $e->getMessage());
        }

        // dd($staticResponse);
        return $staticResponse;
    } catch (\Exception $e) {
        \Log::error('Consumer API Error: ' . $e->getMessage());
        return $staticResponse;
    }
}

    public static function dgvclConsumerVerifyApi($consumerNumber=null)
    {
        // $url = 'http://das.dgvcl.in/consumerapi/cyfconsumerdetails/'.$consumerNumber;
        // $token = 'XXXXXXXXXXX';
        
        // // Prepare data
        // $postData = array(
        //     "consumer_number" => '12808224737, 03066006905',
        // );

        // // Convert to JSON
        // $jsonData = json_encode($postData);

        // // cURL Initialization
        // $ch = curl_init();
        
        // curl_setopt_array($ch, array(
        //     CURLOPT_URL => $url,
        //     CURLOPT_RETURNTRANSFER => true,
        //     CURLOPT_POST => true,
        //    // CURLOPT_POSTFIELDS => $jsonData,
        //    CURLOPT_HTTPHEADER => array(
        //        "Content-Type: application/json",
        //         //"Content-Length: " . strlen($jsonData)
        //    ),
        //     CURLOPT_FOLLOWLOCATION => true,
        //     CURLOPT_SSL_VERIFYHOST => 0,
        //     CURLOPT_SSL_VERIFYPEER => 0,
        // ));

        // // Execute cURL request
        // $output = curl_exec($ch);

        // // dd($output);
        
        // if (curl_errno($ch)) {
        //     DB::table('crm_thirdparty_api_logs')->insert([
        //         'api_name' => 'consumerapi/cyfconsumerdetails',
        //         'api_request' => $consumerNumber,
        //         'api_response' => curl_error($ch),
        //         'status' => 1, 
        //         'api_mode' => 'Consumer Verify',
        //     ]);
        //     $details = "Exception: ".curl_error($ch) ;
        //     Mail::to(['brijeshcyfuture10@gmail.com', 'adarsh.kasaudhan@cyfuture.com'])
        //     ->send(new ApiErrorAlert($details));
        //     echo 'Error: ' . curl_error($ch);
        // } else {
        //     return json_decode($output, true);
        // }

        // curl_close($ch);
       
        // return json_decode($output, true);
        $staticResponse = [
            [
                "CONNECTION_TYPE" => "SERVICE",
                "LT_LOC_CODE" => "030",
                "SDO_CODE" => "352625",
                "CONS_NO" => "12808224737",
                "ADD1" => "NAVI NAGARI",
                "ADD2" => "SHERPURA BRH",
                "AMR_INDI" => "N",
                "BANK_GURANTEE" => "0",
                "BOOK" => "08",
                "CENCUS_CD" => "01574900",
                "CONNECTION_RELEASE_DATE" => "10-MAY-01",
                "CONS_AVERAGE_UNIT" => "890",
                "CONS_NAME" => "ADARSH KASAUDHAN",
                "CONS_CATEGORY" => "BILLING",
                "DISTRICT" => "NOIDA",
                "LAST_BILL_DATE" => "28-FEB-26",
                "LAST_BILL_TOTAL" => "12533.08",
                "LAST_PAID_AMT" => "8257.43",
                "LAST_PAID_DATE" => "2024-09-17",
                "LAST_TOTAL_AMT_DUE" => "25718.5",
                "FEEDER_NAME" => "11KV NOIDA",
                "METER_NO" => "DSMSCA0110199",
                "PHASE" => "S",
                "TARIFF" => "RGPR",
                "LATEST_BILL_LINK" => "",
                "UPDATE_DATE" => "2026-02-13",
                "VILLAGE" => "Sherpura",
                "TALUKA" => "Bharuch"
        ]
    ];

    return $staticResponse;
    }
    public static function dgvclAreaOutageApi($consumerNumber)
    {

        //dd("test");
        $url = 'http://das.dgvcl.in/consumerapi/cyffeederoutage/'.$consumerNumber;
        // $token = 'XXXXXXXXXXX';
        
        // Prepare data
        $postData = array(
            //"consumer_number" => $consumerNumber'45641003484',
            "consumer_number" => $consumerNumber,
        );

        // Convert to JSON
        $jsonData = json_encode($postData);

        // cURL Initialization
        $ch = curl_init();
        
        curl_setopt_array($ch, array(
            CURLOPT_URL => $url,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_POST => true,
           // CURLOPT_POSTFIELDS => $jsonData,
            CURLOPT_HTTPHEADER => array(
                "Content-Type: application/json",
                //"Content-Length: " . strlen($jsonData)
            ),
            CURLOPT_FOLLOWLOCATION => true,
            CURLOPT_SSL_VERIFYHOST => 0,
            CURLOPT_SSL_VERIFYPEER => 0,
        ));

        // Execute cURL request
        $output = curl_exec($ch);
        
        if (curl_errno($ch)) {
            DB::table('crm_thirdparty_api_logs')->insert([
                'api_name' => 'consumerapi/cyffeederoutage',
                'api_request' => $consumerNumber,
                'api_response' => curl_error($ch),
                'status' => 1, 
                'api_mode' => 'Area Outage',
            ]);
            $details = "Exception: ".curl_error($ch) ;
            Mail::to(['brijeshcyfuture10@gmail.com', 'adarsh.kasaudhan@cyfuture.com'])
            ->send(new ApiErrorAlert($details));
            echo 'Error: ' . curl_error($ch);
        } else {
            return json_decode($output, true);
        }

        curl_close($ch);

        return json_decode($output, true);


        // curl_setopt_array($curl,
        // array(
        //   CURLOPT_URL =>'http://mapp.dgvcl.co.in/smart-meter-verify-psd-forecast-api.php',
        //   CURLOPT_RETURNTRANSFER =>true,
        //   CURLOPT_ENCODING =>'',
        //   CURLOPT_MAXREDIRS =>10,
        //   CURLOPT_TIMEOUT =>0,
        //   CURLOPT_FOLLOWLOCATION =>true,
        //   CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
        //   CURLOPT_CUSTOMREQUEST =>'POST',
        //   CURLOPT_POSTFIELDS =>
        // 'token=gpfR7HjGFksGLHpNEkpFcqdKe1UxdMiB&data=%7B%22consumer_no%22%3A%12808224737%22%7D',
        // ));
        // $response = curl_exec($curl);
        // return json_decode($response, true);
    }

    public static function BillingHistory($consumerNumber)
    {
        $url = 'http://das.dgvcl.in/consumerapi/cyfconsumerhistory/'.$consumerNumber;
        //$url = 'http://das.dgvcl.in/consumerapi/cyfconsumerhistory/14801046002';
        // $token = 'XXXXXXXXXXX';
        
        // Prepare data
        $postData = array(
            "consumer_number" => '45641003484',
        );

        // Convert to JSON
        $jsonData = json_encode($postData);

        // cURL Initialization
        $ch = curl_init();
        
        curl_setopt_array($ch, array(
            CURLOPT_URL => $url,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_POST => true,
           // CURLOPT_POSTFIELDS => $jsonData,
            CURLOPT_HTTPHEADER => array(
                "Content-Type: application/json",
                //"Content-Length: " . strlen($jsonData)
            ),
            CURLOPT_FOLLOWLOCATION => true,
            CURLOPT_SSL_VERIFYHOST => 0,
            CURLOPT_SSL_VERIFYPEER => 0,
        ));
        
        // Execute cURL request
        $output = curl_exec($ch);
        
        // $res1=json_decode($output);
        // dd($res1);
        // dd(json_decode($output, true));
        if (curl_errno($ch)) {
            DB::table('crm_thirdparty_api_logs')->insert([
                'api_name' => 'consumerapi/cyfconsumerhistory',
                'api_request' => $consumerNumber,
                'api_response' => curl_error($ch),
                'status' => 1, 
                'api_mode' => 'Billing History',
            ]);
            $details = "Exception: ".curl_error($ch) ;
            Mail::to(['brijeshcyfuture10@gmail.com', 'adarsh.kasaudhan@cyfuture.com'])
            ->send(new ApiErrorAlert($details));
            echo 'Error: ' . curl_error($ch);
        } else {
            return json_decode($output, true);
        }

        curl_close($ch);
        
        return json_decode($output, true);


        // curl_setopt_array($curl,
        // array(
        //   CURLOPT_URL =>'http://mapp.dgvcl.co.in/smart-meter-verify-psd-forecast-api.php',
        //   CURLOPT_RETURNTRANSFER =>true,
        //   CURLOPT_ENCODING =>'',
        //   CURLOPT_MAXREDIRS =>10,
        //   CURLOPT_TIMEOUT =>0,
        //   CURLOPT_FOLLOWLOCATION =>true,
        //   CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
        //   CURLOPT_CUSTOMREQUEST =>'POST',
        //   CURLOPT_POSTFIELDS =>
        // 'token=gpfR7HjGFksGLHpNEkpFcqdKe1UxdMiB&data=%7B%22consumer_no%22%3A%12808224737%22%7D',
        // ));
        // $response = curl_exec($curl);
        // return json_decode($response, true);
    }
    // public function getConsumerDetailbyMobile($mobile){

    //     // $url = 'http://das.dgvcl.in/consumerapi/cyfgetregisteredconsumer/'.$mobile;
    //     // // $token = 'XXXXXXXXXXX';
    //     // $postData = array(
    //     //     "MobileNo" => '9725132102',
    //     // );
    //     // // Convert to JSON
    //     // $jsonData = json_encode($postData);

    //     // // cURL Initialization
    //     // $ch = curl_init();
        
    //     // curl_setopt_array($ch, array(
    //     //     CURLOPT_URL => $url,
    //     //     CURLOPT_RETURNTRANSFER => true,
    //     //     //CURLOPT_POST => true,
    //     //    // CURLOPT_POSTFIELDS => $jsonData,
    //     //     // CURLOPT_HTTPHEADER => array(
    //     //     //     "Content-Type: application/json",
    //     //     //     //"Content-Length: " . strlen($jsonData)
    //     //     // ),
    //     //     CURLOPT_FOLLOWLOCATION => true,
    //     //     CURLOPT_SSL_VERIFYHOST => 0,
    //     //     CURLOPT_SSL_VERIFYPEER => 0,
    //     // ));
        
    //     // // Execute cURL request
    //     // $output = curl_exec($ch);
       
    //     // if (curl_errno($ch)) {
    //     //     DB::table('crm_thirdparty_api_logs')->insert([
    //     //         'api_name' => 'consumerapi/cyfgetregisteredconsumer',
    //     //         'api_request' => $mobile,
    //     //         'api_response' => curl_error($ch),
    //     //         'status' => 1, 
    //     //         'api_mode' => 'Consumer Detail by Mobile',
    //     //     ]);
    //     //     $details = "Exception: ".curl_error($ch) ;
    //     //     Mail::to(['brijeshcyfuture10@gmail.com', 'adarsh.kasaudhan@cyfuture.com'])
    //     //     ->send(new ApiErrorAlert($details));
    //     //     echo 'Error: ' . curl_error($ch);
    //     // } else {
    //     //     return json_decode($output, true);
    //     // }

    //     // curl_close($ch);
        
    //     // return json_decode($output, true);
    //     $staticResponse = [
    //     [
    //         "COCode" => 43,
    //         "DOCode" => 22,
    //         "SDOCode" => 128,
    //         "COName" => "SURAT CITY",
    //         "DOName" => "RANDER O&M",
    //         "SDOName" => "RANDER-T-2",
    //         "ConsumerNo" => "12804171019",
    //         "ConsumerName" => "Concord Restaurant  Banquet",
    //         "AddressOne" => "SH-160 RAJ HARMONY",
    //         "AddressTwo" => "NR SALAJ,HOMES J'BAD",
    //         "ConsumerType" => "LT",
    //         "TarrifCode" => "NRGP",
    //         "ConsumerLoad" => 31.5,
    //         "ConnReleaseDate" => "23-12-2019",
    //         "Phase" => "Three",
    //         "ConsumerStatus" => "Normal",
    //         "MobileNo" => "9305790345",
    //         "EmailId" => "concordrestaurant1440@gmail.com",
    //         "Category" => "Industrial/Commercial"
    //     ],
    // ];

    // return [
    //     "statusCode" => 200,
    //     "data" => $staticResponse
    // ];
    // }

    public function getConsumerDetailbyMobile($mobile)
{

 $mobileToConsumerMap = [
        "9305790345" => "12804171019",
        "8130102486" => "45246079538",
        "9999999999" => "42706001402",
        "8851347758" => "03066006905",
         // Add more mappings as needed
    ];

    $consumerNo = $mobileToConsumerMap[$mobile] ?? "00000000000";

    $staticResponse = [
        [
            "COCode" => 43,
            "DOCode" => 22,
            "SDOCode" => 128,
            "COName" => "SURAT CITY",
            "DOName" => "RANDER O&M",
            "SDOName" => "RANDER-T-2",
            "ConsumerNo" => $consumerNo,
            "ConsumerName" => "Concord Restaurant Banquet",
            "AddressOne" => "SH-160 RAJ HARMONY",
            "AddressTwo" => "NR SALAJ,HOMES J'BAD",
            "ConsumerType" => "LT",
            "TarrifCode" => "NRGP",
            "ConsumerLoad" => 31.5,
            "ConnReleaseDate" => "23-12-2019",
            "Phase" => "Three",
            "ConsumerStatus" => "Normal",
            "MobileNo" => "9305790345",
            "EmailId" => "concordrestaurant1440@gmail.com",
            "Category" => "Industrial/Commercial"
        ],
    ];

    try {

        if (!empty($mobile)) {

            $user = DB::table('user_registration_master')
                ->where('mobile_no', $mobile)
                ->first();

            if ($user && isset($staticResponse[0])) {

                //  Correct field mapping (IMPORTANT FIX)
                $staticResponse[0]['ConsumerName'] = trim($user->f_name . ' ' . $user->l_name);
                $staticResponse[0]['MobileNo'] = $user->mobile_no;
                $staticResponse[0]['EmailId'] = $user->email;
            }
        }

    } catch (\Exception $e) {
        \Log::error('Consumer API Error: ' . $e->getMessage());
    }

    return [
        "statusCode" => 200,
        "data" => $staticResponse
    ];
}

    public function getConsumerRecodingCall($mobile)
{
    $url = 'http://49.50.73.170/cyserve/crm_api.php?mobile_no=' . $mobile;

    // dd("hii");

    try {
        $response = Http::timeout(100)->get($url);

        // dd([
        //     'url' => $url,
        //     'status' => $response->status(),
        //     'body' => $response->body(),
        // ]);

        if ($response->successful()) {

            $data = $response->json();

            return collect($data['data'] ?? [])
                ->map(function ($item) {
                    // filename get
                    $filename = basename($item['location']);
                    // proxy route use (IMPORTANT)
                    $item['location'] = url('proxy-audio/' . $filename);
                    return $item;
                })
                ->sortByDesc('start_time')
                ->values()
                ->toArray();
        }

    } catch (\Exception $e) {
        // dd([
        //     'url' => $url,
        //     'error' => $e->getMessage()
        // ]);
        return []; // fail safe
    }

    return [];
}

public function getConsumerRecodingCallForSentimentAnalysis($page = 1, $from_date = null, $to_date = null)
{
    $url = 'http://49.50.73.170/cyserve/call_recording_api.php';

    try {

        $params = [
            'page' => $page
        ];

        // Convert Y-m-d → d/m/Y (API expects this)
        if ($from_date && $to_date) {
            $params['from_date'] = \Carbon\Carbon::parse($from_date)->format('d/m/Y');
            $params['to_date']   = \Carbon\Carbon::parse($to_date)->format('d/m/Y');
        }

        $response = Http::timeout(100)->get($url, $params);

        if ($response->successful()) {

            $data = $response->json();

            //  Handle API error response
            if (isset($data['error']) && $data['error'] == true) {
                return [
                    'data' => [],
                    'current_page' => 1,
                    'last_page' => 1,
                    'total' => 0,
                    'per_page' => 10,
                    'error' => $data['message']
                ];
            }

            $records = collect($data['data'] ?? [])
                ->map(function ($item) {
                    $filename = basename($item['location'] ?? '');
                    $item['location'] = $filename 
                        ? url('proxy-audio/' . $filename) 
                        : null;
                    return $item;
                })
                ->sortByDesc('start_time')
                ->values();

            return [
                'data' => $records,
                'current_page' => $data['current_page'] ?? $page,
                'last_page' => $data['total_pages'] ?? 1,
                'total' => $data['total_records'] ?? 0,
                'per_page' => $data['per_page'] ?? 10,
                'error' => null
            ];
        }

    } catch (\Exception $e) {
        return [
            'data' => [],
            'current_page' => $page,
            'last_page' => 1,
            'total' => 0,
            'per_page' => 10,
            'error' => $e->getMessage()
        ];
    }

    return [
        'data' => [],
        'current_page' => $page,
        'last_page' => 1,
        'total' => 0,
        'per_page' => 10,
        'error' => 'Unknown error'
    ];
}
    public static function fetchAllFeederOutage()
    {
        $url = 'http://das.dgvcl.in/consumerapi/cyfgetalloutagelist/';
        $ch = curl_init();
        curl_setopt_array($ch, array(
            CURLOPT_URL => $url,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_FOLLOWLOCATION => true,
            CURLOPT_SSL_VERIFYHOST => 0,
            CURLOPT_SSL_VERIFYPEER => 0,
        ));
    
        $output = curl_exec($ch);
    
        if (curl_errno($ch)) {
            echo 'Error: ' . curl_error($ch);
            curl_close($ch);
            return null;
        }
    
        curl_close($ch);
    
        $response = json_decode($output, true);
        if ($response && $response['data'] !=null) {
            return $response['data']; 
        } else {
            //dd("response is",$response['status_message']);
            echo 'API Error: ' . $response['status_message'];
            return null;
        }
    }

    // Smart Meter...
   public static function SmartMeterGetComplainFromConsumerNoApi($consumerNo)
{
    $url = 'https://dgvclmdmtestsoa.dgvclinfra.in:7007/GetConsumerMeterStatusToMDMS/GetConsumerStatusRestService/api/v1/GetConsumerStatus';
        $ch = curl_init();
        curl_setopt_array($ch, array(
            CURLOPT_URL => $url,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_FOLLOWLOCATION => true,
            CURLOPT_SSL_VERIFYHOST => 0,
            CURLOPT_SSL_VERIFYPEER => 0,
        ));
    
        $output = curl_exec($ch);
    
        if (curl_errno($ch)) {
            echo 'Error: ' . curl_error($ch);
            curl_close($ch);
            return null;
        }
    
        curl_close($ch);
    
        $response = json_decode($output, true);
    
        // dd("response is",$response);
    
        if ($response && $response['data'] !=null) {
            return $response['data']; 
        } else {
            echo 'API Error: ' .$response['status_message'];
            return null;
        }
    $url = env('DGVCL_API_URL', 'http://117.239.210.221/smart-meter-get-complain-api.php');
    $token = env('DGVCL_API_TOKEN','123456789');

    if (empty($consumerNo)) {
        echo "Consumer number is required.";
        return null;
    }

    $postData = http_build_query([
        'token' => $token,
        'data' => json_encode(['consumer_no' => $consumerNo]),
    ]);

    $ch = curl_init();

    curl_setopt_array($ch, [
        CURLOPT_URL => $url,
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_POST => true,
        CURLOPT_POSTFIELDS => $postData,
        CURLOPT_FOLLOWLOCATION => true,
        CURLOPT_SSL_VERIFYHOST => 0,
        CURLOPT_SSL_VERIFYPEER => 0,
        CURLOPT_HTTPHEADER => [
            'Content-Type: application/x-www-form-urlencoded',
            'Content-Length: ' . strlen($postData),
        ],
    ]);

    $output = curl_exec($ch);

    if (curl_errno($ch)) {
        echo 'Error: ' . curl_error($ch);
        curl_close($ch);
        return null;
    }

    curl_close($ch);

    $response = json_decode($output, true);

    if ($response && isset($response['data'])) {
        return $response['data'];
    } else {
        echo 'API Error: ' . $response['status_message'];
        return null;
    }
}

  public static function smartMeterStatus()
  {
     $url = 'https://dgvclmdmtestsoa.dgvclinfra.in:7007/GetConsumerMeterStatusToMDMS/GetConsumerStatusRestService/api/v1/GetConsumerStatus';

        // $username = 'Intellismart_acc';
        // $password = 'Web$oaAccQ@';

        $postData = [
            "Discom"     => "DGVCL",
            "ConsumerID" => "06200029014",
            "Operation"  => "GetConsumerMeterStatus"
        ];

        $jsonData = json_encode($postData);

        // Initialize cURL
        $ch = curl_init();

        curl_setopt_array($ch, [
            CURLOPT_URL            => $url,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_POST           => true,
            CURLOPT_POSTFIELDS     => $jsonData,
            CURLOPT_HTTPHEADER     => [
                "Content-Type: application/json",
                "Content-Length: " . strlen($jsonData)
            ],
            // CURLOPT_USERPWD        => $username . ":" . $password, // Basic Auth
            CURLOPT_SSL_VERIFYHOST => 0,
            CURLOPT_SSL_VERIFYPEER => 0,
        ]);

        // Execute cURL request
        $output = curl_exec($ch);
        // dd($output);

        if (curl_errno($ch)) {
            $error = 'Error: ' . curl_error($ch);
            curl_close($ch);
            return ['status' => false, 'error' => $error];
        }

        curl_close($ch);

        // Convert response to array
        return [
            'status' => true,
            'data'   => json_decode($output, true)
        ];
  }

 public static function BillViewApi($consumerNumber)
    {
        $url = "http://das.dgvcl.in/consumerapi/billhistory/" . $consumerNumber;

        $ch = curl_init();

        curl_setopt_array($ch, [
            CURLOPT_URL            => $url,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_FOLLOWLOCATION => true,
            CURLOPT_TIMEOUT        => 20,
            CURLOPT_CONNECTTIMEOUT => 10,
        ]);

        $output = curl_exec($ch);

        // dd($output);

        // cURL error
        if (curl_errno($ch)) {
            $error = curl_error($ch);
            curl_close($ch);
            return [
                "status"  => false,
                "message" => "cURL Error: $error",
                "data"    => null
            ];
        }

        curl_close($ch);

        // JSON decode
        $response = json_decode($output, true);
        // dd($response);

        // Invalid or empty response
        if (!is_array($response)) {
            return [
                "status"  => false,
                "message" => "Invalid JSON response",
                "data"    => null
            ];
        }

        // Check API status
        if (
            isset($response['status']) &&$response['status'] == 99 &&isset($response['data']) &&!empty($response['data'])) 
            {
            return [
                "status"  => true,
                "message" => "success",
                "data"    => $response['data']
            ];
        }

        // API responded with error
        return [
            "status"  => false,
            "message" => $response['status_message'] ?? "Unknown API error",
            "data"    => null
        ];
    }

   public function getCsatData($page = 1, $from_date = null, $to_date = null)
{
    $url = 'http://49.50.73.170/cyserve/csat_api.php';

    try {

        $params = [
            'page' => $page
        ];

        //  Add filter (convert format)
        if ($from_date && $to_date) {
            $params['from_date'] = \Carbon\Carbon::parse($from_date)->format('d/m/Y');
            $params['to_date']   = \Carbon\Carbon::parse($to_date)->format('d/m/Y');
        }

        $response = Http::timeout(10)
            ->retry(3, 200)
            ->get($url, $params);

        if ($response->successful()) {

            $data = $response->json();

            //  Handle API error
            if (isset($data['error']) && $data['error'] == true) {
                return [
                    'error' => true,
                    'message' => $data['message']
                ];
            }

            return $data;
        }

        return [
            'error' => true,
            'message' => 'API not responding properly',
        ];

    } catch (\Exception $e) {
        return [
            'error' => true,
            'message' => $e->getMessage()
        ];
    }
}
public function getAHTData($page = 1, $from_date = null, $to_date = null)
{
    $url = 'http://49.50.73.170/cyserve/apr_api.php';

    try {

        $params = [
            'page' => $page
        ];

        // ✅ Convert Y-m-d → d/m/Y
        if ($from_date && $to_date) {
            $params['from_date'] = \Carbon\Carbon::parse($from_date)->format('d/m/Y');
            $params['to_date']   = \Carbon\Carbon::parse($to_date)->format('d/m/Y');
        }

        $response = Http::timeout(10)
            ->retry(3, 200)
            ->get($url, $params);

        if ($response->successful()) {

            $data = $response->json();

            // API error handle
            if (isset($data['error']) && $data['error'] == true) {
                return [
                    'error' => true,
                    'message' => $data['message']
                ];
            }

            return $data;
        }

        return [
            'error' => true,
            'message' => 'API not responding properly',
        ];

    } catch (\Exception $e) {
        return [
            'error' => true,
            'message' => $e->getMessage()
        ];
    }
}

public function callsAnsweredAbandonedApi($page = 1, $from_date = null, $to_date = null)
{
    $url = 'http://49.50.73.170/cyserve/calls_answered_abandoned_api.php';

    try {

        $params = [
            'page' => $page
        ];

        //  Convert Y-m-d → d/m/Y
        if ($from_date && $to_date) {
            $params['from_date'] = \Carbon\Carbon::parse($from_date)->format('d/m/Y');
            $params['to_date']   = \Carbon\Carbon::parse($to_date)->format('d/m/Y');
        }

        $response = Http::timeout(10)
            ->retry(3, 200)
            ->get($url, $params);

        if ($response->successful()) {

            $data = $response->json();

            if (isset($data['error']) && $data['error'] == true) {
                return [
                    'error' => true,
                    'message' => $data['message']
                ];
            }

            return $data;
        }

        return [
            'error' => true,
            'message' => 'API not responding properly',
        ];

    } catch (\Exception $e) {
        return [
            'error' => true,
            'message' => $e->getMessage()
        ];
    }
}

public function getCampaignList($page = 1)
{
    $url = 'http://49.50.73.170/cyserve/campaign_list_api.php';

    try {

        $response = Http::timeout(10)
            ->retry(3, 200)
            ->get($url, [
                'page' => $page
            ]);

        if ($response->successful()) {

            $data = $response->json();

            // Safety check
            if (!is_array($data) || !isset($data['data'])) {
                return [
                    'error' => true,
                    'message' => 'Invalid API response'
                ];
            }

            return [
                'data' => $data['data'] ?? [],
                'current_page' => $data['current_page'] ?? $page,
                'total_pages' => $data['total_pages'] ?? 1,
                'total_records' => $data['total_records'] ?? 0,
                'per_page' => $data['per_page'] ?? 10,
                'error' => null
            ];
        }

        return [
            'error' => true,
            'message' => 'API not responding properly'
        ];

    } catch (\Exception $e) {
        return [
            'error' => true,
            'message' => $e->getMessage()
        ];
    }
}
public function getCallVolume($from_date = null, $to_date = null)
{
    $url = 'http://49.50.73.170/cyserve/actual_call_count_api.php';

    try {
        $params = [];

        // Convert Y-m-d → d/m/Y
        if ($from_date && $to_date) {
            $params['from_date'] = \Carbon\Carbon::parse($from_date)->format('d/m/Y');
            $params['to_date']   = \Carbon\Carbon::parse($to_date)->format('d/m/Y');
        }

        $response = Http::timeout(10)
            ->retry(3, 200)
            ->get($url, $params);

        if ($response->successful()) {

            $data = $response->json();

            if (!is_array($data) || !isset($data['total_calls'])) {
                return [
                    'error' => true,
                    'message' => 'Invalid API response'
                ];
            }

            return [
                'error' => false,
                'total_calls' => $data['total_calls'],
                'from_date' => $data['from_date'] ?? null,
                'to_date' => $data['to_date'] ?? null
            ];
        }

        return [
            'error' => true,
            'message' => 'API not responding properly'
        ];

    } catch (\Exception $e) {
        return [
            'error' => true,
            'message' => $e->getMessage()
        ];
    }
}
}
