<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\ComplaintMaster;
use Carbon\Carbon;
use App\Models\Category;
use App\Models\UserRegistrationMaster;
use App\Models\ComplaintHistory;
use App\Models\Location_master;
use App\Models\ComplaintPriority;
use App\Models\UserExtended;
use App\Models\User;
use App\Models\Module;
use App\Models\Userpermission;
use App\Models\ComplaintAssigned;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\File;
use App\Models\VipNotoConsumer;
use App\Mail\ComplaintRegisterMail;
use App\Mail\AssignedDGVCLUserMail;
use App\Mail\ComplaintResolvedMail;
use App\Mail\ComplaintAssignmentConsumerMail;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log;
use App\Services\Dgvclapi;
use App\Services\SmsService;
use App\Models\Faq;
use Illuminate\Support\Str;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\ComplaintsReportExport;
use App\Services\ComplaintFilterService;
use DB;
use Auth;
use DateTime;
use App\Services\SmartMeterApiService;
use Illuminate\Support\Facades\URL;
use App\Mail\ComplaintFeedbackMail;
use App\Exports\VipConsumerTemplateExport;
use App\Imports\VipConsumerImport;




class ComplaintController extends Controller
{
    public function index(Request $request)
    {
        //dd($number);

        $id = Auth::user()->id;
        $role_id = User::where('id', $id)->pluck('role_id')->first();
        
        $moduleid = Module::where('module_name', 'complaint register')->first()->id ?? null;
        $userPermission = Userpermission::where('user_id', $id)->where('module_id', $moduleid)->first();
        $priorities = ComplaintPriority::all();
        $complaint_source=1;
        if($request==null)
        {
            return view('complaint.index',compact('role_id','complaint_source','userPermission','priorities'));
        }
        if($request->number !='' || $request->number !=null){
            $mob=$request->number;
        }else{
            $mob=$request->id;
        }
        //dd($mob);
        //getting user details
        $consumer =UserRegistrationMaster::where('mobile_no',$mob)->get();
        //checking the number is vvip or notorious
        $nocheck= VipNotoConsumer::where('mobile_no',$mob)->get();
        $numbertype=$nocheck->pluck('type')->first();
       // dd($consumer);
        if(!$consumer->isEmpty() && $numbertype !=''){
            $consumer_complaints= ComplaintMaster::where('mobile_no',$mob)
                                //->orWhere('complain_no', $someValue)
                               // ->orWhere('consumer_no', $anotherValue)
                                ->get();
        }else{
            $consumer_complaints= [];
        }
       //dd($consumer_complaints);
        $payment_history="";
        //getting consumption history
        $consumption_history="";
        //FAQ
        $twoDaysAgo = date('Y-m-d H:i:s', strtotime('-2 days'));
        $faqs= Faq::where('updated_at', '>=',$twoDaysAgo)->orderBy('updated_at','desc')->get();
        $userid=Auth::user()->id;
        $moduleid = Module::where('module_name', 'faqs')->first()->id ?? null;

        return view('complaint.index',compact('faqs','userid','moduleid','consumer',
                    'consumer_complaints','payment_history','consumption_history',
                    'role_id','complaint_source','userPermission','numbertype','priorities'));
    }
    
    // public function getLastComplaintList(Request $request){
       
    //         $mobile = '';
    //         $complaintNum = '';
    //         $consumerNumber = '';
    //         $consumer_complaints='';
    //         $getConsumerNo = '';
    //         $firstThree = substr($request->inputnumber, 0, 3);
           
    //         if(!empty($request->urlnumber)){
    //             $request['inputnumber'] =$request->urlnumber;
    //         }
    //         if($request->drop_value == 1){
    //             $validation = '|numeric|digits:10';
    //             $mesg = 'Mobile No is required.';
    //             $mesg1 = 'Mobile No must be a number.';
    //             $mesg2 = 'Mobile No must have exactly 10 digits. I think it'.'s'.' a Consumer Number.';
    //         }elseif($request->drop_value == 3){
    //             $validation = '|numeric|digits:11';
    //             $mesg = 'Consumer No is required.';
    //             $mesg1 = 'Consumer No must be a number.';
    //             $mesg2 = 'Consumer No must have exactly 11 digits.';
    //         }else{
    //             $validation = '';
    //             $mesg = 'Complaint No is required.';
    //             $mesg1 = 'Complaint No must be a number.';
    //             $mesg2 = 'Complaint No must have exactly 11 digits.';
    //         }
    //         $validator = Validator::make($request->all(), [
    //             'inputnumber' => 'required'.$validation,
    //             'drop_value' => 'required',
    //         ],[
    //             'inputnumber.required' => $mesg,
    //             'inputnumber.numeric' => $mesg1,
    //             'inputnumber.digits' => $mesg2,
    //         ]);
    //         if ($validator->fails()) {
    //             return response()->json(['errors' => $validator->errors()]);
    //         }
    //         $length = Str::length($request->inputnumber);
    //         if($length == 11){
    //             $consumerExit = Dgvclapi::dgvclConsumerVerifyApi();
                
    //         if (!empty($request->input('inputnumber')) && $request->drop_value == 1) {
    //              //$getMappedConsumerNo = DB::table('user_consumer_no_mapping')->where('mobile_no',$request->input('inputnumber'))->count();
    //              $dgvclapi = new Dgvclapi();
    //              $getMappConsumerNo = $dgvclapi->getConsumerDetailbyMobile($request->input('inputnumber'));
    //              $consumerData = $getMappConsumerNo;
    //              $getMappedConsumerNo=count($getMappConsumerNo['data']);

    //         }else{
    //             $getMappedConsumerNo = 0;
    //         }
    //         if($getMappedConsumerNo ==1 || $getMappedConsumerNo ==0){
    //             // Check if input number is provided and set mobile number based on drop_value
    //             if (!empty($request->input('inputnumber')) && $request->drop_value == 1) {
    //                 $mobile = $request->input('inputnumber');
    //             } else {
    //                 // Use the URL number if the mobile is not provided in input
    //                 if($request->drop_value !=2 && $request->drop_value !=3){
    //                     $mobile = $request->urlnumber;
    //                 }
    //             }
    //             // If drop_value is 2, use complaint number
    //             if ($request->drop_value == 2) {
    //                 $complaintNum = $request->input('inputnumber');
    //             }
    //             // If drop_value is 3, use consumer number
    //             if ($request->drop_value == 3) {
    //                 $consumerNumber = $request->input('inputnumber');
    //             }
    //             // Retrieve consumer and VIP/Noto consumer details
    //             $consumer = UserRegistrationMaster::where('mobile_no', $mobile)->get();
    //             $nocheck = VipNotoConsumer::where('mobile_no', $mobile)->get();
    //             $numbertype = $nocheck->pluck('type')->first();
    //             if(!empty($mobile)){
    //                 //$getConsumerNo = DB::table('user_consumer_no_mapping')->where('mobile_no',$mobile)->value('consumer_no');
    //                 $dgvclapi = new Dgvclapi();
    //                 $consumerExit = $dgvclapi->getConsumerDetailbyMobile($mobile);
    //                 $getConsumerNo =$consumerExit['data'][0]['ConsumerNo'];
    //             }else{
    //                 $getConsumerNo = DB::table('user_consumer_no_mapping')->where('mobile_no',$mobile)->value('consumer_no');
    //             }
    //             if(!empty($complaintNum)){
    //                 $getConsumerNos = DB::table('complaint_master')->where('complain_no',$complaintNum)->value('consumer_no');
    //             }else{
    //                 $getConsumerNos = '';
    //             }
    //             // Fetch complaints if mobile, complaint number, or consumer number is available
    //             if ($mobile || $complaintNum || $consumerNumber) {
    //                 $consumer_complaints = ComplaintMaster::query()
    //                     ->when($mobile, fn ($q) => $q->where('mobile_no', $mobile))
    //                     ->when($complaintNum, fn ($q) => $q->orWhere('complain_no', $complaintNum))
    //                     ->when($consumerNumber, fn ($q) => $q->orWhere('consumer_no', $consumerNumber))
    //                     ->orderBy('id', 'desc')
    //                     ->get();
    //             } else {
    //                 $consumer_complaints = collect(); // Empty Collection
    //             }

    //             $lookupConsumerNo = $consumerNumber ?: $getConsumerNo ?: $getConsumerNos;
    //             if (!empty($lookupConsumerNo)) {
    //                 $customerDetails = Dgvclapi::dgvclConsumerDetailsApi($lookupConsumerNo);
    //                 // $billinghistorys = Dgvclapi::BillingHistory($lookupConsumerNo);
    //                 // $dgvclAreaOutageApi = Dgvclapi::dgvclAreaOutageApi($lookupConsumerNo);
    //             }
    //              // Fetch Technical Details
    //             if (!empty($customerDetails)) {
    //                 $sdoCode = $customerDetails[0]['LT_LOC_CODE'] ?? null;
    //                 $frtbillingtechnical = DB::table('user_extended')->where('sdo_code', $sdoCode)->get();
    //                 $hodocosdoName = DB::table('location_master')->where('sdo_code', $sdoCode)->first();
    //                 foreach($frtbillingtechnical as $frtbillingtechnicals){
    //                     $frtbillingtechnicaldetail = $frtbillingtechnical ? DB::table('users as u')->select('u.*','rl.role')
    //                                                                 ->join('role as rl','u.role_id','=','rl.id')
    //                                                                 ->where('u.id', $frtbillingtechnicals->user_id)
    //                                                                 ->first() : null;
    //                 $Userldetail[] =$frtbillingtechnicaldetail;
    //                 }
    //             } else {
    //                 $frtbillingtechnicaldetail = null;
    //             }

                
    //             // Adarsh 09 Oct
    //             $smartMeterData = [];
    //             // if(!empty($lookupConsumerNo))
    //             // {
    //             //     $smartMeterService = new SmartMeterApiService();
    //             //     $smartMeterResponse = $smartMeterService->getSmartMeterDataProduction($lookupConsumerNo);
    //             //     $smartMeterData = $smartMeterResponse->getData(true);                 
    //             //     // dd($smartMeterData);
    //             // }
    //             // dd($smartMeterData);
    //             // Adarsh 09 Oct
    //             $data = new \stdClass;
    //             $data->consumer_complaint =$consumer_complaints;
    //             $data->consumerDetail = $customerDetails??'';
    //             $data->hodocosdoName = $hodocosdoName??'';
    //             // $data->billinghistory = $billinghistorys??'';
    //             $data->frtbillingtechnicaldetail = $Userldetail??'';
    //             // $data->dgvclAreaOutageApi = $dgvclAreaOutageApi??'';
    //             $data->getMappedConsumerNo = 0;
    //             // $data->smartMeterData = $smartMeterData['data'] ?? [];
    //             $data->smartMeterData = [];
    //             $data->success = true;

    //             // dd($data->smartMeterData);


    //         }else{
    //             $consumerNos = array_column($consumerData['data'], 'ConsumerNo');
    //             // $getMappedConsumerNo = DB::table('user_consumer_no_mapping')->where('mobile_no',$request->input('inputnumber'))->get();
    //             $data = new \stdClass;
    //             $data->getMappedConsumerNo = $consumerNos;
    //             $data->consumer_complaint =$consumer_complaints??'';
    //             $data->consumerDetail = $customerDetails??'';
    //             $data->hodocosdoName = $hodocosdoName??'';
    //             // $data->billinghistory = $billinghistorys??'';
    //             // $data->dgvclAreaOutageApi = $dgvclAreaOutageApi??'';
    //             // $data->frtbillingtechnicaldetail = $frtbillingtechnicaldetail??'';
    //             $data->success = true;
    //         }
    //         return response()->json($data);
    //     }
    // }

