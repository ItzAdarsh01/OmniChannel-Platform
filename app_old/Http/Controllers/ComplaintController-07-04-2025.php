<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\ComplaintMaster;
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
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log;
use App\Services\Dgvclapi;
use App\Services\SmsService;
use App\Models\Faq;
use Illuminate\Support\Str;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\ComplaintsReportExport;
use DB;
use Auth;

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
        $faqs = Faq::all();
        $userid=Auth::user()->id;
        $moduleid = Module::where('module_name', 'faqs')->first()->id ?? null;

        return view('complaint.index',compact('faqs','userid','moduleid','consumer',
                    'consumer_complaints','payment_history','consumption_history',
                    'role_id','complaint_source','userPermission','numbertype','priorities'));
    }
    public function getConsumerDeatilsForComplaint(Request $request){
                if(!empty($request->urlnumber)){
                    $request['inputnumber'] =$request->urlnumber;
                }
                $rules = [
                    1 => ['digits' => 10, 'label' => 'Mobile No', 'rule' => 'numeric|digits:10|regex:/^[6-9]\d{9}$/'],
                    3 => ['digits' => 11, 'label' => 'Consumer No', 'rule' => 'numeric|digits:11'],
                    2 => ['digits' => 14, 'label' => 'Complaint No', 'rule' => 'alpha_num|min:14|max:20'], // Alphanumeric
                ];
                
                $dropValue = $request->drop_value;
                $ruleSet = $rules[$dropValue] ?? ['label' => 'Complaint No', 'rule' => 'alpha_num'];
                $inputLabel = $ruleSet['label'];
                $validationRule = $ruleSet['rule'];
                
                // Define validation rules
                $validationRules = [
                    'inputnumber' => 'required|' . $validationRule,
                    'drop_value' => 'required',
                ];
                
                // Custom messages
                $customMessages = [
                    'inputnumber.required' => "{$inputLabel} is required.",
                    'inputnumber.numeric' => "{$inputLabel} must be a number.",
                    'inputnumber.digits' => "{$inputLabel} must have exactly {$ruleSet['digits']} digits.",
                    'inputnumber.regex' => "{$inputLabel} must be a valid Indian mobile number.",
                    'inputnumber.alpha_num' => "{$inputLabel} must contain only letters and numbers.",
                    'inputnumber.min' => "{$inputLabel} must be at least {$ruleSet['digits']} characters.",
                    'inputnumber.max' => "{$inputLabel} may not be greater than 20 characters.",
                ];
                
                $validator = Validator::make($request->all(), $validationRules, $customMessages);
                
                if ($validator->fails()) {
                    return response()->json(['errors' => $validator->errors()]);
                }
                $length = Str::length($request->inputnumber);
                if($length ==10){
                    $dgvclapi = new Dgvclapi();
                    $consumerExit = $dgvclapi->getConsumerDetailbyMobile($request->inputnumber);
                }
                if($consumerExit['errorcode'] ==0){
                    return response()->json(['errors' => [$consumerExit['messages']]]);
                }elseif($consumerExit['errorcode'] ==99){
                    $customerDetails = Dgvclapi::dgvclConsumerDetailsApi($consumerExit['data']['ConsumerNo']);
                    $billinghistorys = Dgvclapi::BillingHistory($consumerExit['data']['ConsumerNo']);
                    $dgvclAreaOutageApi = Dgvclapi::dgvclAreaOutageApi($consumerExit['data']['ConsumerNo']);
                }else{
                    
                }
                // Fetch Technical Details
                if (!empty($customerDetails)) {
                    $sdoCode = $customerDetails[0]['LT_LOC_CODE'] ?? null;
                    $frtbillingtechnical = DB::table('user_extended')->where('sdo_code', $sdoCode)->get();
                    $hodocosdoName = DB::table('location_master_updated')->where('sdo_code', $sdoCode)->first();
                    foreach($frtbillingtechnical as $frtbillingtechnicals){
                        $frtbillingtechnicaldetail = $frtbillingtechnical ? DB::table('users as u')->select('u.*','rl.role')
                                                                    ->join('role as rl','u.role_id','=','rl.id')
                                                                    ->where('u.id', $frtbillingtechnicals->user_id)
                                                                    ->first() : null;
                    $Userldetail[] =$frtbillingtechnicaldetail;
                    }
                } else {
                    $frtbillingtechnicaldetail = null;
                }
                
                $getMappedConsumerNo = DB::table('user_consumer_no_mapping')->where('mobile_no',$request->input('inputnumber'))->get();
                $data = new \stdClass;
                $data->getMappedConsumerNo = $getMappedConsumerNo;
                $data->consumer_complaint =$consumer_complaints??'';
                $data->consumerDetail = $customerDetails??'';
                $data->hodocosdoName = $hodocosdoName??'';
                $data->billinghistory = $billinghistorys??'';
                $data->dgvclAreaOutageApi = $dgvclAreaOutageApi??'';
                $data->frtbillingtechnicaldetail = $frtbillingtechnicaldetail??'';
                $data->success = true;

                return response()->json($data);
    }
    //Brijesh Sharma
    public function getLastComplaintList(Request $request){
       
            $mobile = '';
            $complaintNum = '';
            $consumerNumber = '';
            $consumer_complaints='';
            $getConsumerNo = '';
            $firstThree = substr($request->inputnumber, 0, 3);
           
            if(!empty($request->urlnumber)){
                $request['inputnumber'] =$request->urlnumber;
            }
            if($request->drop_value == 1){
                $validation = '|numeric|digits:10';
                $mesg = 'Mobile No is required.';
                $mesg1 = 'Mobile No must be a number.';
                $mesg2 = 'Mobile No must have exactly 10 digits. I think it'.'s'.' a Consumer Number.';
            }elseif($request->drop_value == 3){
                $validation = '|numeric|digits:11';
                $mesg = 'Consumer No is required.';
                $mesg1 = 'Consumer No must be a number.';
                $mesg2 = 'Consumer No must have exactly 11 digits.';
            }else{
                $validation = '';
                $mesg = 'Complaint No is required.';
                $mesg1 = 'Complaint No must be a number.';
                $mesg2 = 'Complaint No must have exactly 11 digits.';
            }
            $validator = Validator::make($request->all(), [
                'inputnumber' => 'required'.$validation,
                'drop_value' => 'required',
            ],[
                'inputnumber.required' => $mesg,
                'inputnumber.numeric' => $mesg1,
                'inputnumber.digits' => $mesg2,
            ]);
            if ($validator->fails()) {
                return response()->json(['errors' => $validator->errors()]);
            }
            $length = Str::length($request->inputnumber);
            if($length == 11){
                $consumerExit = Dgvclapi::dgvclConsumerVerifyApi($request->inputnumber);
                if(empty($consumerExit[0]['CONS_NO'])){
                    if ($consumerExit[0]==false || $consumerExit['success'] == false || $consumerExit['statusCode'] == 400) {
                        return response()->json([
                            'success' => false,
                            'errors' => ['Consumer Number does not exist!'],
                        ], 500);
                    }
                }
            }else{
                $consumerExit =[];
            }
            if (!empty($request->input('inputnumber')) && $request->drop_value == 1) {
                $getMappedConsumerNo = DB::table('user_consumer_no_mapping')->where('mobile_no',$request->input('inputnumber'))->count();
            }else{
                $getMappedConsumerNo = 0;
            }
            if($getMappedConsumerNo ==1 || $getMappedConsumerNo ==0){
                // Check if input number is provided and set mobile number based on drop_value
                if (!empty($request->input('inputnumber')) && $request->drop_value == 1) {
                    $mobile = $request->input('inputnumber');
                } else {
                    // Use the URL number if the mobile is not provided in input
                    if($request->drop_value !=2 && $request->drop_value !=3){
                        $mobile = $request->urlnumber;
                    }
                }
                // If drop_value is 2, use complaint number
                if ($request->drop_value == 2) {
                    $complaintNum = $request->input('inputnumber');
                }
                // If drop_value is 3, use consumer number
                if ($request->drop_value == 3) {
                    $consumerNumber = $request->input('inputnumber');
                }
                // Retrieve consumer and VIP/Noto consumer details
                $consumer = UserRegistrationMaster::where('mobile_no', $mobile)->get();
                $nocheck = VipNotoConsumer::where('mobile_no', $mobile)->get();
                $numbertype = $nocheck->pluck('type')->first();
                if(!empty($mobile)){
                    //$getConsumerNo = DB::table('user_consumer_no_mapping')->where('mobile_no',$mobile)->value('consumer_no');
                    $dgvclapi = new Dgvclapi();
                    $consumerExit = $dgvclapi->getConsumerDetailbyMobile($mobile);
                    $getConsumerNo =$consumerExit['data']['ConsumerNo'];
                }else{
                    $getConsumerNo = DB::table('user_consumer_no_mapping')->where('mobile_no',$mobile)->value('consumer_no');
                }
                if(!empty($complaintNum)){
                    $getConsumerNos = DB::table('complaint_master')->where('complain_no',$complaintNum)->value('consumer_no');
                }else{
                    $getConsumerNos = '';
                }
                // Fetch complaints if mobile, complaint number, or consumer number is available
                if ($mobile || $complaintNum || $consumerNumber) {
                    $consumer_complaints = ComplaintMaster::query()
                        ->when($mobile, fn ($q) => $q->where('mobile_no', $mobile))
                        ->when($complaintNum, fn ($q) => $q->orWhere('complain_no', $complaintNum))
                        ->when($consumerNumber, fn ($q) => $q->orWhere('consumer_no', $consumerNumber))
                        ->get();
                } else {
                    $consumer_complaints = collect(); // Empty Collection
                }

                $lookupConsumerNo = $consumerNumber ?: $getConsumerNo ?: $getConsumerNos;
                if (!empty($lookupConsumerNo)) {
                    $customerDetails = Dgvclapi::dgvclConsumerDetailsApi($lookupConsumerNo);
                    $billinghistorys = Dgvclapi::BillingHistory($lookupConsumerNo);
                    $dgvclAreaOutageApi = Dgvclapi::dgvclAreaOutageApi($lookupConsumerNo);
                }
                 // Fetch Technical Details
                if (!empty($customerDetails)) {
                    $sdoCode = $customerDetails[0]['LT_LOC_CODE'] ?? null;
                    $frtbillingtechnical = DB::table('user_extended')->where('sdo_code', $sdoCode)->get();
                    $hodocosdoName = DB::table('location_master_updated')->where('sdo_code', $sdoCode)->first();
                    foreach($frtbillingtechnical as $frtbillingtechnicals){
                        $frtbillingtechnicaldetail = $frtbillingtechnical ? DB::table('users as u')->select('u.*','rl.role')
                                                                    ->join('role as rl','u.role_id','=','rl.id')
                                                                    ->where('u.id', $frtbillingtechnicals->user_id)
                                                                    ->first() : null;
                    $Userldetail[] =$frtbillingtechnicaldetail;
                    }
                } else {
                    $frtbillingtechnicaldetail = null;
                }
                $data = new \stdClass;
                $data->consumer_complaint =$consumer_complaints;
                $data->consumerDetail = $customerDetails??'';
                $data->hodocosdoName = $hodocosdoName??'';
                $data->billinghistory = $billinghistorys??'';
                $data->frtbillingtechnicaldetail = $Userldetail??'';
                $data->dgvclAreaOutageApi = $dgvclAreaOutageApi??'';
                $data->getMappedConsumerNo = 0;
                $data->success = true;
            }else{
                $getMappedConsumerNo = DB::table('user_consumer_no_mapping')->where('mobile_no',$request->input('inputnumber'))->get();
                $data = new \stdClass;
                $data->getMappedConsumerNo = $getMappedConsumerNo;
                $data->consumer_complaint =$consumer_complaints??'';
                $data->consumerDetail = $customerDetails??'';
                $data->hodocosdoName = $hodocosdoName??'';
                $data->billinghistory = $billinghistorys??'';
                $data->dgvclAreaOutageApi = $dgvclAreaOutageApi??'';
                $data->frtbillingtechnicaldetail = $frtbillingtechnicaldetail??'';
                $data->success = true;
            }
            return response()->json($data);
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

    public function registerComplaint(Request $request)
    {

        $id = Auth::check() ? Auth::user()->id : null;
        // dd($id);
        
        if($request->category =='New connection'){
            $request['consumer_no'] = '00000';
        }else{
            $request['consumer_no'] = $request->consumer_no;
        }
        
         // Custom error messages
        $messages = [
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
            'description.max' => 'Description cannot exceed 100 characters.',
        ];

       //Validate the request
        $validator = Validator::make($request->all(), [
            'category' =>'required|string',
            'subcategory' =>'required|string',
            'district' =>'required|string',
            'taluka' => 'required|string',
            'area' => 'required|string',
            'complainant_name' => 'required|string',
            'mobile_no' => 'required|numeric|digits:10',
            'location' =>'required|string|max:100',
            'complaint_source' => 'required|integer',
            //'consumer_no' =>'required|numeric|digits:11',
            'description' =>'required|string|max:100',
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
            $complain_status = '1';
            if($request->disposition == 3){
            $complain_status = '3';
            }

            // Generate the complaint number based on current time + complaint ID
            $complain_no = generateNumericUUID();

            $complaint = ComplaintMaster::create([
                // 'self_complaint' => $request->self_complaint,
                'description' => $request->description,
                'consumer_no' => $request->consumer_no,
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
                //this value will be received using api
                // 'ho_code' =>'1',
                // 'co_code' => '34',
                // 'do_code' =>'22',
                // 'sdo_code' =>'58',
                'is_grievance' => $request->is_grievance,
                'assigned_reassigned_resolved' => $request->disposition,
                'complain_status' => $complain_status,
                'user_master_id' => $request->user_master_id ? $request->user_master_id : $id,
                'user_role_id' => $request->user_role_id,
                'complaint_priority' => $request->complaint_priority,
                'complain_no' =>$complain_no,
                'smart_meter_status' => $request->smart_meter_status??'N',
            ]);

            $getArea = Location_master::where('area',$request->area)->first();
            // $getArea = Location_master::where('district',$request->district)->where('taluka',$request->taluka)->where('area',$request->area)->first();

            if ($getArea) {
                $hoCode = $getArea->ho_code;
                $coCode = $getArea->co_code;
                $doCode = $getArea->do_code;
                $sdoCode = $getArea->sdo_code;
    
                $complaint->update([
                    'ho_code' => $hoCode,
                    'co_code' => $coCode,
                    'do_code' => $doCode,
                    'sdo_code' => $sdoCode,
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
            $mobile_no = $request->mobile_no;
            $complaintNo = $complain_no;
            $mesageText = 'New Complaint';
            $message = 'Dear '.$request->complainant_name.', Your complaint is successfully registered with us. Your complaint number is '.$complain_no.'. Thank You - DGVCL';
            $result = SmsService::sendAclgatewaySms($mobile_no, $message, $mesageText, $complaintNo);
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

        $id = Auth::check() ? Auth::user()->id : null;
        $validator = Validator::make($request->all(), [
            // 'consumer_no' =>'required|string',
            'category' =>'required|string',
            'subcategory' =>'required|string',
            'district' =>'required|string',
            'taluka' => 'required|string',
            'area' => 'required|string',
            'complainant_name' => 'required|string',
            'mobile_no' => 'required|string|max:10',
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
            // $complain_no = 'CMP' . str_pad(mt_rand(1, 999), 3, '0', STR_PAD_LEFT);
            $selfComplaint = $request->self_complaint ? 1 : 0;
            $complain_no = generateNumericUUID();

            $complaint = ComplaintMaster::create([
                'self_complaint' => $selfComplaint,
                'description' => $request->description,
                'consumer_no' => $request->consumer_no,
                'category' => $request->category,
                'subcategory' => $request->subcategory,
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
                'ho_code' =>'1',
                'co_code' => '34',
                'do_code' =>'22',
                'sdo_code' =>'58',
                'user_master_id' => $request->id ? $request->id : $id,
                'user_role_id' => $request->user_role_id,
                'complaint_priority' => $request->complaint_priority,
                'complain_no' =>$complain_no,
                
            ]);

            $getArea = Location_master::where('area',$request->area)->first();

            if ($getArea) {
                $hoCode = $getArea->ho_code;
                $coCode = $getArea->co_code;
                $doCode = $getArea->do_code;
                $sdoCode = $getArea->sdo_code;

                $complaint->update([
                    'ho_code' => $hoCode,
                    'co_code' => $coCode,
                    'do_code' => $doCode,
                    'sdo_code' => $sdoCode,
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
                $mesageText = 'New Complaint';
                $message = 'Dear '.$request->complainant_name.', Your complaint is successfully registered with us. Your complaint number is '.$complain_no.'. Thank You - DGVCL';
                $result = SmsService::sendAclgatewaySms($mobile_no, $message, $mesageText, $complaintNo);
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
    $categories = Category::whereNull('parent_id') // Fetch only top-level categories
        ->where('status', 1) // Filter where status is 1
        ->with('subcategories') // Eager load the subcategories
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

        if ($complaint) {
            $this->ComplaintHistory(new Request([
                'complain_no' => $complaint->complain_no,
                'last_complain_owner' => $complaint->user_master_id,
                'current_complain_owner' => $request->assigned_user_id,
            ]));
        }

        // Return success response
        return response()->json([
            'success' => true,
            'message' => 'Complaint assigned successfully',
        ], 200);
        $comData = DB::table('complaint_master')->where('id', $request->complaint_id)->first();
        $comAssignData = DB::table('users')->where('id', $request->assigned_user_id)->first();
        $message = 'Dear '.$comAssignData->name.', A new complaint '.$comData->complain_no.' has been assigned to you. Kindly check your panel and update the status. - DGVCL';
        $otp_mobile = $comAssignData->mobile_no;
        if(!empty($otp_mobile) && !empty($message)){
            $result = SmsService::sendAclgatewaySms($otp_mobile, $message);
        }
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

        // Return success response
        return response()->json([
            'success' => true,
            'message' => 'Complaint reassigned successfully',
        ], 200);
        $comData = DB::table('complaint_master')->where('id', $request->complaint_id)->first();
        $comAssignData = DB::table('users')->where('id', $request->assigned_user_id)->first();
        $message = 'Dear '.$comAssignData->name.', A new complaint '.$comData->complain_no.' has been assigned to you. Kindly check your panel and update the status. - DGVCL';
        $otp_mobile = $comAssignData->mobile_no;
        if(!empty($otp_mobile) && !empty($message)){
            $result = SmsService::sendAclgatewaySms($otp_mobile, $message);
        }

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
        $comAssignData = DB::table('users')->where('id', $request->assigned_user_id)->first();
        $message = 'Dear '.$comData->complainant_name.', Your complaint '.$comData->complain_no.' is now resolved. - DGVCL';
        $otp_mobile = $comData->mobile_no;
        // Return success response
        return response()->json([
            'success' => true,
            'message' => 'Complaint resolved successfully'
        ], 200);
        
        if(!empty($otp_mobile) && !empty($message)){
            $result = SmsService::sendAclgatewaySms($otp_mobile, $message);
        }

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
            $vip_cons = VipNotoConsumer::all();
            $userid=Auth::user()->id;
            $moduleid = Module::where('module_name', 'vip/notorious consumer')->first()->id ?? null;
            $userPermission = Userpermission::where('user_id', $userid)->where('module_id', $moduleid)->first();
        return view('vip.vipconsumers',compact('vip_cons','userid','moduleid','userPermission'));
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
    public function getComplaintTATReportList(){
        $userid = Auth::user()->id;
        $roleid = Auth::user()->role_id;

        $complaintList = ComplaintMaster::where('complain_status', 4)->get(); 

        // Condition to filter complaints based on co_code and do_code for role_id 13
    if ($roleid == 13) {
        $co_do_code_details = UserExtended::where('user_id', $userid)->first();
        $co_code = $co_do_code_details->co_code;
        $do_code = $co_do_code_details->do_code;

        if ($co_code != null && $do_code != null) {
            $complaintList = ComplaintMaster::where('complain_status', 4)
                ->where('co_code', $co_code)
                ->where('do_code', $do_code)
                ->get();
        } elseif ($co_code != null && $do_code == null) {
            $complaintList = ComplaintMaster::where('complain_status', 4)
                ->where('co_code', $co_code)
                ->get();
        }
    }
    //
        $datas = []; // 
        
        foreach ($complaintList as $complaintLists) {
            $newData = new \stdClass;
            $newData->complaintDetail = $complaintLists;
        
            $complaintHistory = DB::table('complaint_history_detail')
                ->where('complain_no', $complaintLists->complain_no)
                ->orderBy('id', 'desc')
                ->first();
        
            $complaintFollowup = DB::table('complaint_followup')
                ->where('complaint_master_pid', $complaintLists->id)
                ->where('complaint_status', 4)
                ->orderBy('id', 'desc')
                ->first();
        
            $newData->complaintHistoryList = $complaintHistory ?? ''; 
            $newData->complaintFollowupList = $complaintFollowup ?? '';
        
            $datas[] = $newData; // 
        }
        
        $data = new \stdClass;
        $data->data = $datas;
        
        return view('complaint.complaintTATReport', ['data' => $data]);
        
    }
    public function getWebsiteAndMobileCompaintList(){
        //dd($id);
        $id=Auth::user()->id;
        $user_role_id = Auth::user()->role_id;

        return view('complaint.complaintWebsiteMobiledetails',compact('id','user_role_id'));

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
    public function getCompaintList(){
        //dd($id);
        $complaintList = DB::table('complaint_master')->select('*')->whereIn('complain_status',[3])->get();
        $userid=Auth::user()->id;
        $moduleid = Module::where('module_name', 'vip/notorious consumer')->first()->id ?? null;
        $userPermission = Userpermission::where('user_id', $userid)->where('module_id', $moduleid)->first();

        return view('FollowUPCall.followuplist',compact('complaintList','userid','moduleid','userPermission'));

    }
    public function getClosedCompaintList(){
        //dd($id);
            $complaintList = DB::table('complaint_master')->select('*')->whereIn('complain_status',[4])->get();
            $userid=Auth::user()->id;
            $roleid =Auth::user()->role_id;
            //-----------------------------------------------------------
            //update to show closded complaint based on co_code and do_code 
            if($roleid ==13)
            {
                $co_do_code_details = UserExtended::where('user_id', $userid)->first();
                $co_code = $co_do_code_details->co_code;
                $do_code = $co_do_code_details->do_code;
                // dd($co_code,$do_code);
                //for division_user with co_code and do_code
                if($co_code !=null && $do_code!=null)
                {
                    $complaintList = DB::table('complaint_master')->select('*')->whereIn('complain_status',[4])->where('co_code',$co_code)->where('do_code',$do_code)->get();
                
                }
                //for circle_user with only co_code
                elseif($co_code!=null && $do_code==null)
                {
                    $complaintList = DB::table('complaint_master')->select('*')->whereIn('complain_status',[4])->where('co_code',$co_code)->get();
                }
            }
    
            //------------------------------------------------------------------
            $moduleid = Module::where('module_name', 'vip/notorious consumer')->first()->id ?? null;
            $userPermission = Userpermission::where('user_id', $userid)->where('module_id', $moduleid)->first();
    
            return view('FollowUPCall.closedcompaintlist',compact('complaintList','userid','moduleid','userPermission'));

    }
    public function getCustomerFeedbackList(){
        //dd($id);
        $userid = Auth::user()->id;
        $roleid = Auth::user()->role_id;
        $complaintList = DB::table('complaint_master as cmas')
                        ->select('cmas.*','cFolllowp.rating','cFolllowp.remark')
                        ->join('complaint_followup as cFolllowp', 'cmas.id','=','cFolllowp.complaint_master_pid')
                        ->whereIn('cmas.complain_status',[4])
                        ->orderby('cFolllowp.id','desc')
                        ->get();
                        if ($roleid == 13) {
                            $co_do_code_details = UserExtended::where('user_id', $userid)->first();
                            $co_code = $co_do_code_details->co_code;
                            $do_code = $co_do_code_details->do_code;
                            
                            if ($co_code != null && $do_code != null) {
                                $complaintList = DB::table('complaint_master as cmas')
                                                ->select('cmas.*', 'cFolllowp.rating', 'cFolllowp.remark')
                                                ->join('complaint_followup as cFolllowp', 'cmas.id', '=', 'cFolllowp.complaint_master_pid')
                                                ->whereIn('cmas.complain_status', [4])
                                                ->where('cmas.co_code', $co_code)
                                                ->where('cmas.do_code', $do_code)
                                                ->orderby('cFolllowp.id', 'desc')
                                                ->get();
                            } elseif ($co_code != null && $do_code == null) {
                                $complaintList = DB::table('complaint_master as cmas')
                                                ->select('cmas.*', 'cFolllowp.rating', 'cFolllowp.remark')
                                                ->join('complaint_followup as cFolllowp', 'cmas.id', '=', 'cFolllowp.complaint_master_pid')
                                                ->whereIn('cmas.complain_status', [4])
                                                ->where('cmas.co_code', $co_code)
                                                ->orderby('cFolllowp.id', 'desc')
                                                ->get();
                            }
                        }
        $moduleid = Module::where('module_name', 'vip/notorious consumer')->first()->id ?? null;
        $userPermission = Userpermission::where('user_id', $userid)->where('module_id', $moduleid)->first();

        return view('customerFeedBack.customer-feed-list',compact('complaintList','userid','moduleid','userPermission'));


    }
    public function getCompaintDetails($id){
       
        $data = new \stdClass();
        $complaintdetails = DB::table('complaint_master')->select('*')->where('id',$id)->first();
        if(!empty($complaintdetails)){
            $data->complaintdetail = $complaintdetails;
            $complaint_historys = DB::table('complaint_history_detail as chd')
                            ->select('chd.*','lu.name as lname','lu.email as lemail','cu.name as cname','cu.email as cemail')
                            ->join('users as lu','chd.last_complain_owner','=','lu.id')
                            ->join('users as cu','chd.current_complain_owner','=','cu.id')
                            ->where('complain_no', $complaintdetails->complain_no)
                            ->orderby('id','desc')
                            ->get();
            
            $complaint_followup= DB::table('complaint_followup as cf')
                            ->select('cf.remark','cf.closed_date')
                            ->where('cf.complaint_master_pid',$id)->first();
            
            $data->complaint_history = $complaint_historys;
            $data->complaint_followup = $complaint_followup;
        }
       // dd($data);
        return response()->json($data);

    }
    public function complaintFinalSubmit(Request $request){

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
        $existingRecord = DB::table('complaint_followup')
            ->where('complaint_master_pid', $request->pkID)
            ->first();
        
        if ($existingRecord) {
            return response()->json(['errors' => ['Record with this '.$request->pkID.' already exists.']]);
        }
        DB::beginTransaction();
        try {
            DB::table('complaint_followup')->insert([
                'complaint_master_pid' => $request->pkID,
                'complain_no' => $request->status ?? '',
                'consumer_no' => $request->status ?? '',
                'mobile_no' => $request->status ?? '',
                'closed_by' => $userid,
                'closed_date' => now(),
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
                $result = SmsService::sendAclgatewaySms($otp_mobile, $message, $mesageText, $complaintNo);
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

}
