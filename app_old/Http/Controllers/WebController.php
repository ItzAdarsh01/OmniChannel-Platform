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
use App\Models\UserConsumerNoMapping;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\File;
use App\Models\VipNotoConsumer;
use App\Services\SmsService;
use App\Mail\ComplaintRegisterMail;
use Illuminate\Support\Facades\Mail;
use App\Services\Dgvclapi;
use App\Models\Faq;
use DB;
use Auth;
use Carbon\Carbon;


class WebController extends Controller
{
    public function WebLoginComplaintRegister(Request $request)
    {
        //Validate the request
    //   dd($request->all());
     $validator = Validator::make($request->all(), [
        // 'consumer_no' =>'required|string',
        'type_of_complaint' => 'required|numeric',
        'category' =>'required|string',
        'subcategory' =>'required|string',
        'district' =>'required|string',
        'taluka' => 'required|string',
        'area' => 'required|string',
        'complainant_name' => 'required|string',
        'mobile_no' => 'required|numeric',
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

        $selfComplaint = $request->self_complaint ? 1 : 0;
        $complain_no = generateNumericUUID();
        // $getArea = Location_master::where('area',$request->area)->first();
        if(!empty($request->consumer_no))
        {
            $getSdoCode = substr($request->consumer_no, 0, 3);
            $getArea = DB::table('location_master')->where('sdo_code', $getSdoCode)->first();
        }
        else
        {
            $getArea = Location_master::where('area',$request->area)->first();
        }
        $complaint = ComplaintMaster::create([
            'self_complaint' => $selfComplaint,
            'consumer_no' => $request->consumer_no,
            'complain_type_id' => $request->type_of_complaint,
            'category' => $request->category,
            'subcategory' => $request->subcategory,
            'district' =>$request->district,
            'taluka' =>$request->taluka,
            'area' => $request->area,
            'complainant_name' => $request->complainant_name,
            'mobile_no' =>$request->mobile_no,
            'email' =>$request->email??'',
            'exact_location' =>$request->location,
            'latitude' =>$request->latitude,
            'longitude' =>$request->longitude,
            'complaint_source' =>$request->complaint_source,
            'description' => $request->description,
            'ho_code' =>$getArea->ho_code ?? 'lcw',
            'co_code' => $getArea->co_code ?? 'lcw',
            'do_code' =>$getArea->do_code ?? 'lcw',
            'sdo_code' =>$getArea->sdo_code ?? 'lcw',
            'user_master_id' => 999999,
            'user_role_id' => '1',
            'complaint_priority' => $request->complaint_priority,
            'complain_no' =>$complain_no,
            'complaint_from' => '',
            
        ]);
 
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
         
         try{
            if(!empty($request->email)){
                $complaintMailData = [
                    'id' => $complain_no,
                    'customer_name' => $request->complainant_name,
                    'category' => $request->category??'',
                    'subcategory' => $request->subcategory??'',
                    'status' => 'Open',
                    'remarks' => $request->description??''
                ];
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
            // $message = 'Dear '.$request->complainant_name.', Your complaint is successfully registered with us. Your complaint number is '.$complain_no.'. Thank You - DGVCL';
            // $result = SmsService::sendAclgatewaySms($mobile_no, $message, $mesageText, $complaintNo);
            $feedback_no = '02613606845';
            $message = 'Dear ' . $request->complainant_name .', Your complaint has been successfully registered. Complaint No.: ' .$complain_no . ' Thank you for contacting DGVCL. After your complaint is resolved, your valuable feedback will be collected through ' . $feedback_no .'. - DGVCL Customer Care Centre';
            $templateId = '1207175454099238500';
            $result = SmsService::sendPinnacleSms($mobile_no, $message, $mesageText, $complaintNo, $templateId);
        }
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


    public function WebRegisterComplaint(Request $request)
    {

        
       //Validate the request
        $validator = Validator::make($request->all(), [
            'type_of_complaint' => 'required|numeric',
            'category' =>'required|string',
            'subcategory' =>'required|string',
            'district' =>'required|string',
            'taluka' => 'required|string',
            'area' => 'required|string',
            'complainant_name' => 'required|string',
            'mobile_no' => 'required|numeric',
            'location' =>'required|string',
            'complaint_image.*' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'description' => 'required|string',
            'complaint_source' => 'required|integer',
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
        // Generate the complaint number based on current time + complaint ID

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

         $complain_no = generateNumericUUID();
        //  $getArea = Location_master::where('area',$request->area)->first();
        if(!empty($request->consumer_no))
        {
            $getSdoCode = substr($request->consumer_no, 0, 3);
            $getArea = DB::table('location_master')->where('sdo_code', $getSdoCode)->first();
        }
        else
        {
            $getArea = Location_master::where('area',$request->area)->first();
        }
            $complaint = ComplaintMaster::create([
                'complain_type_id' => $request->type_of_complaint,
                'consumer_no' => $request->consumer_no,
                'category' => $request->category,
                'category' => $request->category,
                'subcategory' => $request->subcategory,
                'district' =>$request->district,
                'taluka' =>$request->taluka,
                'area' => $request->area,
                'complainant_name' => $request->complainant_name,
                'mobile_no' =>$request->mobile_no,
                'email' =>$request->email??'',
                'exact_location' =>$request->location,
                'latitude' =>$request->latitude,
                'longitude' =>$request->longitude,
                'complaint_source' =>$request->complaint_source,
                'description' => $request->description,
                'ho_code' =>$getArea->ho_code ?? 'nlcw',
                'co_code' => $getArea->co_code ?? 'nlcw',
                'do_code' =>$getArea->do_code ?? 'nlcw',
                'sdo_code' =>$getArea->sdo_code ?? 'nlcw',
                'user_master_id' => 999999,
                'user_role_id' => '1',
                'complaint_priority' => $request->complaint_priority,
                'complain_no' =>$complain_no,
                'complaint_from' => '',
            ]);
 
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
         try{
            if(!empty($request->email)){
                $complaintMailData = [
                    'id' => $complain_no,
                    'customer_name' => $request->complainant_name,
                    'category' => $request->category??'',
                    'subcategory' => $request->subcategory??'',
                    'status' => 'Open',
                    'remarks' => $request->description??''
                ];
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
            // $message = 'Dear '.$request->complainant_name.', Your complaint is successfully registered with us. Your complaint number is '.$complain_no.'. Thank You - DGVCL';
            // $result = SmsService::sendAclgatewaySms($mobile_no, $message, $mesageText, $complaintNo);
            $feedback_no = '02613606845';
            $message = 'Dear ' . $request->complainant_name .', Your complaint has been successfully registered. Complaint No.: ' .$complain_no . ' Thank you for contacting DGVCL. After your complaint is resolved, your valuable feedback will be collected through ' . $feedback_no .'. - DGVCL Customer Care Centre';
            $templateId = '1207175454099238500';
            $result = SmsService::sendPinnacleSms($mobile_no, $message, $mesageText, $complaintNo, $templateId);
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

    public function UserConsumerNoMapping(Request $request)
    {

        // dd($request->all());

        $user_id= $request->user_id;
        $consumer_no=$request->consumer_no;
        $mobile_no=$request->mobile_no;
        $past_bill_date=$request->past_bill_date;
        $past_consumed_units=$request->past_consumed_units;

        $validator = Validator::make($request->all(), [
            'user_id' => 'required|integer',
            'consumer_no' => 'required|string',
            'mobile_no' => 'required|string|max:10',
            'past_bill_date' => 'required',
            'past_consumed_units' => 'required|integer',
        ]);

        // If validation fails, return errors
        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => $validator->errors(),
                'status_code' =>422,
            ], 422);
        }
        try {

             // Check if the mobile number already has 5 consumer numbers mapped
             $consumerCount = UserConsumerNoMapping::where('mobile_no', $mobile_no)->count();
            //  dd($consumerCount);
             if ($consumerCount >= 5) {
                 return response()->json([
                     'success' => false,
                     'message' => 'Maximum 5 consumer numbers can be mapped to this mobile number.',
                     'status_code' =>403,
                 ], 403);
             }
            // Check if the user already has a mapping
            $existingMapping = UserConsumerNoMapping::where('consumer_no', $consumer_no)
                ->where('mobile_no', $mobile_no)
                ->first();

                if ($existingMapping) {
                    return response()->json([
                        'success' => false,
                        'message' => 'Consumer number is already mapped to this mobile number.',
                        'status_code' =>409,
                    ], 409);
                }

                // Check if the consumer number exists but with a different mobile number
                $differentMobileMapping = UserConsumerNoMapping::where('consumer_no', $consumer_no)->first();
                if ($differentMobileMapping) {
                    // Create a new mapping with the new mobile number
                    $newMapping = UserConsumerNoMapping::create([
                        'user_id' => $user_id,
                        'consumer_no' => $consumer_no,
                        'mobile_no' => $mobile_no,
                    ]);

                    return response()->json([
                        'success' => true,
                        'message' => 'Consumer number linked to the new mobile number.',
                        'data' => $newMapping,
                        'status_code' =>201,
                    ], 201);
                }

            // If consumer_no is not mapped at all, create a new mapping
            $mapping = UserConsumerNoMapping::create([
                'user_id' => $user_id,
                'consumer_no' => $consumer_no,
                'mobile_no' => $mobile_no,
                // 'past_bill_date' => $past_bill_date,
                // 'past_consumed_units' => $past_consumed_units,
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Consumer number mapped successfully.',
                'data' => $mapping,
                'status_code' =>201,
            ], 201);
        } 
        
        catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error mapping consumer number',
                'error' => $e->getMessage(),
                'status_code' =>500,
            ], 500);
        }
    }


    public function SingleClickComplaint(Request $request)
    {
        //Validate the request
        $validator = Validator::make($request->all(), [
         'complainant_name' => 'required|string',
         'category' =>'required|string',
         'district' =>'required|string',
         'taluka' => 'required|string',
         'mobile_no' => 'required|numeric|digit:10',
         'location' =>'required|string',
         'description' => 'required|string',
         'complaint_source' => 'required|integer',
         'consumer_no' =>'required|string',
         'sdo_code' =>'required',
         'complaint_priority' =>'required|integer',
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
         $existingComplaint = ComplaintMaster::where('consumer_no', $request->consumer_no)
         ->whereDate('created_at', Carbon::today())
         ->where('category','single click complaint')
         ->exists();

     if ($existingComplaint) {
         return response()->json([
             'success' => false,
             'message' => 'A complaint with this consumer number has already been registered today.',
             'status_code' => 409, // Conflict
         ], 409);
     }
     // Generate the complaint number based on current time + complaint ID
      $complain_no = generateNumericUUID();

         // Get HO/CO/DO based on SDO code
         $location = Location_master::where('sdo_code', $request->sdo_code)->first();

         $complaintData = [
             'consumer_no' => $request->consumer_no,
             'complain_type_id' => 1,
             'category' => $request->category,
             'district' => $request->district,
             'taluka' => $request->taluka,
             'complainant_name' => $request->complainant_name,
             'mobile_no' => $request->mobile_no,
             'exact_location' => $request->location,
             'complaint_source' => $request->complaint_source,
             'description' => $request->description,
             'sdo_code' => $request->sdo_code,
             'user_master_id' => 999999,
             'user_role_id' => 1,
             'complaint_priority' => $request->complaint_priority,
             'complain_no' => $complain_no,
             'ho_code' => $location->ho_code ?? 'sc' ,
             'co_code' => $location->co_code ?? 'sc',
             'do_code' => $location->do_code ?? 'sc',
         ];

         // Create complaint with all data in one go
         $complaint = ComplaintMaster::create($complaintData);
         try{
             if(!empty($request->email)){
                 $complaintMailData = [
                     'id' => $complain_no,
                     'customer_name' => $request->complainant_name,
                     'category' => $request->category??'',
                     'subcategory' => $request->subcategory??'',
                     'status' => 'Open',
                     'remarks' => $request->description??''
                 ];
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
    public function getDetailbyMobile($mobile){
        if(!empty($mobile)){
            $dgvclapi = new Dgvclapi();
            $lookupConsumerNo = $dgvclapi->getConsumerDetailbyMobile($mobile);
        }
        $data = new \stdClass;
        if($lookupConsumerNo['errorcode'] ==99){
            $data->data =$lookupConsumerNo;
        }else{
            $data->data = $lookupConsumerNo;
        }
        return response()->json($data);
    }

}