    public function getLastComplaintList(Request $request)
{
    try {

        $mobile = '';
        $complaintNum = '';
        $consumerNumber = '';
        $lookupConsumerNo = null;

        // if value from URL
        if (!empty($request->urlnumber)) {
            $request['inputnumber'] = $request->urlnumber;
        }

        //  Validation logic
        if ($request->drop_value == 1) {
            $validation = '|numeric|digits:10';
            $mesg = 'Mobile No is required.';
            $mesg1 = 'Mobile No must be a number.';
            $mesg2 = 'Mobile No must have exactly 10 digits.';
        } elseif ($request->drop_value == 3) {
            $validation = '|numeric|digits:11';
            $mesg = 'Consumer No is required.';
            $mesg1 = 'Consumer No must be a number.';
            $mesg2 = 'Consumer No must have exactly 11 digits.';
        } else {
            $validation = '';
            $mesg = 'Complaint No is required.';
            $mesg1 = 'Complaint No must be a number.';
            $mesg2 = 'Complaint No must have valid format.';
        }

        $validator = Validator::make($request->all(), [
            'inputnumber' => 'required' . $validation,
            'drop_value' => 'required',
        ], [
            'inputnumber.required' => $mesg,
            'inputnumber.numeric' => $mesg1,
            'inputnumber.digits' => $mesg2,
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors()
            ], 422);
        }

        //  Determine input type
        if ($request->drop_value == 1) {
            $mobile = $request->input('inputnumber');

            $dgvclapi = new Dgvclapi();
            $consumerData = $dgvclapi->getConsumerDetailbyMobile($mobile);
            // dd($consumerData);

            //  Direct first consumer pick
            if (!empty($consumerData['data'][0]['ConsumerNo'])) {
                $lookupConsumerNo = $consumerData['data'][0]['ConsumerNo'];
            }
            // dd($lookupConsumerNo);

        } elseif ($request->drop_value == 2) {
            $complaintNum = $request->input('inputnumber');

            $lookupConsumerNo = DB::table('complaint_master')
                ->where('complain_no', $complaintNum)
                ->value('consumer_no');

        } elseif ($request->drop_value == 3) {
            $consumerNumber = $request->input('inputnumber');
            $lookupConsumerNo = $consumerNumber;
        }

        // dd($lookupConsumerNo);

        //  Final check
        if (empty($lookupConsumerNo)) {
            return response()->json([
                'success' => false,
                'message' => 'Consumer not found'
            ], 404);
        }

        //  Consumer details API
        $customerDetails = Dgvclapi::dgvclConsumerDetailsApi($lookupConsumerNo);

        // 🔹 Complaint list
        $consumer_complaints = ComplaintMaster::query()
            ->when($mobile, fn ($q) => $q->where('mobile_no', $mobile))
            ->when($complaintNum, fn ($q) => $q->orWhere('complain_no', $complaintNum))
            ->when($consumerNumber, fn ($q) => $q->orWhere('consumer_no', $consumerNumber))
            ->orderBy('id', 'desc')
            ->get();

        //  Technical details
        $Userldetail = [];
        $hodocosdoName = null;

        if (!empty($customerDetails[0]['LT_LOC_CODE'])) {
            $sdoCode = $customerDetails[0]['LT_LOC_CODE'];

            $frtbillingtechnical = DB::table('user_extended')
                ->where('sdo_code', $sdoCode)
                ->get();

            $hodocosdoName = DB::table('location_master')
                ->where('sdo_code', $sdoCode)
                ->first();

            foreach ($frtbillingtechnical as $item) {
                $user = DB::table('users as u')
                    ->select('u.*', 'rl.role')
                    ->join('role as rl', 'u.role_id', '=', 'rl.id')
                    ->where('u.id', $item->user_id)
                    ->first();

                if ($user) {
                    $Userldetail[] = $user;
                }
            }
        }

        //  Final Response
        return response()->json([
            'success' => true,
            'consumer_complaint' => $consumer_complaints,
            'consumerDetail' => $customerDetails ?? [],
            'hodocosdoName' => $hodocosdoName ?? null,
            'frtbillingtechnicaldetail' => $Userldetail,
            'smartMeterData' => [],
            'getMappedConsumerNo' => 0
        ]);

    } catch (\Exception $e) {

        //  Proper error response (VERY IMPORTANT)
        return response()->json([
            'success' => false,
            'message' => $e->getMessage()
        ], 500);
    }
}

    public function complaintdetails()
    {
        $id=Auth::user()->id;
        $user_role_id = Auth::user()->role_id;


        return view('complaint.complaintdetails',compact('id','user_role_id'));
    }

    public function getdetails(Request $request)
    {
        //$id= $request->id;
        //  dd($id);
        
        $status = $request->input('status');
        $complain_no = $request->input('complain_no');
        $mobile_no = $request->input('mobile_no');

        $roleid = Auth::user()->role_id;
        $userID = Auth::user()->id;
       
         // Build the query

         //For Admin and Supervisor show complaints registered by all Agents and Fault Center
        
         if ($roleid == 2 || $roleid == 12) {
            $query = ComplaintMaster::where(function ($q) {
                        $q->where('complaint_source', 1)
                          ->orWhere('user_role_id', 8);
                    });
        }
        

        //For Fault Center only show compiants registered by him
        elseif($roleid == 8){
            //$roleIDs = Auth::user()->role_id;
            $query = ComplaintMaster::where(function ($q) use ($userID) {
                $q->where('user_master_id', $userID)
                  ->where('user_role_id', 8);
            });
        }
        
        //For Agent show complaints registered by him and Fault Center Complaints
        elseif ($roleid == 4) { 
            
            $query = ComplaintMaster::where(function ($q) use ($userID) {
                $q->where(function ($subQ) use ($userID) {
                    $subQ->where('user_master_id', $userID)
                         ->where('user_role_id', 4);
                })
                ->orWhere('user_role_id', 8);
            });
        } 
          

        //For Billing ,Technical,FRT only show that complaint which is assigned to them

        else{
            $query = ComplaintMaster::query()
            ->leftJoin('complaint_assigned', 'complaint_master.id', '=', 'complaint_assigned.complaint_id')
            ->where(function($q) use ($userID) {
                $q->where('complaint_assigned.assigned_user_id', $userID);
            })
            ->select('complaint_master.*', 'complaint_assigned.complaint_id', 'complaint_assigned.assigned_user_id');

        }

    // $sql = vsprintf(str_replace('?', "'%s'", $query->toSql()), $query->getBindings());

    //      dd($sql);
    
        if ($status) {
            $query->where('complain_status', $status);
        }
    
        if ($complain_no) {
            $query->where('complain_no', 'like', "%$complain_no%");
        }
    
        if ($mobile_no) {
            $query->where('mobile_no', 'like', "%$mobile_no%");
        }

        $query->orderBy('complaint_master.id', 'desc');

        // $sql = vsprintf(str_replace('?', "'%s'", $query->toSql()), $query->getBindings());

        //  dd($sql);
    
        // Execute query
        $details = $query->get();

        // Add public URLs for each complaint image
    $details->transform(function ($complaint) {
        $imageUrls = [];
        if ($complaint->complaint_image) {
            $images = explode(',', $complaint->complaint_image);
            foreach ($images as $image) {
                $imageUrls[] = Storage::url('complaints/' . $complaint->complain_no . '/' . $image);
            }
        }
        $complaint->image_urls = $imageUrls;
        return $complaint;
    });
        //dd($details);
        return response()->json($details);
    }
    
    public function complain()
    {
        try {
            $complaints = ComplaintMaster::all();
            return response()->json([
                'success' => true,
                'message' => 'Complaints fetched successfully',
                'data' => $complaints
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error fetching complaints',
                'error' => $e->getMessage()
            ], 500);
        }
    }
    //// Brijesh For CRM
    public function complaintRegisterFromCRM(Request $request)
    {

        // dd($request->all());

        $id = Auth::check() ? Auth::user()->id : null;
        if(empty($id)){
            $request->user()->tokens()->delete();
            session()->flush();
            return redirect(
                property_exists($this, 'redirectAfterLogout')
                        ? $this->redirectAfterLogout : '/'
            );
        }
         // Custom error messages
        $messages = [
            'is_grievance.required' => 'Grievance type is required.',
            'type_of_complaint.string' => 'Type of complaint is required.',
            'category.string' => 'Category must be a valid string.',
            'subcategory.required' => 'Subcategory is required.',
            'subcategory.string' => 'Subcategory must be a valid string.',
            'complainant_name.required' => 'Complainant name is required.',
            'complainant_name.string' => 'Complainant name must be a valid string.',
            'mobile_no.required' => 'Mobile number is required.',
            'mobile_no.numeric' => 'Mobile number must contain only numbers.',
            'mobile_no.digits' => 'Mobile number must be exactly 10 digits.',
            'location.required' => 'Location is required.',
            'location.string' => 'Location must be a valid string.',
            'location.max' => 'Location cannot exceed 100 characters.',
            'complaint_source.required' => 'Complaint source is required.',
            'complaint_source.integer' => 'Complaint source must be a valid integer.',
            'description.required' => 'Description is required.',
            'description.string' => 'Description must be a valid string.',
            'description.max' => 'Description cannot exceed 500 characters.',
            'complaint_from.required' => 'Complaint from field is required.',
        ];

       //Validate the request
        $validator = Validator::make($request->all(), [
            'is_grievance' => 'required|string',
            'type_of_complaint' =>'required|string',
            'category' =>'required|string',
            'subcategory' =>'required|string',
            'complainant_name' => 'required|string',
            'mobile_no' => 'required|numeric|digits:10',
            'location' =>'required|string|max:100',
            'complaint_source' => 'required|integer',
            'consumer_no' =>'nullable|numeric|digits:11',
            'description' =>'required|string|max:500',
            'complaint_from' => 'required|string',
        ],$messages);
       // If validation fails, return errors
        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation error',
                'errors' => $validator->errors()
            ], 422);
        }
        
        try {
            $complain_status = ($request->disposition == 3) ? '3' : '1';
            // Generate the complaint number based on current time + complaint ID
            $complain_no = generateNumericUUID();
            $complaint = ComplaintMaster::create([
                'complain_type_id' => $request->type_of_complaint,
                'description' => $request->description,
                'consumer_no' => $request->consumer_no,
                'category' => $request->category,
                'subcategory' => $request->subcategory,
                'complainant_name' => $request->complainant_name,
                'mobile_no' =>$request->mobile_no,
                'email' => $request->email,
                'exact_location' =>$request->location,
                'complaint_source' =>$request->complaint_source,
                'is_grievance' => $request->is_grievance,
                'assigned_reassigned_resolved' => $request->disposition,
                'complain_status' => $complain_status,
                'user_master_id' => $id,
                'user_role_id' => $request->user_role_id,
                'complaint_priority' => $request->complaint_priority,
                'complain_no' =>$complain_no,
                'complaint_from' =>$request->complaint_from??'1',
            ]);

            if (!empty($request->consumer_type) && in_array($request->consumer_type, [1, 2])) {
                $exists = DB::table('vip_noto_consumers')
                            ->where('mobile_no', $request->mobile_no)
                            ->where('consumer_no', $request->consumer_no ?? '')
                            ->exists();
                if (!$exists) {
                    DB::table('vip_noto_consumers')->insert([
                        'mobile_no'    => $request->mobile_no,
                        'consumer_no'  => $request->consumer_no ?? '',
                        'type'         => $request->consumer_type,
                        'status'       => 'open'
                    ]);
                }
            }
            $isGrievance = $request->is_grievance ?? null;
            $disposition = $request->disposition ?? null;
            if($isGrievance == 2 && $disposition == 3)
            {
                $complaintHistory = ComplaintHistory::create([
                    'complain_no' => $complain_no,
                    'last_complain_owner' => $id,
                    'current_complain_owner' => $id,
                    'remarks' => 'resolved',
                ]);
            }
            $complaintMailData = [
                'id' => $complain_no,
                'customer_name' => $request->complainant_name,
                'category' => $request->category,
                'subcategory' => $request->subcategory,
                'status' => 'Open',
                'remarks' => $request->description
            ];
            try{
                if(!empty($request->email)){
                    Mail::to($request->email)->send(new ComplaintRegisterMail($complaintMailData));
                    DB::table('email_sms_logs')->insert([
                        'email_sms' => 'New Complaint',
                        'user_send' => $complain_no,
                        'user_to' => $request->email,
                        'status' => 1, 
                        'mode' => 'Email',
                        'api_response' => 'success',
                    ]);
                // Log::info('Complaint email sent successfully! with Complaint ID: '.$complain_no, $request->email??'');
                }
                } catch (\Exception $e) {
                    DB::table('email_sms_logs')->insert(['email_sms' => 'New Complaint','user_to' => $request->email,'status' => 1, 
                        'mode' => 'Email',
                        'user_send' => $complain_no,
                        'api_response' => $e->getMessage(),
                    ]);
            }
            if(!empty($request->mobile_no)){
                $mobile_no = $request->mobile_no;
                $complaintNo = $complain_no;
                $templateId = '1207175454099238500';
                $mesageText = 'New Complaint';
                $feedback_no = '02613606845';
                $message = 'Dear ' . $request->complainant_name .', Your complaint has been successfully registered. Complaint No.: ' .$complain_no . ' Thank you for contacting DGVCL. After your complaint is resolved, your valuable feedback will be collected through ' . $feedback_no .'. - DGVCL Customer Care Centre';
                //$message = 'Dear '.$request->complainant_name.', Your complaint is successfully registered with us. Your complaint number is '.$complain_no.'. Thank You - DGVCL';
                $result = SmsService::sendAclgatewaySms($mobile_no, $message, $mesageText, $complaintNo, $templateId);
            }
            return response()->json([
                'success' => true,
                'complain_no' => $complain_no,
                'message' =>  $complain_no .' registered successfully',
            ], 201);

        }
        catch (\Exception $e) {
                return response()->json([
                    'success' => false,
                    'message' => 'Error registering complaint',
                    'error' => $e->getMessage()
                ], 500);
            }
    
        }

        // public function complaintRegisterByConsumerView2(Request $request)
        // {
        //     return view('complaint.complaint-register-by-consumer');
        // }
        public function complaintRegisterByConsumerView(Request $request,$conversation_id)
        {
            return view('complaint.complaint-register-by-consumer', compact('conversation_id'));
        }

        public function complaintRegisterByConsumer(Request $request)
    {

        // dd($request->all());

        $id = 999999;
        // if(empty($id)){
        //     $request->user()->tokens()->delete();
        //     session()->flush();
        //     return redirect(
        //         property_exists($this, 'redirectAfterLogout')
        //                 ? $this->redirectAfterLogout : '/'
        //     );
        // }
         // Custom error messages
        $messages = [
            'is_grievance.required' => 'Grievance type is required.',
            'type_of_complaint.string' => 'Type of complaint is required.',
            'category.string' => 'Category must be a valid string.',
            'subcategory.required' => 'Subcategory is required.',
            'subcategory.string' => 'Subcategory must be a valid string.',
            'district.required' => 'District is required.',
            'district.string' => 'District must be a valid string.',
            'taluka.required' => 'Taluka is required.',
            'taluka.string' => 'Taluka must be a valid string.',
            'area.required' => 'Area is required.',
            'area.string' => 'Area must be a valid string.',
            'complainant_name.required' => 'Complainant name is required.',
            'complainant_name.string' => 'Complainant name must be a valid string.',
            'mobile_no.required' => 'Mobile number is required.',
            'mobile_no.numeric' => 'Mobile number must contain only numbers.',
            'mobile_no.digits' => 'Mobile number must be exactly 10 digits.',
            'location.required' => 'Location is required.',
            'location.string' => 'Location must be a valid string.',
            'location.max' => 'Location cannot exceed 100 characters.',
            'complaint_source.required' => 'Complaint source is required.',
            'complaint_source.integer' => 'Complaint source must be a valid integer.',
            'consumer_no.required' => 'Consumer number is required.',
            'consumer_no.integer' => 'Consumer number must be a valid integer.',
            'description.required' => 'Description is required.',
            'description.string' => 'Description must be a valid string.',
            'description.max' => 'Description cannot exceed 500 characters.',
            'sdo_code.string' => 'Select the SDO.',
            'complaint_from.required' => 'Complaint from field is required.',
        ];

       //Validate the request
        $validator = Validator::make($request->all(), [
            'is_grievance' => 'required|string',
            'type_of_complaint' =>'required|string',
            'category' =>'required|string',
            'subcategory' =>'required|string',
            'district' =>'required|string',
            'taluka' => 'required|string',
            'area' => 'required|string',
            'complainant_name' => 'required|string',
            'mobile_no' => 'required|numeric|digits:10',
            'location' =>'required|string|max:100',
            'complaint_source' => 'required|integer',
            'consumer_no' =>'nullable|numeric|digits:11',
            'description' =>'required|string|max:500',
            'sdo_code' => 'nullable|string',
            'complaint_from' => 'required|string',
        ],$messages);
       // If validation fails, return errors
        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation error',
                'errors' => $validator->errors()
            ], 422);
        }
        
        try {
            $complain_status = ($request->disposition == 3) ? '3' : '1';

            // $length = Str::length($request->consumer_no);
            // if($length == 11){
            //     $consumerExit = Dgvclapi::dgvclConsumerVerifyApi($request->consumer_no);
            //     if(empty($consumerExit[0]['CONS_NO'])){
            //         //dd($consumerExit[0]);
            //         if (!is_array($consumerExit) || !isset($consumerExit['success'], $consumerExit['statusCode']) || $consumerExit['success'] === false ||  $consumerExit['statusCode'] === 400) {
            //             return response()->json([
            //                 'success' => false,
            //                 'errors' => ['Consumer Number does not exist!'],
            //             ], 500);
            //         }
            //     }
            // }else{
            //     $consumerExit =[];
            // }
            
                $getSdoCode = substr($request->consumer_no, 0, 3);
                $getHoCoDoCode = DB::table('location_master')->where('sdo_code', $getSdoCode)->first();
           
            if (empty($getHoCoDoCode->co_code) || empty($getHoCoDoCode->do_code) || empty($getHoCoDoCode->sdo_code)) {
                return response()->json([
                    'success' => false,
                    'message' => 'Unable to determine complaint location. co_code, do_code, or sdo_code is missing. Please enter correct consumer no',
                ], 400);
            }
            // Generate the complaint number based on current time + complaint ID
            $complain_no = generateNumericUUID();
            $cmpno = str_replace('CMP', '', $complain_no);
            $hdTicketId = 'DGVCL' . $cmpno;
            $complaint = ComplaintMaster::create([
                'complain_type_id' => $request->type_of_complaint,
                'description' => $request->description,
                'consumer_no' => $request->consumer_no,
                'ho_code' => $getHoCoDoCode->ho_code??'1',
                'co_code' => $getHoCoDoCode->co_code??'',
                'do_code' => $getHoCoDoCode->do_code??'',
                'sdo_code' => $getHoCoDoCode->sdo_code??'',
                'category' => $request->category,
                'subcategory' => $request->subcategory,
                'district' =>$request->district,
                'taluka' =>$request->taluka,
                'area' => $request->area,
                'complainant_name' => $request->complainant_name,
                'mobile_no' =>$request->mobile_no,
                'email' => $request->email,
                'exact_location' =>$request->location,
                'complaint_source' =>$request->complaint_source,
                'is_grievance' => $request->is_grievance,
                'assigned_reassigned_resolved' => $request->disposition,
                'complain_status' => $complain_status,
                'user_master_id' => $id,
                'user_role_id' => $request->user_role_id,
                'complaint_priority' => $request->complaint_priority,
                'complain_no' =>$complain_no,
                'smart_meter_status' => strtolower($request->smart_meter_status) === 'y' ? 1 : 0,
                'sdo_name' =>$request->sdo_name,
                'complaint_from' =>$request->complaint_from??'1',
                'hd_ticket_id' => strtolower($request->smart_meter_status) === 'y' ? $hdTicketId : null,
                'callback_required' =>$request->callback,
            ]);

            
            // if (strtolower($request->smart_meter_status) === 'y' && $request->type_of_complaint == 3)
            // {
            //     $smartMeterService = new SmartMeterApiService();
            //     $complain_date = now()->format('Y-m-d H:i:s');
            //     $agent_name = Auth::user()->name;
            //     $meterNumber = $request->smart_meter_no ?? '';
            //     $smartMeterResponse = $smartMeterService->getSmartMeterComplaintRaised($hdTicketId, $complain_date,$request->category, $request->description, $request->consumer_no,$meterNumber,$agent_name,$request->mobile_no,$request->complain_no );
            //     // dd($smartMeterResponse);
            //         if (!empty($smartMeterResponse['data']['HDticketID']) && !empty($smartMeterResponse['data']['SMOticketID']))
            //         {
            //             ComplaintMaster::where('hd_ticket_id', $hdTicketId)
            //                 ->update([
            //                     'smo_ticket_id' => $smartMeterResponse['data']['SMOticketID']
            //                 ]);
            //         }
            // }
            // if (!empty($request->consumer_type) && in_array($request->consumer_type, [1, 2])) {
            //     $exists = DB::table('vip_noto_consumers')
            //                 ->where('mobile_no', $request->mobile_no)
            //                 ->where('consumer_no', $request->consumer_no ?? '')
            //                 ->exists();
            //     if (!$exists) {
            //         DB::table('vip_noto_consumers')->insert([
            //             'mobile_no'    => $request->mobile_no,
            //             'consumer_no'  => $request->consumer_no ?? '',
            //             'type'         => $request->consumer_type,
            //             'status'       => 'open'
            //         ]);
            //     }
            // }
            $isGrievance = $request->is_grievance ?? null;
            $disposition = $request->disposition ?? null;
            if($isGrievance == 2 && $disposition == 3)
            {
                $complaintHistory = ComplaintHistory::create([
                    'complain_no' => $complain_no,
                    'last_complain_owner' => $id,
                    'current_complain_owner' => $id,
                    'remarks' => 'resolved',
                ]);
            }
            $complaintMailData = [
                'id' => $complain_no,
                'customer_name' => $request->complainant_name,
                'category' => $request->category,
                'subcategory' => $request->subcategory,
                'status' => 'Open',
                'remarks' => $request->description
            ];
            try{
                if(!empty($request->email)){
                    Mail::to($request->email)->send(new ComplaintRegisterMail($complaintMailData));
                    DB::table('email_sms_logs')->insert([
                        'email_sms' => 'New Complaint',
                        'user_send' => $complain_no,
                        'user_to' => $request->email,
                        'status' => 1, 
                        'mode' => 'Email',
                        'api_response' => 'success',
                    ]);
                // Log::info('Complaint email sent successfully! with Complaint ID: '.$complain_no, $request->email??'');
                }
                } catch (\Exception $e) {
                    DB::table('email_sms_logs')->insert(['email_sms' => 'New Complaint','user_to' => $request->email,'status' => 1, 
                        'mode' => 'Email',
                        'user_send' => $complain_no,
                        'api_response' => $e->getMessage(),
                    ]);
            }
            if(!empty($request->mobile_no)){
                $mobile_no = $request->mobile_no;
                $complaintNo = $complain_no;
                $templateId = '1207175454099238500';
                $mesageText = 'New Complaint';
                $feedback_no = '02613606845';
                $message = 'Dear ' . $request->complainant_name .', Your complaint has been successfully registered. Complaint No.: ' .$complain_no . ' Thank you for contacting DGVCL. After your complaint is resolved, your valuable feedback will be collected through ' . $feedback_no .'. - DGVCL Customer Care Centre';
                //$message = 'Dear '.$request->complainant_name.', Your complaint is successfully registered with us. Your complaint number is '.$complain_no.'. Thank You - DGVCL';
                $result = SmsService::sendAclgatewaySms($mobile_no, $message, $mesageText, $complaintNo, $templateId);
            }
            
            
            return response()->json([
                'success' => true,
                'complain_no' => $complain_no,
                'message' =>  $complain_no .' registered successfully',
            ], 201);

        }
        catch (\Exception $e) {
                return response()->json([
                    'success' => false,
                    'message' => 'Error registering complaint',
                    'error' => $e->getMessage()
                ], 500);
            }
    
        }

    public function registerComplaintMobile(Request $request)
    {

        
        $id = Auth::check() ? Auth::user()->id : 999999;
        
        if($request->category =='New connection'){
            $request['consumer_no'] = '00000';
        }else{
            $request['consumer_no'] = $request->consumer_no;
        }
        
         // Custom error messages
        $messages = [
            'complain_type_id.required' => 'complaint type is required.',
            'category.required' => 'Category is required.',
            'category.string' => 'Category must be a valid string.',
            'subcategory.required' => 'Subcategory is required.',
            'subcategory.string' => 'Subcategory must be a valid string.',
            'district.required' => 'District is required.',
            'district.string' => 'District must be a valid string.',
            'taluka.required' => 'Taluka is required.',
            'taluka.string' => 'Taluka must be a valid string.',
            'area.required' => 'Area is required.',
            'area.string' => 'Area must be a valid string.',
            'complainant_name.required' => 'Complainant name is required.',
            'complainant_name.string' => 'Complainant name must be a valid string.',
            'mobile_no.required' => 'Mobile number is required.',
            'mobile_no.numeric' => 'Mobile number must contain only numbers.',
            'mobile_no.digits' => 'Mobile number must be exactly 10 digits.',
            'location.required' => 'Location is required.',
            'location.string' => 'Location must be a valid string.',
            'location.max' => 'Location cannot exceed 100 characters.',
            'complaint_source.required' => 'Complaint source is required.',
            'complaint_source.integer' => 'Complaint source must be a valid integer.',
            //'consumer_no.required' => 'Consumer number is required.',
            //'consumer_no.integer' => 'Consumer number must be a valid integer.',
            'description.required' => 'Description is required.',
            'description.string' => 'Description must be a valid string.',
            'description.max' => 'Description cannot exceed 500 characters.',
        ];

       //Validate the request
        $validator = Validator::make($request->all(), [
            'complain_type_id' =>'required|integer',
            'category' =>'required|string',
            'subcategory' =>'required|string',
            'district' =>'required|string',
            'taluka' => 'required|string',
            'area' => 'required|string',
            'complainant_name' => 'required|string',
            'mobile_no' => 'required|digits:10',
            'location' =>'required|string|max:100',
            'complaint_source' => 'required|integer',
            //'consumer_no' =>'required|numeric|digits:11',
            'description' =>'required|string|max:500',
        ],$messages);

       // If validation fails, return errors
        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation error',
                'errors' => $validator->errors()
            ], 422);
        }
        if($request->consumer_no !='00000' && $request->consumer_no !=null){
            $consumerExit = Dgvclapi::dgvclConsumerVerifyApi($request->consumer_no);
            if(empty($consumerExit[0]['CONS_NO'])){
                //dd($consumerExit[0]);
                if (!is_array($consumerExit) || !isset($consumerExit['success'], $consumerExit['statusCode']) || $consumerExit['success'] === false ||  $consumerExit['statusCode'] === 400) {
                    return response()->json([
                        'success' => false,
                        'errors' => ['Consumer Number does not exist!'],
                    ], 500);
                }
            }
        }else{
            $consumerExit =[];
        }
        try {
            $today = Carbon::today();

            $existingComplaint = ComplaintMaster::whereDate('created_at', $today)
                ->where('consumer_no', $request->consumer_no)
                ->where('category', $request->category)
                ->where('subcategory', $request->subcategory)
                ->first();

            if ($existingComplaint) {
                return response()->json([
                    'success' => false,
                    'message' => 'Complaint already registered today for this type of category and subcategory.',
                ], 409);
            }
            if($request->complain_type_id == 0 || $request->complain_type_id == null)
            {
                $category = Category::where('name', $request->category)->first();
                $complain_type_id = $category->typeofcomplaint_id;
            }
            else{
                $complain_type_id = $request->complain_type_id;
            }

            $complain_status = '1';
            if($request->disposition == 3){
            $complain_status = '3';
            }

            // Generate the complaint number based on current time + complaint ID
            $complain_no = generateNumericUUID();
            // 26 Sept
            if(!empty($request->consumer_no))
            {
                $getSdoCode = substr($request->consumer_no, 0, 3);
                $getArea = DB::table('location_master')->where('sdo_code', $getSdoCode)->first();
            }
            else
            {
                $getArea = Location_master::where('area',$request->area)->first();
            }

            $category_en = DB::table('categories')->where('name', $request->category)->orWhere('gujarati_name', $request->category)->value('name');
            $subcategory_en = DB::table('categories')->where('name', $request->subcategory)->orWhere('gujarati_name', $request->subcategory)->value('name');


            // 26 Sept
            $complaint = ComplaintMaster::create([
                // 'self_complaint' => $request->self_complaint,
                'complain_type_id' => $complain_type_id,
                'description' => $request->description,
                'consumer_no' => $request->consumer_no,
                'category' => $category_en,
                'subcategory' => $subcategory_en,
                'district' =>$request->district,
                'taluka' =>$request->taluka,
                'area' => $request->area,
                'complainant_name' => $request->complainant_name,
                'mobile_no' =>$request->mobile_no,
                'email' => $request->email,
                'exact_location' =>$request->location,
                'complaint_source' =>$request->complaint_source,
                'ho_code' =>$getArea->ho_code ?? 'nlcm',
                'co_code' => $getArea->co_code ?? 'nlcm',
                'do_code' =>$getArea->do_code ?? 'nlcm',
                'sdo_code' =>$getArea->sdo_code ?? 'nlcm',
                'is_grievance' => $request->is_grievance,
                'assigned_reassigned_resolved' => $request->disposition,
                'complain_status' => $complain_status,
                'user_master_id' => $id??999999,
                'user_role_id' => 1,
                'complaint_priority' => $request->complaint_priority,
                'complain_no' =>$complain_no,
                'smart_meter_status' => $request->smart_meter_status??'N',
                'complaint_from' => '',
            ]);

            $complaintMailData = [
                'id' => $complain_no,
                'customer_name' => $request->complainant_name,
                'category' => $request->category,
                'subcategory' => $request->subcategory,
                'status' => 'Open',
                'remarks' => $request->description
            ];
            try{
                if(!empty($request->email)){
                    Mail::to($request->email)->send(new ComplaintRegisterMail($complaintMailData));
                    DB::table('email_sms_logs')->insert([
                        'email_sms' => 'New Complaint',
                        'user_send' => $complain_no,
                        'user_to' => $request->email,
                        'status' => 1, 
                        'mode' => 'Email',
                        'api_response' => 'success',
                    ]);
                // Log::info('Complaint email sent successfully! with Complaint ID: '.$complain_no, $request->email??'');
                }
                } catch (\Exception $e) {
                    DB::table('email_sms_logs')->insert(['email_sms' => 'New Complaint','user_to' => $request->email,'status' => 1, 
                        'mode' => 'Email',
                        'user_send' => $complain_no,
                        'api_response' => $e->getMessage(),
                    ]);
            }
            if(!empty($request->mobile_no)){
                $mobile_no = $request->mobile_no;
                $complaintNo = $complain_no;
                $templateId = '1207175454099238500';
                $mesageText = 'New Complaint';
                $feedback_no = '02613606845';
                $message = 'Dear ' . $request->complainant_name .', Your complaint has been successfully registered. Complaint No.: ' .$complain_no . ' Thank you for contacting DGVCL. After your complaint is resolved, your valuable feedback will be collected through ' . $feedback_no .'. - DGVCL Customer Care Centre';
                //$message = 'Dear '.$request->complainant_name.', Your complaint is successfully registered with us. Your complaint number is '.$complain_no.'. Thank You - DGVCL';
                $result = SmsService::sendAclgatewaySms($mobile_no, $message, $mesageText, $complaintNo, $templateId);
            }
            
            $fileNames = [];
         // Check if images are uploaded
         if ($request->hasFile('complaint_image')) {
             $folderPath = public_path('complaints/' . $complain_no);
 
             if (!File::exists($folderPath)) {
                 File::makeDirectory($folderPath, 0777, true, true);
             }
             foreach ($request->file('complaint_image') as $file) {
                 if ($file->isValid()) {
                     $extension = $file->getClientOriginalExtension();
                     $uniqueFileName = $complain_no . '_' . uniqid() . '.' . $extension;
 
                     $file->move($folderPath, $uniqueFileName);
                     $fileNames[] = asset('complaints/' . $complain_no . '/' . $uniqueFileName);
                 }
             }
         }
         // Save filenames as a comma-separated string in the database
            $complaint->update(['complaint_image' => implode(',', $fileNames)]);
            
            return response()->json([
                'success' => true,
                'complain_no' => $complain_no,
                'message' =>  $complain_no .' registered successfully',
            ], 201);

        }
     
        catch (\Exception $e) {
                return response()->json([
                    'success' => false,
                    'message' => 'Error registering complaint',
                    'error' => $e->getMessage()
                ], 500);
            }
    }



    public function loginComplaintRegister(Request $request)
    {
        //Validate the request
        //dd($request->all());
        $id = Auth::check() ? Auth::user()->id : 999999;
        $validator = Validator::make($request->all(), [
             'complain_type_id' =>'required|integer',
            'category' =>'required|string',
            'subcategory' =>'required|string',
            'district' =>'required|string',
            'taluka' => 'required|string',
            'area' => 'required|string',
            'complainant_name' => 'required|string',
            'mobile_no' => 'required|digits:10',
            'location' =>'required|string',
            'complaint_image.*' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'description' => 'required|string',
            'complaint_source' => 'required|integer',
        ]);

        // Check if validation fails
        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed.',
                'errors' => $validator->errors()
            ], 422);
        }

        try {
            $today = Carbon::today();

            $existingComplaint = ComplaintMaster::whereDate('created_at', $today)
                ->where('consumer_no', $request->consumer_no)
                ->where('category', $request->category)
                ->where('subcategory', $request->subcategory)
                ->first();

            if ($existingComplaint) {
                return response()->json([
                    'success' => false,
                    'message' => 'Complaint already registered today for this type of category and subcategory.',
                ], 409);
            }

            if($request->complain_type_id == 0 || $request->complain_type_id == null)
            {
                $category = Category::where('name', $request->category)->first();
                $complain_type_id = $category->typeofcomplaint_id;
            }
            else{
                $complain_type_id = $request->complain_type_id;
            }
            // $complain_no = 'CMP' . str_pad(mt_rand(1, 999), 3, '0', STR_PAD_LEFT);
            $selfComplaint = $request->self_complaint ? 1 : 0;
            $complain_no = generateNumericUUID();

            // 26 Sept
            if(!empty($request->consumer_no))
            {
                $getSdoCode = substr($request->consumer_no, 0, 3);
                $getArea = DB::table('location_master')->where('sdo_code', $getSdoCode)->first();
            }
            else
            {
                $getArea = Location_master::where('area',$request->area)->first();
            }

            $category_en = DB::table('categories')->where('name', $request->category)->orWhere('gujarati_name', $request->category)->value('name');
            $subcategory_en = DB::table('categories')->where('name', $request->subcategory)->orWhere('gujarati_name', $request->subcategory)->value('name');

            // 26 Sept
            $complaint = ComplaintMaster::create([
                'self_complaint' => $selfComplaint,
                'complain_type_id' => $complain_type_id,
                'description' => $request->description,
                'consumer_no' => $request->consumer_no,
                'category' => $category_en,
                'subcategory' => $subcategory_en,
                'district' =>$request->district,
                'taluka' =>$request->taluka,
                'area' => $request->area,
                'complainant_name' => $request->complainant_name,
                'mobile_no' =>$request->mobile_no,
                'exact_location' =>$request->location,
                'latitude' =>$request->latitude,
                'longitude' =>$request->longitude,
                'complaint_source' =>$request->complaint_source,
                //this value will be received using api
                'ho_code' =>$getArea->ho_code??'lcm',
                'co_code' => $getArea->co_code??'lcm',
                'do_code' =>$getArea->do_code??'lcm',
                'sdo_code' =>$getArea->sdo_code??'lcm',
                'user_master_id' => $id??999999,
                'user_role_id' => $request->user_role_id,
                'complaint_priority' => $request->complaint_priority,
                'complain_no' =>$complain_no,
                'complaint_from' => '',
                
            ]);
            $complaintMailData = [
                'id' => $complain_no,
                'customer_name' => $request->complainant_name,
                'category' => $request->category,
                'subcategory' => $request->subcategory,
                'status' => 'Open',
                'remarks' => $request->description
            ];
            try{
                if(!empty($request->email)){
                    Mail::to($request->email)->send(new ComplaintRegisterMail($complaintMailData));
                    DB::table('email_sms_logs')->insert([
                        'email_sms' => 'New Complaint',
                        'user_send' => $complain_no,
                        'user_to' => $request->email,
                        'status' => 1, 
                        'mode' => 'Email',
                        'api_response' => 'success',
                    ]);
                // Log::info('Complaint email sent successfully! with Complaint ID: '.$complain_no, $request->email??'');
                }
            } catch (\Exception $e) {
                    DB::table('email_sms_logs')->insert(['email_sms' => 'New Complaint','user_to' => $request->email,'status' => 1, 
                        'mode' => 'Email',
                        'user_send' => $complain_no,
                        'api_response' => $e->getMessage(),
                    ]);
            }
            if(!empty($request->mobile_no)){
                $mobile_no = $request->mobile_no;
                $complaintNo = $complain_no;
                $templateId = '1207175454099238500';
                $mesageText = 'New Complaint';
                $feedback_no = '02613606845';
                $message = 'Dear ' . $request->complainant_name .', Your complaint has been successfully registered. Complaint No.: ' .$complain_no . ' Thank you for contacting DGVCL. After your complaint is resolved, your valuable feedback will be collected through ' . $feedback_no .'. - DGVCL Customer Care Centre';
                //$message = 'Dear '.$request->complainant_name.', Your complaint is successfully registered with us. Your complaint number is '.$complain_no.'. Thank You - DGVCL';
                $result = SmsService::sendAclgatewaySms($mobile_no, $message, $mesageText, $complaintNo, $templateId);
            }
    
            $fileNames = [];
    
            // Check if images are uploaded
            if ($request->hasFile('complaint_image')) {
                $folderPath = public_path('complaints/' . $complain_no);
    
                if (!File::exists($folderPath)) {
                    File::makeDirectory($folderPath, 0777, true, true);
                }
    
                foreach ($request->file('complaint_image') as $file) {
                    if ($file->isValid()) {
                        $extension = $file->getClientOriginalExtension();
                        $uniqueFileName = $complain_no . '_' . uniqid() . '.' . $extension;
    
                        $file->move($folderPath, $uniqueFileName);
                        $fileNames[] = asset('complaints/' . $complain_no . '/' . $uniqueFileName);
                    }
                }
            }
    
            // Save filenames as a comma-separated string in the database
            $complaint->update(['complaint_image' => implode(',', $fileNames)]);

            return response()->json([
                'success' => true,
                'complain_no' => $complain_no,
                'message' =>  $complain_no .' registered successfully',
            ], 201);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error registering complaint',
                'error' => $e->getMessage()
            ], 500);
        }
    }
    public function editComplaint(Request $request, $id)
    {
        // Validate the request
        $validator = Validator::make($request->all(), [
            'complain_type_id' => 'sometimes|integer',
            'complainant_name' => 'sometimes|string',
            'complain_date' => 'sometimes|date',
            'complain_status' => 'sometimes|string',
            'mobile_no' => 'sometimes|string|max:15',
            'complain_type' => 'sometimes|string',
        ]);

        // If validation fails, return errors
        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation error',
                'errors' => $validator->errors()
            ], 422);
        }

        try {
            // Find the complaint by id
            $complaint = ComplaintMaster::where('id', $id)->first();

            // If complaint not found, return an error
            if (!$complaint) {
                return response()->json([
                    'success' => false,
                    'message' => 'Complaint not found'
                ], 404);
            }

            // Update complaint details
            $complaint->update([
                'complain_type_id' => $request->complain_type_id ?? $complaint->complain_type_id,
                'description' => $request->description ?? $complaint->description,
                'consumer_no' => $request->consumer_no ?? $complaint->consumer_no,
                'ho_code' => $request->ho_code ?? $complaint->ho_code,
                'co_code' => $request->co_code ?? $complaint->co_code,
                'do_code' => $request->do_code ?? $complaint->do_code,
                'sdo_code' => $request->sdo_code ?? $complaint->sdo_code,
                'complainant_name' => $request->complainant_name ?? $complaint->complainant_name,
                'complain_date' => $request->complain_date ?? $complaint->complain_date,
                'complain_status' => $request->complain_status ?? $complaint->complain_status,
                'complain_close_date' => $request->complain_close_date ?? $complaint->complain_close_date,
                'closing_comment' => $request->closing_comment ?? $complaint->closing_comment,
                'closed_by' => $request->closed_by ?? $complaint->closed_by,
                'exact_location' => $request->exact_location ?? $complaint->exact_location,
                'mobile_no' => $request->mobile_no ?? $complaint->mobile_no,
                'sender_device_id' => $request->sender_device_id ?? $complaint->sender_device_id,
                'closed_by_type' => $request->closed_by_type ?? $complaint->closed_by_type,
                'photo_before' => $request->photo_before ?? $complaint->photo_before,
                'latitude' => $request->latitude ?? $complaint->latitude,
                'longitude' => $request->longitude ?? $complaint->longitude,
                'is_at_location' => $request->is_at_location ?? $complaint->is_at_location,
                'complain_type' => $request->complain_type ?? $complaint->complain_type,
                'photo_after' => $request->photo_after ?? $complaint->photo_after,
                'user_master_id' => $request->user_master_id ?? $complaint->user_master_id,
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Complaint updated successfully',
                'data' => $complaint
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error updating complaint',
                'error' => $e->getMessage()
            ], 500);
        }
    }


