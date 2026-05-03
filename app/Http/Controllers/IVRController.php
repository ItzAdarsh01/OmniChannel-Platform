<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Location_master; 
use App\Models\FrtAreaDetail;
use App\Models\Module;
use App\Models\Userpermission;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log;
use App\Services\Dgvclapi;
use App\Services\SmsService;
use Auth, DB;

class IVRController extends Controller
{
    public function getConsumerBillingData($mobile){

        if(!empty($mobile)){
            $dgvclapi = new Dgvclapi();
            $lookupConsumerNo = $dgvclapi->getConsumerDetailbyMobile($mobile);
        }
        $data = new \stdClass;
        if($lookupConsumerNo['errorcode'] ==99){
            $consumerNo =$lookupConsumerNo['data'][0]['ConsumerNo'];
            //$customerDetails = Dgvclapi::dgvclConsumerDetailsApi($consumerNo);
            $billinghistorys = Dgvclapi::BillingHistory($consumerNo);
            $dgvclAreaOutageApi = Dgvclapi::dgvclAreaOutageApi($consumerNo);
            
            //$data->consumerDetail = $customerDetails??'';
            $data->billinghistory = $billinghistorys??'';
            $data->dgvclAreaOutageApi = $dgvclAreaOutageApi;
            $data->success = true;
        }else{
           // $data->consumerDetail = $customerDetails??'';
            $data->message = $lookupConsumerNo['messages'];
            $data->data = $lookupConsumerNo['data'];
            $data->success = false;
            $data->errorcode =$lookupConsumerNo['errorcode'];
        }

        return response()->json($data);
    }
}