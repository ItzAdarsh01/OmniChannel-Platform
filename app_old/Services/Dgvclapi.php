<?php

namespace App\Services;

use App\Mail\ApiErrorAlert;
use Illuminate\Support\Facades\Mail;
use Exception;

class Dgvclapi
{
    public static function dgvclConsumerDetailsApi($consumerNumber=null)
    {
        

        $url = 'http://das.dgvcl.in/consumerapi/cyfconsumerdetails/'.$consumerNumber;
        $token = 'XXXXXXXXXXX';
        
        // Prepare data
        $postData = array(
            "consumer_number" => '12808224737, 03066006905',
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
        //$otuput=null;
        if (curl_errno($ch)) {
            echo 'Error: ' . curl_error($ch);
        } else {
            return json_decode($output, true);
        }

        curl_close($ch);

        return json_decode($output, true);
    }
    public static function dgvclConsumerVerifyApi($consumerNumber=null)
    {
        $url = 'http://das.dgvcl.in/consumerapi/cyfconsumerdetails/'.$consumerNumber;
        $token = 'XXXXXXXXXXX';
        
        // Prepare data
        $postData = array(
            "consumer_number" => '12808224737, 03066006905',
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
            echo 'Error: ' . curl_error($ch);
        } else {
            return json_decode($output, true);
        }

        curl_close($ch);
       
        return json_decode($output, true);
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

        // dd("test");
        $url = 'http://das.dgvcl.in/consumerapi/cyfconsumerhistory/'.$consumerNumber;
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
        
        if (curl_errno($ch)) {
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
    public function getConsumerDetailbyMobile($mobile){


        $url = 'http://das.dgvcl.in/consumerapi/cyfgetregisteredconsumer/'.$mobile;
        // $token = 'XXXXXXXXXXX';
        $postData = array(
            "MobileNo" => '9725132102',
        );
        // Convert to JSON
        $jsonData = json_encode($postData);

        // cURL Initialization
        $ch = curl_init();
        
        curl_setopt_array($ch, array(
            CURLOPT_URL => $url,
            CURLOPT_RETURNTRANSFER => true,
            //CURLOPT_POST => true,
           // CURLOPT_POSTFIELDS => $jsonData,
            // CURLOPT_HTTPHEADER => array(
            //     "Content-Type: application/json",
            //     //"Content-Length: " . strlen($jsonData)
            // ),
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

    public function getConsumerRecodingCall($mobile){
        
        $url = 'http://10.0.64.250/vicidial/crm_api.php?mobile_no='.$mobile;
        // $token = 'XXXXXXXXXXX';
        
        $postData = array(
            "MobileNo" => '9725132102',
        );
        // Convert to JSON
        $jsonData = json_encode($postData);

        // cURL Initialization
        $ch = curl_init();
        
        curl_setopt_array($ch, array(
            CURLOPT_URL => $url,
            CURLOPT_RETURNTRANSFER => true,
            //CURLOPT_POST => true,
           // CURLOPT_POSTFIELDS => $jsonData,
            // CURLOPT_HTTPHEADER => array(
            //     "Content-Type: application/json",
            //     //"Content-Length: " . strlen($jsonData)
            // ),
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
    
        // dd("response is",$response);
    
        if ($response && $response['data'] !=null) {
            return $response['data']; 
        } else {
            echo 'API Error: ' .$response['status_message'];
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
        dd($output);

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

}