public function Category()
{
    // Fetch categories along with their subcategories using eager loading
    $localeColumn = Session::get('locale') == 'gu' ? 'gujarati_name' : 'name';
   // echo Session::get('locale');
    $categories = Category::select('id', $localeColumn . ' as name')
        ->whereNull('parent_id')
        ->where('status', 1)
        ->with('subcategories')
        ->get();
        // Return the result as a JSON response
        return response()->json($categories);
    }

public function getCityDetails(Request $request)
{
    $districtID = $request->query('districtID');
    $locations = Location_master::getDistrictsWithTalukasAndAreas($districtID);
    return response()->json($locations);
 
}

//  this function is used to get the consumer number using third party api
public function getConsumerNo(Request $request)
{
    $request->validate([
        'mobile_no' => 'required|string'
    ]);

    $mobile_no = $request->mobile_no;
    // Fetch consumer numbers from the database where mobile_no matches
    $consumer_no = DB::table('user_consumer_no_mapping')
                     ->where('mobile_no', $mobile_no)
                     ->pluck('consumer_no'); // Returns an array of consumer_no

    // Check if consumer numbers exist
    if ($consumer_no->isEmpty()) {
        return response()->json([
            'message' => 'No consumer number found for this mobile number.Please add consumer number.',
            'consumer_no' => []
        ], 404);
    }

    // Return response with consumer numbers
    return response()->json([
        'consumer_no' => $consumer_no,
    ]);
}
// this function is used to get the details using third party api based on the consumer no.
public function getConsumerDetails(Request $request)
{
    $mobile_no= $request->consumer_no;
    $district='BHARUCH';
    $taluka='AMOD';
    $area='ADWALA';
    $name="dgvcl user";
    $mobile_no="9988776655";
    return response()->json([
        'district' => $district,
        'taluka' => $taluka,
        'area' => $area,
        'name' =>$name,
        "number" =>$mobile_no,
        'status_code' =>200,
    ]);
}

public function getOfficersForAssign(Request $request)
{
    $result = DB::table('users as us')
                    ->select('us.*','use.*','lm.sdo_name')
                    ->join('user_extended as use', 'us.id','=','use.user_id')
                    ->leftJoin('location_master as lm', 'use.sdo_code', '=', 'lm.sdo_code')
                    ->where('use.ho_code',$request->ho_code)
                    ->where('use.co_code',$request->co_code)
                    ->where('use.do_code',$request->do_code)
                    ->where('use.sdo_code',$request->sdo_code)
                    ->where('us.status',1)
                    ->distinct('us.id')
                    ->orderby('us.id','desc')
                    ->get();
          
    $sdoOfficers = DB::table('location_master')
            ->select('sdo_code', 'sdo_name')
            // ->where('ho_code', $request->ho_code)
            // ->where('co_code', $request->co_code)
            // ->where('do_code', $request->do_code)
            ->distinct()
            ->get();

            $response=[];

            foreach ($sdoOfficers as $sdo) {
                $officers = DB::table('user_extended as ue')
                ->join('users as u', 'ue.user_id', '=', 'u.id')
                ->where('ue.sdo_code', $sdo->sdo_code)
                ->select('u.id as user_id', 'u.name')
                ->get();
    
            // Store officers in an array format
            $response[$sdo->sdo_name] = $officers;
            }
    $data = new \stdClass;
    $data->result =$result;
    $data->sdoOfficers =$response;
    // dd($data->result);
    // Return the result as a JSON response
    return response()->json($data);
}

public function assignComplaint(Request $request)
{
    // Validate the request data with error handling
    $validator = Validator::make($request->all(), [
        'complaint_id' => 'required|exists:complaint_master,id',
        'assigned_user_id' => 'required|exists:users,id',
    ]);

    // If validation fails, return error response
    if ($validator->fails()) {
        return response()->json([
            'success' => false,
            'message' => 'Validation Error',
            'errors' => $validator->errors()
        ], 422);
    }

    try {
        // Store the assignment in the complaint_assigned table
        ComplaintAssigned::updateOrCreate(
            ['complaint_id' => $request->complaint_id],
            ['assigned_user_id' => $request->assigned_user_id]
        );

        // Update the status in complaint_master
        ComplaintMaster::where('id', $request->complaint_id)
            ->update(['assigned_reassigned_resolved' => '1', 'complain_status' => '2']);

        // Creating the history of this complaint
        $complaint = ComplaintMaster::where('id', $request->complaint_id)->first();
        if($complaint->complaint_source == 2 || $complaint->complaint_source == 3)
        {
            $complaint->user_master_id = 999999;
        }
        if ($complaint) {
            $this->ComplaintHistory(new Request([
                'complain_no' => $complaint->complain_no,
                'last_complain_owner' => $complaint->user_master_id,
                'current_complain_owner' => $request->assigned_user_id,
            ]));
        }
        $comData = DB::table('complaint_master')->where('id', $request->complaint_id)->first();
        $consumer_email = $comData->email;
        $complaintDate = $comData->complain_date;
        $comAssignData = DB::table('users')->where('id', $request->assigned_user_id)->first();
        $user_email=$comAssignData->email;
        $mesageText= 'Assign';
        try {
            if(!empty($user_email)){
                $mesageText= 'Assign';
                $complaintMailData = [
                    'id' => $comData->complain_no,
                    'customer_name' => $comAssignData->name,
                    'status' => $mesageText,
                ];
                
                Mail::to($user_email)->send(new AssignedDGVCLUserMail($complaintMailData));
                DB::table('email_sms_logs')->insert([
                    'email_sms' => $mesageText,
                    'user_send' => $comData->complain_no,
                    'user_to' => $user_email,
                    'status' => 1, 
                    'mode' => 'Email',
                    'api_response' => 'success',
                ]);
                Log::info('Complaint Assign User email sent successfully! with Complaint ID: ' . ($comData->complain_no ?? ''), ['email' => $user_email ?? '']);
                }
            } catch (\Exception $e) {
                DB::table('email_sms_logs')->insert(['email_sms' => $mesageText,
                'user_send' => $complaint->complain_no,
                'user_to' => $user_email,
                'status' => 1, 
                'mode' => 'Email',
                'api_response' => $e->getMessage(),
                ]);
            }
            try{
                if (!empty($consumer_email)) {
                    $mesageText= 'Assign';
                    $complaintMailData = [
                        'id' => $comData->complain_no,
                        'customer_name' => $comData->complainant_name,
                        'status' => $mesageText,
                        'complaint_date' => $complaintDate,
                        'assigned_user' => $comAssignData->name,
                    ];
                    Mail::to($consumer_email)->send(new ComplaintAssignmentConsumerMail($complaintMailData));
                    DB::table('email_sms_logs')->insert([
                        'email_sms' => $mesageText,
                        'user_send' => $comData->complain_no,
                        'user_to' => $consumer_email,
                        'status' => 1, 
                        'mode' => 'Email',
                        'api_response' => 'success',
                    ]);
                    Log::info('Complaint Resolved email sent successfully! with Complaint ID: ' . ($comData->complain_no ?? ''), [
                        'email' => $consumer_email,
                    ]);
                }
                } catch (\Exception $e) {
                    DB::table('email_sms_logs')->insert(['email_sms' => $mesageText,
                        'user_send' => $comData->complain_no,
                        'user_to' => $consumer_email,
                        'status' => 1, 
                        'mode' => 'Email',
                        'api_response' => $e->getMessage(),
                    ]);
                }
                $message = 'Dear '.$comAssignData->name.', A new complaint '.$comData->complain_no.' has been assigned to you. Kindly check your panel and update the status. - DGVCL';
                $otp_mobile = $comAssignData->mobile_no;
                if(!empty($otp_mobile) && !empty($message)){
                    $mesageText= 'Assign';
                    $complaintNo = $comData->complain_no;
                    $templateId = '1207174297542545313';
                    $result = SmsService::sendAclgatewaySms($otp_mobile, $message, $mesageText, $complaintNo, $templateId);
                }
        // Return success response
        return response()->json([
            'success' => true,
            'message' => 'Complaint assigned successfully',
        ], 200);
       
    } catch (\Exception $e) {
        // Catch any exceptions and return error response
        return response()->json([
            'success' => false,
            'message' => 'Something went wrong while assigning the complaint.',
            'error' => $e->getMessage()
        ], 500);
    }
}


public function reassignComplaint(Request $request)
{
    // Validate the request data with error handling
    $validator = Validator::make($request->all(), [
        'complaint_id' => 'required|exists:complaint_master,id',
        'assigned_user_id' => 'required|exists:users,id',
        'remarks' => 'required|string',
    ]);

    // If validation fails, return error response
    if ($validator->fails()) {
        return response()->json([
            'success' => false,
            'message' => 'Validation Error',
            'errors' => $validator->errors()
        ], 422);
    }

    try {
        // Fetch last assigned user
        $last_complain_owner = ComplaintAssigned::where('complaint_id', $request->complaint_id)->first();

        if (!$last_complain_owner) {
            return response()->json([
                'success' => false,
                'message' => 'Complaint not previously assigned.',
            ], 404);
        }

        // Update or create assignment in complaint_assigned table
        ComplaintAssigned::updateOrCreate(
            ['complaint_id' => $request->complaint_id],
            ['assigned_user_id' => $request->assigned_user_id]
        );

        // Update the status in complaint_master
        ComplaintMaster::where('id', $request->complaint_id)
            ->update(['assigned_reassigned_resolved' => '2', 'complain_status' => '2']);

        // Create history record for reassignment
        $complaint = ComplaintMaster::where('id', $request->complaint_id)->first();

        if ($complaint) {
            $this->ComplaintHistory(new Request([
                'complain_no' => $complaint->complain_no,
                'last_complain_owner' => $last_complain_owner->assigned_user_id,
                'current_complain_owner' => $request->assigned_user_id,
                'remarks' => $request->remarks,
            ]));
        }
        $comData = DB::table('complaint_master')->where('id', $request->complaint_id)->first();
        $consumer_email = $comData->email;
        $complaintDate = $comData->complain_date;
        $comAssignData = DB::table('users')->where('id', $request->assigned_user_id)->first();
        $user_email=$comAssignData->email;
        try {
            if(!empty($user_email)){
                $mesageText= 'Reassign';
                $complaintMailData = [
                    'id' => $comData->complain_no,
                    'customer_name' => $comAssignData->name,
                    'status' => $mesageText,
                ];
                
                Mail::to($user_email)->send(new AssignedDGVCLUserMail($complaintMailData));
                DB::table('email_sms_logs')->insert([
                    'email_sms' => $mesageText,
                    'user_send' => $comData->complain_no,
                    'user_to' => $user_email,
                    'status' => 1, 
                    'mode' => 'Email',
                    'api_response' => 'success',
                ]);
                Log::info('Complaint Assign User email sent successfully! with Complaint ID: ' . ($comData->complain_no ?? ''), ['email' => $user_email ?? '']);
                }
            } catch (\Exception $e) {
                DB::table('email_sms_logs')->insert(['email_sms' => $mesageText,
                'user_send' => $complaint->complain_no,
                'user_to' => $user_email,
                'status' => 1, 
                'mode' => 'Email',
                'api_response' => $e->getMessage(),
                ]);
            }
            try{
                if (!empty($consumer_email)) {
                    $mesageText= 'Reassign';
                    $complaintMailData = [
                        'id' => $comData->complain_no,
                        'customer_name' => $comData->complainant_name,
                        'status' => $mesageText,
                        'complaint_date' => $complaintDate,
                        'assigned_user' => $comAssignData->name,
                    ];
                    Mail::to($consumer_email)->send(new ComplaintAssignmentConsumerMail($complaintMailData));
                    DB::table('email_sms_logs')->insert([
                        'email_sms' => $mesageText,
                        'user_send' => $comData->complain_no,
                        'user_to' => $consumer_email,
                        'status' => 1, 
                        'mode' => 'Email',
                        'api_response' => 'success',
                    ]);
                    Log::info('Complaint Resolved email sent successfully! with Complaint ID: ' . ($comData->complain_no ?? ''), [
                        'email' => $consumer_email,
                    ]);
                }
                } catch (\Exception $e) {
                    DB::table('email_sms_logs')->insert(['email_sms' => $mesageText,
                        'user_send' => $comData->complain_no,
                        'user_to' => $consumer_email,
                        'status' => 1, 
                        'mode' => 'Email',
                        'api_response' => $e->getMessage(),
                    ]);
                }
                $message = 'Dear '.$comAssignData->name.', A new complaint '.$comData->complain_no.' has been assigned to you. Kindly check your panel and update the status. - DGVCL';
                $otp_mobile = $comAssignData->mobile_no;
                if(!empty($otp_mobile) && !empty($message)){
                    $mesageText= 'Reassign';
                    $complaintNo = $comData->complain_no;
                    $templateId = '1207174297542545313';
                    $result = SmsService::sendAclgatewaySms($otp_mobile, $message, $mesageText, $complaintNo, $templateId);
                }
        // Return success response
        return response()->json([
            'success' => true,
            'message' => 'Complaint reassigned successfully',
        ], 200);
        

    } catch (\Exception $e) {
        // Catch any exceptions and return error response
        return response()->json([
            'success' => false,
            'message' => 'Something went wrong while reassigning the complaint.',
            'error' => $e->getMessage()
        ], 500);
    }
}


public function ComplaintResolved(Request $request)
{

    // Validate request data
    $validator = Validator::make($request->all(), [
        'complaint_id' => 'required|exists:complaint_master,id',
        'remarks' => 'required|string',
    ]);

    // If validation fails, return error response
    if ($validator->fails()) {
        return response()->json([
            'success' => false,
            'message' => 'Validation Error',
            'errors' => $validator->errors()
        ], 422);
    }

    try {
        // Update complaint status
        ComplaintMaster::where('id', $request->complaint_id)->update([
            'assigned_reassigned_resolved' => '3',
            'complain_status' => '3'
        ]);

        // Get the last assigned user
        $complain_owner = ComplaintAssigned::where('complaint_id', $request->complaint_id)->first();

        // Fetch the complaint details
        $complaint = ComplaintMaster::where('id', $request->complaint_id)->first();

        if (!$complaint) {
            return response()->json([
                'success' => false,
                'message' => 'Complaint not found.'
            ], 404);
        }

        // Create complaint history
        $this->ComplaintHistory(new Request([
            'complain_no' => $complaint->complain_no,
            'last_complain_owner' => $complain_owner ? $complain_owner->assigned_user_id : $complaint->user_master_id,
            'current_complain_owner' => $complain_owner ? $complain_owner->assigned_user_id : $complaint->user_master_id,
            'remarks' => $request->remarks,
        ]));
        $comData = DB::table('complaint_master')->where('id', $request->complaint_id)->first();
        // $feedback_link = URL::temporarySignedRoute('FollowUPCall.feedbackshowbylink',now()->addHours(24),['complaint_no' => $complaint->complaint_no]);
        // $complaint->link = $feedback_link;
        $comAssignData = DB::table('users')->where('id', $request->assigned_user_id)->first();
        $message = 'Dear '.$comData->complainant_name.', Your complaint '.$comData->complain_no.' is now resolved. - DGVCL';
        $otp_mobile = $comData->mobile_no;

        

        Mail::to($comData->email)->send(new ComplaintFeedbackMail($complaint));
                    DB::table('email_sms_logs')->insert([
                        'email_sms' => $mesageText,
                        'user_send' => $complaint->complain_no,
                        'user_to' => $complaint->email,
                        'status' => 1, 
                        'mode' => 'Email',
                        'api_response' => 'success',
                    ]);
                    Log::info('Complaint Resolved email sent successfully! with Complaint ID: ' . ($complaint->complain_no ?? ''), [
                        'email' => $complaint->email,
                    ]);
        // Return success response
        return response()->json([
            'success' => true,
            'message' => 'Complaint resolved successfully'
        ], 200);
        
        // if(!empty($otp_mobile) && !empty($message)){
        //     $result = SmsService::sendAclgatewaySms($otp_mobile, $message);
        // }


    } catch (\Exception $e) {
        // Handle unexpected errors
        return response()->json([
            'success' => false,
            'message' => 'Something went wrong while resolving the complaint.',
            'error' => $e->getMessage()
        ], 500);
    }
}


    public function ComplaintHistory(Request $request)
    {

        // Validate the request data
        $request->validate([
            'complain_no' => 'required|string',
           // 'last_complain_owner' => 'required|integer',
           // 'current_complain_owner' => 'required|integer',
        ]);

        ComplaintHistory::create([
            'complain_no' => $request->complain_no,
            'last_complain_owner' => $request->last_complain_owner,
            'current_complain_owner' => $request->current_complain_owner,
            'remarks' => $request->remarks,
        ]);
    }



    public function vip_noto_consumers()
    {
            $vip_cons = VipNotoConsumer::orderBy('created_at', 'desc')->get();
            $userid=Auth::user()->id;
            $moduleid = Module::where('module_name', 'vip/notorious consumer')->first()->id ?? null;
            $userPermission = Userpermission::where('user_id', $userid)->where('module_id', $moduleid)->first();
        return view('vip.vipconsumers',compact('vip_cons','userid','moduleid','userPermission'));
    }

    //excel upload by tanya
    public function downloadFormat()
    {
        return Excel::download(new VipConsumerTemplateExport, 'vip_consumer_format.xlsx');
    }

    public function uploadExcel(Request $request)
    {
        $request->validate([
            'file' => 'required|mimes:xlsx,xls'
        ]);

        $import = new VipConsumerImport();

        Excel::import($import, $request->file('file'));

        $import->sendToDialer();

        return redirect()->route('vip_noto_consumers')->with([
            'success' => 'Upload completed',
            'inserted' => $import->inserted,
            'skipped' => $import->skipped,
            'dialer_response' => $import->dialerResponse,
            'dialer_error' => $import->dialerError
        ]);
    }




    public function ComplainStatus(Request $request)
        {
            $consumer_no= $request->consumer_no;

            $query = ComplaintMaster::query()->where('consumer_no', $consumer_no);
            $query->orderBy('complaint_master.id', 'desc');

            // Execute query
            $details = $query->get();
            // Add public URLs for each complaint image

            $details->transform(function ($complaint) {
                $imageUrls = [];
                if ($complaint->complaint_image) {
                    $images = explode(',', $complaint->complaint_image);
                    foreach ($images as $image) {
                        // Generate the correct public URL for each image
                        $imageUrls[] = asset($image); // 'complaints/complain_no/filename.jpg'
                    }
                }
                $complaint->image_urls = $imageUrls;
                return $complaint;
            });

            return response()->json($details);
        }

    // Brijesh Sharma
    public function getComplaintTATReportList(Request $request, ComplaintFilterService $filterService){
        $userId = Auth::user()->id;
        $userRoleId = Auth::user()->role_id;
        $query = DB::table('complaint_master as cm')
            ->select([
                'cm.*',
                DB::raw("DATE_FORMAT(cm.complain_date, '%d/%m/%Y %H:%i:%s') as complain_date")
            ]);
            // Trim and evaluate mobile number
            $mobile = trim($request->commobile);
            $length = Str::length($mobile);
            // Apply filters
            if ($request->from_date && $request->to_date) {
                // $from = $request->from_date . ' 00:00:00';
                // $to = $request->to_date . ' 23:59:59';
                $from = DateTime::createFromFormat('d/m/Y', $request->from_date)->format('Y-m-d').' 00:00:00';
                $to   = DateTime::createFromFormat('d/m/Y', $request->to_date)->format('Y-m-d') . ' 23:59:59';
                $query->whereBetween('cm.complain_date', [$from, $to]);
            }

            if ($request->honame) {
                $query->where('cm.ho_code', $request->honame);
            }
            if ($request->coname) {
                $query->where('cm.co_code', $request->coname);
            }
            if ($request->doname) {
                $query->where('cm.do_code', $request->doname);
            }
            if ($request->sdoname) {
                $query->where('cm.sdo_code', $request->sdoname);
            }

            // Mobile or Complaint No logic
            if ($mobile && $length == 10) {
                $query->where('cm.mobile_no', $mobile);
            } elseif ($mobile) {
                $query->where('cm.complain_no', $mobile);
            }
            $query = $filterService->applyRoleFilters($query, $userRoleId, $userId);
            // Paginate the results
            $complaintList = $query->orderByDesc('cm.id')->whereIn('cm.complain_status', [4])->paginate(10);

            // Format response data
            $datas = [];
            foreach ($complaintList as $complaint) {
                $newData = new \stdClass;
                $newData->complaintDetail = $complaint;

                $newData->complaintHistoryList = DB::table('complaint_history_detail')
                    ->select([
                        DB::raw("DATE_FORMAT(original_create_date, '%d/%m/%Y %H:%i:%s') as original_create_date")
                    ])
                    ->where('complain_no', $complaint->complain_no)
                    ->orderBy('id', 'desc')
                    ->first() ?? '';
                $newData->complaintHistoryAssign = DB::table('complaint_history_detail')
                    ->select([
                        DB::raw("DATE_FORMAT(original_create_date, '%d/%m/%Y %H:%i:%s') as original_Assign_date")
                    ])
                    ->where('complain_no', $complaint->complain_no)
                    ->orderBy('id', 'asc') // Get the first (oldest) entry
                    ->first();

                $newData->complaintFollowupList = DB::table('complaint_followup')
                        ->select([
                            DB::raw("DATE_FORMAT(closed_date, '%d/%m/%Y %H:%i:%s') as closed_date")
                        ])
                        ->where('complaint_master_pid', $complaint->id)
                        ->where('complaint_status', 4)
                        //->orderBy('id', 'desc')
                        ->first() ?? '';

                $datas[] = $newData;
            }
            $response = new \stdClass;
            $response->data = $datas;
        
        return view('complaint.complaintTATReport', compact('response','complaintList'));
        
    }
    public function getWebsiteAndMobileCompaintList(Request $request){
        //dd($id);
        $id=Auth::user()->id;
        $user_role_id = Auth::user()->role_id;
        $query = DB::table('complaint_master as cm')
            ->leftjoin('users', 'cm.user_master_id', '=', 'users.id')
            ->select([
                'cm.*',
                'users.name as user_name',
                DB::raw("DATE_FORMAT(cm.complain_date, '%d/%m/%Y %h:%i %p') as complain_date")
            ])->whereIn('cm.complaint_source', [2,3]);

        $mobile = trim($request->commobile);
        $length = Str::length($mobile);
        if ($request->from_date && $request->to_date) {
            // $from = $request->from_date . ' 00:00:00';
            // $to = $request->to_date . ' 23:59:59';
            $from = DateTime::createFromFormat('d/m/Y', $request->from_date)->format('Y-m-d').' 00:00:00';
            $to   = DateTime::createFromFormat('d/m/Y', $request->to_date)->format('Y-m-d') . ' 23:59:59';
        
            $query->whereBetween('cm.complain_date', [$from, $to]);
        }
        if ($request->honame) {
            $query->where('cm.ho_code', $request->honame);
        }
        if ($request->coname) {
            $query->where('cm.co_code', $request->coname);
        }
        if ($request->doname) {
            $query->where('cm.do_code', $request->doname);
        }
        if ($request->sdoname) {
            $query->where('cm.sdo_code', $request->sdoname);
        }
        if ($request->cStatus) {
            $query->where('cm.complain_status', $request->cStatus);
        }
        if ($mobile && $length == 10) {
            $query->where('cm.mobile_no', $mobile);
        } elseif ($mobile) {
            $query->where('cm.complain_no', $mobile);
        }
        // Final result
        
        $complaintList = $query->orderByDesc('cm.id')->paginate(10);
        
        $moduleid = Module::where('module_name', 'vip/notorious consumer')->first()->id ?? null;
        $userPermission = Userpermission::where('user_id', $id)->where('module_id', $moduleid)->first();

        return view('complaint.complaintWebsiteMobiledetails',
                   compact('id','user_role_id','complaintList'));

    }
    public function getWebsiteMobiledetails(Request $request)
    {
        $id= $request->id;
        //  dd($id);
        $status = $request->input('status');
        $complain_no = $request->input('complain_no');
        $mobile_no = $request->input('mobile_no');
        // Build the query
        $query = ComplaintMaster::query()
        ->leftJoin('complaint_assigned', 'complaint_master.id', '=', 'complaint_assigned.complaint_id')
        ->where(function($q) use ($id) {
            $q->whereIn('complaint_master.complaint_source', [2,3,4])
              ->orWhere('complaint_assigned.assigned_user_id', $id);
        })
        ->select('complaint_master.*', 'complaint_assigned.complaint_id', 'complaint_assigned.assigned_user_id');

    // $sql = vsprintf(str_replace('?', "'%s'", $query->toSql()), $query->getBindings());

    //      dd($sql);
    
        if ($status) {
            $query->where('complain_status', $status);
        }
    
        if ($complain_no) {
            $query->where('complain_no', 'like', "%$complain_no%");
        }
    
        if ($mobile_no) {
            $query->where('mobile_no', 'like', "%$mobile_no%");
        }

        $query->orderBy('complaint_master.id', 'desc');
    
        // Execute query
        $details = $query->get();

        // Add public URLs for each complaint image
    $details->transform(function ($complaint) {
        $imageUrls = [];
        if ($complaint->complaint_image) {
            $images = explode(',', $complaint->complaint_image);
            foreach ($images as $image) {
                $imageUrls[] = Storage::url('complaints/' . $complaint->complain_no . '/' . $image);
            }
        }
        $complaint->image_urls = $imageUrls;
        return $complaint;
    });
        //dd($details);
        return response()->json($details);
    }
    public function getCompaintList(Request $request){
        //dd($id);
        $query = DB::table('complaint_master as cm')
                ->select([
                    'cm.*',
                    DB::raw("DATE_FORMAT(cm.complain_date, '%d/%m/%Y %H:%i:%s') as complain_date")
                ]);
        $mobile = trim($request->commobile);
        $length = Str::length($mobile);
        if ($request->from_date && $request->to_date) {
            // $from = $request->from_date . ' 00:00:00';
            // $to = $request->to_date . ' 23:59:59';
            $from = DateTime::createFromFormat('d/m/Y', $request->from_date)->format('Y-m-d').' 00:00:00';
            $to   = DateTime::createFromFormat('d/m/Y', $request->to_date)->format('Y-m-d') . ' 23:59:59';
        
            $query->whereBetween('cm.complain_date', [$from, $to]);
        }
        if ($request->honame) {
            $query->where('cm.ho_code', $request->honame);
        }
        if ($request->coname) {
            $query->where('cm.co_code', $request->coname);
        }
        if ($request->doname) {
            $query->where('cm.do_code', $request->doname);
        }
        if ($request->sdoname) {
            $query->where('cm.sdo_code', $request->sdoname);
        }
        if ($request->c_type) {
            $query->where('cm.is_grievance', $request->c_type);
        }
        if ($mobile && $length == 10) {
            $query->where('cm.mobile_no', $mobile);
        } elseif ($mobile) {
            $query->where('cm.complain_no', $mobile);
        }
        $complaintList = $query->orderByDesc('cm.id')->whereIn('complain_status',[3])->paginate(10);

        $userid=Auth::user()->id;
        $moduleid = Module::where('module_name', 'vip/notorious consumer')->first()->id ?? null;
        $userPermission = Userpermission::where('user_id', $userid)->where('module_id', $moduleid)->first();

        return view('FollowUPCall.followuplist',compact('complaintList','userid','moduleid','userPermission'));

    }
    public function getClosedCompaintList(Request $request, ComplaintFilterService $filterService){
        //dd($id);
        $userId=Auth::user()->id;
        $userRoleId = Auth::user()->role_id;
        $query = DB::table('complaint_master as cm')
        ->select([
            'cm.*',
            DB::raw("DATE_FORMAT(cm.complain_date, '%d/%m/%Y %H:%i:%s') as complain_date")
        ]);
        $mobile = trim($request->commobile);
        $length = Str::length($mobile);
        if ($request->from_date && $request->to_date) {
            // $from = $request->from_date . ' 00:00:00';
            // $to = $request->to_date . ' 23:59:59';
            $from = DateTime::createFromFormat('d/m/Y', $request->from_date)->format('Y-m-d').' 00:00:00';
            $to   = DateTime::createFromFormat('d/m/Y', $request->to_date)->format('Y-m-d') . ' 23:59:59';
        
            $query->whereBetween('cm.complain_date', [$from, $to]);
        }
        if ($request->honame) {
            $query->where('cm.ho_code', $request->honame);
        }
        if ($request->coname) {
            $query->where('cm.co_code', $request->coname);
        }
        if ($request->doname) {
            $query->where('cm.do_code', $request->doname);
        }
        if ($request->sdoname) {
            $query->where('cm.sdo_code', $request->sdoname);
        }
        if ($mobile && $length == 10) {
            $query->where('cm.mobile_no', $mobile);
        } elseif ($mobile) {
            $query->where('cm.complain_no', $mobile);
        }
        $query = $filterService->applyRoleFilters($query, $userRoleId, $userId);

        $complaintList = $query->orderByDesc('cm.id')->whereIn('complain_status',[4])->paginate(10);
        
        $moduleid = Module::where('module_name', 'vip/notorious consumer')->first()->id ?? null;
        $userPermission = Userpermission::where('user_id', $userId)->where('module_id', $moduleid)->first();

        return view('FollowUPCall.closedcompaintlist',compact('complaintList','userId','moduleid','userPermission'));

    }
    public function getCustomerFeedbackList(Request $request, ComplaintFilterService $filterService){
        //dd($id);
        $userId = Auth::user()->id;
        $userRoleId = Auth::user()->role_id;
        $query = DB::table('complaint_master as cm')
            ->select([
                'cm.*','cFolllowp.rating','cFolllowp.remark','u.name as u_name',
                DB::raw("DATE_FORMAT(cFolllowp.closed_date, '%d/%m/%Y %H:%i:%s') as closed_date")
            ])->join('complaint_followup as cFolllowp', 'cm.id','=','cFolllowp.complaint_master_pid')
                ->join('users as u', 'cFolllowp.closed_by', '=', 'u.id');
            $mobile = trim($request->commobile);
            $length = Str::length($mobile);
            if ($request->from_date && $request->to_date) {
                // $from = $request->from_date . ' 00:00:00';
                // $to = $request->to_date . ' 23:59:59';
                $from = DateTime::createFromFormat('d/m/Y', $request->from_date)->format('Y-m-d').' 00:00:00';
                $to   = DateTime::createFromFormat('d/m/Y', $request->to_date)->format('Y-m-d') . ' 23:59:59';
            
                $query->whereBetween('cm.complain_date', [$from, $to]);
            }
            if ($request->honame) {
                $query->where('cm.ho_code', $request->honame);
            }
            if ($request->coname) {
                $query->where('cm.co_code', $request->coname);
            }
            if ($request->doname) {
                $query->where('cm.do_code', $request->doname);
            }
            if ($request->sdoname) {
                $query->where('cm.sdo_code', $request->sdoname);
            }
            if ($mobile && $length == 10) {
                $query->where('cm.mobile_no', $mobile);
            } elseif ($mobile) {
                $query->where('cm.complain_no', $mobile);
            }
        $query = $filterService->applyRoleFilters($query, $userRoleId, $userId);
        $complaintList = $query->orderByDesc('cm.id')->whereIn('cm.complain_status',[4])->paginate(10);

        $moduleid = Module::where('module_name', 'vip/notorious consumer')->first()->id ?? null;
        $userPermission = Userpermission::where('user_id', $userId)->where('module_id', $moduleid)->first();

        return view('customerFeedBack.customer-feed-list',compact('complaintList','userId','moduleid','userPermission'));


    }
    public function getCompaintDetails($id){
       
        $data = new \stdClass();
        $complaintdetails = DB::table('complaint_master')
                        ->select([
                            'complaint_master.*','lm.ho_name','lm.do_name','lm.co_name','lm.sdo_name','users.name','typc.name_en',
                            DB::raw("DATE_FORMAT(complaint_master.complain_date, '%d/%m/%Y %H:%i:%s') as complain_date")
                        ])
                        ->leftJoin('location_master as lm', function ($join) {
                            $join->on('complaint_master.co_code', '=', 'lm.co_code')
                                 ->on('complaint_master.do_code', '=', 'lm.do_code')
                                 ->on('complaint_master.sdo_code', '=', 'lm.sdo_code'); 
                        })
                        ->leftJoin('type_of_complaint as typc', 'complaint_master.complain_type_id','=','typc.id')
                        ->leftJoin('users','complaint_master.user_master_id','users.id')
                        ->where('complaint_master.id',$id)
                        ->first();
        if(!empty($complaintdetails)){
            $data->complaintdetail = $complaintdetails;
            // $complaint_historys = DB::table('complaint_history_detail as chd')
            //                 ->select('chd.*','lu.name as lname','lu.email as lemail','cu.name as cname','cu.email as cemail')
            //                 ->join('users as lu','chd.last_complain_owner','=','lu.id')
            //                 ->join('users as cu','chd.current_complain_owner','=','cu.id')
            //                 ->where('complain_no', $complaintdetails->complain_no)
            //                 ->orderby('id','desc')
            //                 ->get();
            $complaint_historys = DB::table('complaint_history_detail as chd')
                            ->select(
                                'chd.*',
                                'lu.name as lname',
                                'lu.email as lemail',
                                'cu.name as cname',
                                'cu.email as cemail',
                                'luex.sdo_code as lsdo_code',
                                'cuex.sdo_code as csdo_code',
                                'lsdo.sdo_name as lsdo_name',
                                'csdo.sdo_name as csdo_name',
                                DB::raw("DATE_FORMAT(chd.original_create_date, '%d/%m/%Y %H:%i:%s') as original_create_date")
                            )
                            ->join('users as lu', 'chd.last_complain_owner', '=', 'lu.id')
                            ->join('users as cu', 'chd.current_complain_owner', '=', 'cu.id')
                            
                            // Join user_extended for last user
                            ->leftJoin('user_extended as luex', 'luex.user_id', '=', 'lu.id')
                        
                            // Join user_extended for current user
                            ->leftJoin('user_extended as cuex', 'cuex.user_id', '=', 'cu.id')
                        
                            // Join location_master for last user's SDO
                            ->leftJoin('location_master as lsdo', 'lsdo.sdo_code', '=', 'luex.sdo_code')
                        
                            // Join location_master for current user's SDO
                            ->leftJoin('location_master as csdo', 'csdo.sdo_code', '=', 'cuex.sdo_code')

                            // Join follow_up for closed history
                            // ->leftJoin('complaint_followup as cf',)
                        
                            ->where('chd.complain_no', $complaintdetails->complain_no)
                            ->distinct()
                            ->orderBy('chd.id', 'desc')
                            ->get(); 

                            // dd($complaint_historys);

            $complaint_history_one = DB::table('complaint_history_detail as chd')
                                     ->select('chd.*','cu.name as assigned_user_name','lu.name as action_taken_by','ue.sdo_code','lm.sdo_name',DB::raw("DATE_FORMAT(chd.original_create_date, '%d/%m/%Y %H:%i:%s') as complain_date"))
                                     ->leftJoin('users as cu','chd.current_complain_owner','=','cu.id')
                                     ->leftJoin('users as lu','chd.last_complain_owner','=','lu.id')
                                     ->leftJoin('user_extended as ue','chd.current_complain_owner','=','ue.user_id')
                                     ->leftJoin('location_master as lm','ue.sdo_code','=','lm.sdo_code')
                                     ->where('chd.complain_no',$complaintdetails->complain_no)
                                     ->distinct()
                                    //  ->orderBy('chd.id','desc')
                                     ->get();

            $complaint_history_two = DB::table('follow_up_SDO as fus')
                                     ->select('fus.*','lu.name as action_taken_by','au.name as assigned_user_name',DB::raw("DATE_FORMAT(fus.followed_at, '%d/%m/%Y %H:%i:%s') as complain_date"))
                                     ->leftJoin('users as lu','fus.user_id', '=','lu.id')
                                     ->leftJoin('users as au','fus.assigned_user_id','=','au.id')
                                     ->where('fus.complain_no',$complaintdetails->complain_no)
                                     ->get();

            $complaint_history_three = DB::table('complaint_followup as cfu')
                                      ->select('cfu.*','lu.name as action_taken_by','au.name as assigned_user_name',DB::raw("DATE_FORMAT(cfu.closed_date, '%d/%m/%Y %H:%i:%s') as complain_date"))
                                      ->leftJoin('users as lu','cfu.closed_by', '=','lu.id')
                                      ->leftJoin('complaint_assigned as ca','ca.complaint_id','=','cfu.complaint_master_pid')
                                      ->leftJoin('users as au','ca.assigned_user_id','au.id')
                                     ->where('cfu.complaint_master_pid',$complaintdetails->id)
                                     ->get();

            // Combine all three collections
            $combined_history = $complaint_history_one
                ->merge($complaint_history_two)
                ->merge($complaint_history_three);

            $combined_history = $combined_history->sortByDesc('created_at')->values();
            $complaint_followup= DB::table('complaint_followup as cf')
                            ->select([
                                'cf.remark','cf.closed_date',
                                DB::raw("DATE_FORMAT(cf.closed_date, '%d/%m/%Y %H:%i:%s') as closed_date")
                            ])
                            ->where('cf.complaint_master_pid',$id)->first();

            $allcomplaint_followup_details =DB::table('complaint_followup as cf')
                                            ->leftJoin('users as u','cf.closed_by','u.id')
                            ->select([
                                'cf.remark','cf.closed_date','u.name',
                                DB::raw("DATE_FORMAT(cf.closed_date, '%d/%m/%Y %H:%i:%s') as closed_date")
                            ])
                            ->where('cf.complaint_master_pid',$id)->get();

            $followUpSDO = DB::table('follow_up_SDO as fs')
                        ->leftJoin('complaint_master as cm','fs.complain_no','cm.complain_no')
                        ->leftJoin('users as u','fs.user_id','u.id')
                        ->select('fs.user_id','fs.complain_no','u.name',
                        DB::raw("DATE_FORMAT(fs.followed_at, '%d/%m/%Y %H:%i:%s') as followed_at"))
                        ->where('cm.id',$id)
                        ->orderBy('fs.id', 'desc')->get();

            // $smartMeter = new SmartMeterApiService();
            // $smartMeterDetails = $smartMeter->getSmartMeterComplaintStatus($complaintdetails->hd_ticket_id,$complaintdetails->smo_ticket_id);
            // $smartMeterDetailsArray = $smartMeterDetails->getData(true);

            // dd($smartMeterDetailsArray);
            
            
            $data->complaint_history = $complaint_historys;
            $data->complaint_followup = $complaint_followup;
            $data->allcomplaint_followup = $allcomplaint_followup_details;
            $data->follow_up_SDO = $followUpSDO;
            $data->combined_history = $combined_history;

        }
        // dd($data->complaintdetail);
        return response()->json($data);

    }
    public function getCompaintDetails_25072025($id){
       
        $data = new \stdClass();
        $complaintdetails = DB::table('complaint_master')
                        ->select([
                            'complaint_master.*','lm.ho_name','lm.do_name','lm.co_name','lm.sdo_name',
                            'typc.name_en',
                            DB::raw("DATE_FORMAT(complaint_master.complain_date, '%d/%m/%Y %H:%i:%s') as complain_date")
                        ])
                        ->leftJoin('type_of_complaint as typc', 'complaint_master.complain_type_id','=','typc.id')
                        ->leftJoin('location_master as lm', function ($join) {
                            $join->on('complaint_master.co_code', '=', 'lm.co_code')
                                 ->on('complaint_master.do_code', '=', 'lm.do_code')
                                 ->on('complaint_master.sdo_code', '=', 'lm.sdo_code'); 
                        })
                        ->where('complaint_master.id',$id)
                        ->first();
        if(!empty($complaintdetails)){
            $data->complaintdetail = $complaintdetails;
            // $complaint_historys = DB::table('complaint_history_detail as chd')
            //                 ->select('chd.*','u.name as lname','u.email as lemail',
            //                     'cu.name as cname','cu.email as cemail',
            //                     DB::raw("DATE_FORMAT(chd.original_create_date, '%d/%m/%Y %H:%i:%s') as original_create_date")
            //                 )
            //                 ->join('users as u','chd.last_complain_owner','=','u.id')
            //                 ->join('user_extended as ue','chd.current_complain_owner','=','cu.id')
            //                 ->join('location_master as lm','chd.current_complain_owner','=','cu.id')
            //                 ->where('chd.complain_no', $complaintdetails->complain_no)
            //                 ->orderby('chd.id','desc')
            //                 ->get();
            $complaint_historys = DB::table('complaint_history_detail as chd')
                            ->select(
                                'chd.*',
                                'lu.name as lname',
                                'lu.email as lemail',
                                'cu.name as cname',
                                'cu.email as cemail',
                                'luex.sdo_code as lsdo_code',
                                'cuex.sdo_code as csdo_code',
                                'lsdo.sdo_name as lsdo_name',
                                'csdo.sdo_name as csdo_name',
                                DB::raw("DATE_FORMAT(chd.original_create_date, '%d/%m/%Y %H:%i:%s') as original_create_date")
                            )
                            ->join('users as lu', 'chd.last_complain_owner', '=', 'lu.id')
                            ->join('users as cu', 'chd.current_complain_owner', '=', 'cu.id')
                            // Join user_extended for last user
                            ->leftJoin('user_extended as luex', 'luex.user_id', '=', 'lu.id')
                            // Join user_extended for current user
                            ->leftJoin('user_extended as cuex', 'cuex.user_id', '=', 'cu.id')
                            // Join location_master for last user's SDO
                            ->leftJoin('location_master as lsdo', 'lsdo.sdo_code', '=', 'luex.sdo_code')
                            // Join location_master for current user's SDO
                            ->leftJoin('location_master as csdo', 'csdo.sdo_code', '=', 'cuex.sdo_code')
                            ->where('chd.complain_no', $complaintdetails->complain_no)
                            ->distinct()
                            ->orderBy('chd.id', 'desc')
                            ->get(); 
            
            $complaint_followup= DB::table('complaint_followup as cf')
                            ->select([
                                'cf.remark','cf.closed_date',
                                DB::raw("DATE_FORMAT(cf.closed_date, '%d/%m/%Y %H:%i:%s') as closed_date")
                            ])
                            ->where('cf.complaint_master_pid',$id)->first();
            
            $data->complaint_history = $complaint_historys;
            $data->complaint_followup = $complaint_followup;
        }
        //dd($data);
        return response()->json($data);

    }
    public function complaintFinalSubmit(Request $request){

        if ($request->status == 0) {
            
            $existing = DB::table('follow_up_attempt')
            ->where('complaint_master_pid', $request->pkID)
            ->first();
            if ($existing) {
                // If exists, increment follow_up_attempt
                DB::table('follow_up_attempt')
                    ->where('complaint_master_pid', $request->pkID)
                    ->increment('follow_up_attempt');
            } else {
                // Else insert new row with attempt = 1
                DB::table('follow_up_attempt')->insert([
                    'complaint_master_pid' => $request->pkID,
                    'follow_up_attempt' => 1,
                    'created_at' => now(), // Optional: if table has timestamps
                    'updated_at' => now(),
                ]);
            }
            return response()->json(['success' => 'User Didn\'t Pick up Call']);
        }
        // Validate the request data
        $validator = Validator::make($request->all(), [
            'status' => 'required',
            'rating' => 'required|integer|min:1|max:5',
            'remark' => 'required|string',
        ]);
        
        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()]);
        }
        // Get user ID
        $userid = Auth::user()->id;
        // Check if the complaint_master_pid already exists
        // $existingRecord = DB::table('complaint_followup')
        //     ->where('complaint_master_pid', $request->pkID)
        //     ->first();
        
        // if ($existingRecord) {
        //     return response()->json(['errors' => ['Record with this '.$request->pkID.' already exists.']]);
        // }
        DB::beginTransaction();
        try {
            DB::table('complaint_followup')->insert([
                'complaint_master_pid' => $request->pkID,
                'complain_no' => $request->status ?? '',
                'consumer_no' => $request->status ?? '',
                'mobile_no' => $request->status ?? '',
                'closed_by' => $userid,
                //'closed_date' => now(),
                'complaint_status' => $request->status,
                'rating' => $request->rating,
                'remark' => $request->remark,
            ]);
            $exists = DB::table('complaint_master')->where('id', $request->pkID)->exists();
            DB::table('complaint_master')->where('id', $request->pkID)->update(['complain_status' => 4]);
            DB::commit();
            $comData = DB::table('complaint_master')->where('id', $request->pkID)->first();
            $message = 'Dear '.$comData->complainant_name.', Your complaint '.$comData->complain_no.' is now resolved. - DGVCL';
            $otp_mobile = $comData->mobile_no;
            $consumer_email=$comData->email;
            $mesageText = 'Resolved';
            if(!empty($otp_mobile) && !empty($message)){
                $complaintNo = $comData->complain_no;
                $templateId = '1207174297712504678';
                $result = SmsService::sendAclgatewaySms($otp_mobile, $message, $mesageText, $complaintNo, $templateId);
            }

            try{
                if (!empty($consumer_email)) {
                    $complaintMailData = [
                        'id' => $comData->complain_no,
                        'customer_name' => $comData->complainant_name,
                        'status' => $mesageText,
                    ];
                    Mail::to($consumer_email)->send(new ComplaintResolvedMail($complaintMailData));
                    DB::table('email_sms_logs')->insert([
                        'email_sms' => $mesageText,
                        'user_send' => $comData->complain_no,
                        'user_to' => $consumer_email,
                        'status' => 1, 
                        'mode' => 'Email',
                        'api_response' => 'success',
                    ]);
                    Log::info('Complaint Resolved email sent successfully! with Complaint ID: ' . ($comData->complain_no ?? ''), [
                        'email' => $consumer_email,
                    ]);
                }
                } catch (\Exception $e) {
                    DB::table('email_sms_logs')->insert(['email_sms' => $mesageText, 
                    'user_send' => $complaint->complain_no,
                    'user_to' => $consumer_email,
                    'status' => 1, 
                    'mode' => 'Email',
                    'api_response' => $e->getMessage(),
                    ]);
                }
            return response()->json(['success' => 'Final saved successfully!']);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['errors' => ['Error occurred while saving rating.']]);
        }
        
    }   

    public function CompliantResolvedFRT(Request $request)
{
    $rules = [
        'complaint_id' => 'required|integer|exists:complaint_master,id',
        'remarks' => 'required|string',
        'status' => 'required|in:1,2', // 1 for resolved, 2 for reassigned
    ];

    // Apply additional validation rules only if status = 1 (Resolved)
    if ($request->status == 1) {
        $rules['photo_before'] = 'required|image|mimes:jpeg,png,jpg,gif|max:5120';
        $rules['photo_after'] = 'required|image|mimes:jpeg,png,jpg,gif|max:5120';
    }

    $validator = Validator::make($request->all(), $rules);

    if ($validator->fails()) {
        return response()->json(['errors' => $validator->errors()], 422);
    }

    $complaint = ComplaintMaster::find($request->complaint_id);

    if (!$complaint) {
        return response()->json(['error' => 'Complaint not found'], 404);
    }

    $complaint_no = $complaint->complain_no;

    // Define storage paths
    $complaintDirectory = public_path("complaints/{$complaint_no}");
    $frtDirectory = "{$complaintDirectory}/FRT";

    // Create directories if they don't exist
    if (!File::exists($complaintDirectory)) {
        File::makeDirectory($complaintDirectory, 0777, true);
    }

    if (!File::exists($frtDirectory)) {
        File::makeDirectory($frtDirectory, 0777, true);
    }

    // Store images only if status = 1
    if ($request->status == 1) {
        if ($request->hasFile('photo_before')) {
            $photoOneName = $request->file('photo_before')->getClientOriginalName();
            $request->file('photo_before')->move($frtDirectory, $photoOneName);
            $complaint->photo_before = $photoOneName;
        }

        if ($request->hasFile('photo_after')) {
            $photoTwoName = $request->file('photo_after')->getClientOriginalName();
            $request->file('photo_after')->move($frtDirectory, $photoTwoName);
            $complaint->photo_after = $photoTwoName;
        }

        $complaint->save();
    }

    // Get the last assigned user
    $complain_owner = ComplaintAssigned::where('complaint_id', $request->complaint_id)->first();

    if ($request->status == 1) {
        $this->ComplaintHistory(new Request([
            'complain_no' => $complaint_no,
            'last_complain_owner' => $complain_owner->assigned_user_id,
            'current_complain_owner' => $complain_owner->assigned_user_id,
            'remarks' => $request->remarks,
        ]));

        // Update complaint status
        ComplaintMaster::where('id', $request->complaint_id)->update([
            'assigned_reassigned_resolved' => '3',
            'complain_status' => '3'
        ]);
    } elseif ($request->status == 2) {
        $current_complain_owner = ComplaintHistory::where('complain_no', $complaint_no)->first();

        $this->ComplaintHistory(new Request([
            'complain_no' => $complaint_no,
            'last_complain_owner' => $complain_owner->assigned_user_id,
            'current_complain_owner' => $current_complain_owner->last_complain_owner,
            'remarks' => $request->remarks,
        ]));

        // Update or create assignment in complaint_assigned table
        ComplaintAssigned::updateOrCreate(
            ['complaint_id' => $request->complaint_id],
            ['assigned_user_id' => $current_complain_owner->last_complain_owner]
        );

        // Update complaint status
        ComplaintMaster::where('id', $request->complaint_id)->update([
            'assigned_reassigned_resolved' => '2',
            'complain_status' => '2'
        ]);
        $comData = DB::table('complaint_master')->where('id', $request->complaint_id)->first();
        $consumer_email = $comData->email;
        $complaintDate = $comData->complain_date;
        $comAssignData = DB::table('users')->where('id', $current_complain_owner->last_complain_owner)->first();
        $user_email=$comAssignData->email;
        $mesageText= 'Reassign';
        try {
            if(!empty($user_email)){
                $mesageText= 'Reassign';
                $complaintMailData = [
                    'id' => $comData->complain_no,
                    'customer_name' => $comAssignData->name,
                    'status' => $mesageText,
                ];
                
                Mail::to($user_email)->send(new AssignedDGVCLUserMail($complaintMailData));
                DB::table('email_sms_logs')->insert([
                    'email_sms' => $mesageText,
                    'user_send' => $comData->complain_no,
                    'user_to' => $user_email,
                    'status' => 1, 
                    'mode' => 'Email',
                    'api_response' => 'success',
                ]);
                Log::info('Complaint Assign User email sent successfully! with Complaint ID: ' . ($comData->complain_no ?? ''), ['email' => $user_email ?? '']);
                }
            } catch (\Exception $e) {
                DB::table('email_sms_logs')->insert(['email_sms' => $mesageText,
                'user_send' => $complaint->complain_no,
                'user_to' => $user_email,
                'status' => 1, 
                'mode' => 'Email',
                'api_response' => $e->getMessage(),
                ]);
            }
            try{
                if (!empty($consumer_email)) {
                    $mesageText= 'Reassign';
                    $complaintMailData = [
                        'id' => $comData->complain_no,
                        'customer_name' => $comData->complainant_name,
                        'status' => $mesageText,
                        'complaint_date' => $complaintDate,
                        'assigned_user' => $comAssignData->name,
                    ];
                    Mail::to($consumer_email)->send(new ComplaintAssignmentConsumerMail($complaintMailData));
                    DB::table('email_sms_logs')->insert([
                        'email_sms' => $mesageText,
                        'user_send' => $comData->complain_no,
                        'user_to' => $consumer_email,
                        'status' => 1, 
                        'mode' => 'Email',
                        'api_response' => 'success',
                    ]);
                    Log::info('Complaint Resolved email sent successfully! with Complaint ID: ' . ($comData->complain_no ?? ''), [
                        'email' => $consumer_email,
                    ]);
                }
                } catch (\Exception $e) {
                    DB::table('email_sms_logs')->insert(['email_sms' => $mesageText,
                        'user_send' => $comData->complain_no,
                        'user_to' => $consumer_email,
                        'status' => 1, 
                        'mode' => 'Email',
                        'api_response' => $e->getMessage(),
                    ]);
                }
                $message = 'Dear '.$comAssignData->name.', A new complaint '.$comData->complain_no.' has been assigned to you. Kindly check your panel and update the status. - DGVCL';
                $otp_mobile = $comAssignData->mobile_no;
                if(!empty($otp_mobile) && !empty($message)){
                    $mesageText= 'Reassign';
                    $complaintNo = $comData->complain_no;
                    $templateId = '1207174297542545313';
                    $result = SmsService::sendAclgatewaySms($otp_mobile, $message, $mesageText, $complaintNo, $templateId);
                }

    }

    return response()->json([
        'message' => 'Complaint updated successfully!',
        'photo_before' => $complaint->photo_before ?? null,
        'photo_after' => $complaint->photo_after ?? null,
        'success' => true,
    ], 200);
}

public function userwisereport(Request $request)
{
    // Fetch agents for the filter dropdown
    $agents = User::where('role_id', 4)->get();  
    $category = DB::table('categories')->whereNull('parent_id')->get();  

    // Pass the filters and agents to the view
    return view('complaint.userwisereport', compact('agents','category'));
}

public function exportreport(Request $request)
{
    //  dd($request->status);
    // Apply filters just like in the index method
    $query = ComplaintMaster::query();

    if ($request->has('from_date') && $request->from_date) {
        $query->whereDate('complain_date', '>=', $request->from_date);
    }

    if ($request->has('to_date') && $request->to_date) {
        $query->whereDate('complain_date', '<=', $request->to_date);
    }

    if ($request->has('status') && $request->status) {
        $query->where('complain_status', $request->status);
    }

    if ($request->has('agent_id') && $request->agent_id) {
        $query->where('user_master_id', $request->agent_id);
    }
    if ($request->has('category_id') && $request->category_id) {
        $query->where('category', $request->category_id);
    }

     //dd($query->toSql(), $query->getBindings());
    // Get the filtered data
    $complaints = $query->get(); 
    // dd($complaints);    
    // Export to Excel
    return Excel::download(new ComplaintsReportExport($complaints), 'complaints_report.xlsx');
}

    public function followUpSDO(Request $request)
    {
        $request->validate([
            'complain_no' => 'required|string',
            'remark' => 'nullable|string|max:200',
        ]);

        $assigned_user_id = DB::table('complaint_master as cm')
            ->leftJoin('complaint_assigned as ca', 'cm.id', '=', 'ca.complaint_id')
            ->where('cm.complain_no', $request->complain_no)
            ->select('ca.assigned_user_id')
            ->first();

        DB::table('follow_up_SDO')->insert([
            'user_id' => Auth::id(),
            'complain_no' => $request->complain_no,
            //'followed_at' => now(),
            'complaint_status' => '10',
            'assigned_user_id' => $assigned_user_id->assigned_user_id ?? null,
            'remarks' => $request->remark,
            //'created_at' => now(),
            //'updated_at' => now(),
        ]);

        return response()->json(['message' => 'Follow-up saved successfully']);
    }

    public function feedbackShowByLink(Request $request, $complaint_no)
    {
        // signed middleware already validated URL

    $complaint = DB::table('complaint_master')
        ->where('complain_no', $complaint_no)
        ->where('complain_status', 3) // ONLY Resolved
        ->first();

    if (!$complaint) {
        abort(404, 'Invalid or unresolved complaint');
    }

    // Prevent duplicate submission
    $alreadyExists = DB::table('complaint_followup')
        ->where('complaint_master_pid', $complaint->id)
        ->exists();

    if ($alreadyExists) {
        abort(403, 'Feedback already submitted');
    }

    return view('FollowUPCall.feedbackshowbylink');

    }

    public function feedbackSubmitByLink(Request $request, $complaint_no)
{
    if (! $request->hasValidSignature()) {
        abort(403, 'Invalid or expired link');
    }

    $request->validate([
        'rating' => 'required|integer|min:1|max:5',
        'remark' => 'required|string|max:500',
    ]);

    DB::transaction(function () use ($request, $complaint_no) {

        // Lock complaint row
        $complaint = DB::table('complaint_master')
            ->where('complain_no', $complaint_no)
            ->where('complain_status', 3)
            ->lockForUpdate()
            ->first();

        if (!$complaint) {
            abort(404);
        }

        // Final protection against duplicates
        $exists = DB::table('complaint_followup')
            ->where('complaint_master_pid', $complaint->id)
            ->exists();

        if ($exists) {
            abort(409, 'Feedback already submitted');
        }

        //  INSERT ONLY
        DB::table('complaint_followup')->insert([
            'complaint_master_pid' => $complaint->id,
            'rating' => $request->rating,
            'remark' => $request->remark,
            'closed_by' => 0, // User
            'complaint_status' => 4, // Closed
            'closed_date' => now(),
        ]);

        // Close or escalate complaint
        DB::table('complaint_master')
            ->where('id', $complaint->id)
            ->update([
                'complain_status' => 4, // Closed
            ]);
    });

    return view('login'); 
}

public function updateCallback(Request $request) {
    try {
        $complaint = ComplaintMaster::findOrFail($request->id);
        $complaint->callback_required = $request->callback_required;
        $complaint->save();
        return response()->json(['success' => true]);
    } catch (\Exception $e) {
        return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
    }
}

public function saveQaScore(Request $request)
{
    // Validation (important)
    $request->validate([
        'complaint_id'   => 'required',
        'qa_score'       => 'required',
        'agent_tone'      => 'required|integer|min:1|max:10',
        'professionalism' => 'required|integer|min:1|max:10',
        'clarity'         => 'required|integer|min:1|max:10',
        'empathy'         => 'required|integer|min:1|max:10',
    ]);

    DB::table('complaint_master')
        ->where('id', $request->complaint_id)
        ->update([
            'qa_score'        => $request->qa_score,
            'agent_tone'      => $request->agent_tone,
            'professionalism' => $request->professionalism,
            'clarity'         => $request->clarity,
            'empathy'         => $request->empathy,
            'updated_at'      => now()
        ]);

    return response()->json([
        'status' => 'success',
        'message' => 'QA Score saved successfully'
    ]);
}

}
