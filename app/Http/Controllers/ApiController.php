<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\ComplaintMaster;
use App\Models\Category;
use App\Models\UserRegistrationMaster;
use App\Models\ComplaintHistory;
use App\Models\Location_master;
use App\Models\UserExtended;
use App\Models\User;
use App\Models\Module;
use App\Models\Userpermission;
use App\Models\ComplaintAssigned;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Cache;
use App\Models\VipNotoConsumer;
use App\Models\Faq;
use App\Models\ComplaintPriority;
use App\Services\Dgvclapi;
use App\Services\SmsService;
use Illuminate\Support\Str;
use DB, Session;
use Auth;
use Carbon;
use App\Services\SmartMeterApiService;
use App\Models\SmartMeterAppComplaint;
use Illuminate\Support\Facades\Log;

class ApiController extends Controller
{

        public function registerComplaint(Request $request)
        {
            //$id = Auth::check() ? Auth::user()->id : null;
            // dd($id);
            
        //Validate the request
            $validator = Validator::make($request->all(), [
                'category' =>'required|string',
                'subcategory' =>'required|string',
                'district' =>'required|string',
                'taluka' => 'required|string',
                'area' => 'required|string',
                'complainant_name' => 'required|string',
                'mobile_no' => 'required|string|max:10',
                'location' =>'required|string',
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
                // $complain_no = 'CMP'. date('Ymdhis') . str_pad(mt_rand(1, 999), 3, '0', STR_PAD_LEFT);

                $complain_status = "Open";
                if($request->disposition == 3){
                $complain_status = "Resolved";
                }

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
                    'exact_location' =>$request->location,
                    'complain_no' =>$complain_no,
                    'user_master_id' => $id,
                    'complaint_source' =>$request->complaint_source,
                    //this value will be received using api
                    'ho_code' =>'1',
                    'co_code' => '34',
                    'do_code' =>'22',
                    'sdo_code' =>'58',
                    'is_grievance' => $request->is_grievance,
                    'assigned_reassigned_resolved' => $request->disposition,
                ]);

                // dd($complaint);

                $fileNames = [];

                // Check if images are uploaded
                if ($request->hasFile('complaint_image')) {
                    // Define the folder path inside the public directory
                    $folderPath = public_path('complaints/' . $complain_no);
                
                    // Create the folder if it doesn't exist
                    if (!File::exists($folderPath)) {
                        File::makeDirectory($folderPath, 0777, true, true);
                    }
                
                    // Process each uploaded image
                    foreach ($request->file('complaint_image') as $file) {
                        if ($file->isValid()) {
                            // Generate a unique filename using complaint number
                            $extension = $file->getClientOriginalExtension(); // File extension
                            $uniqueFileName = $complain_no . '_' . uniqid() . '.' . $extension;
                
                            // Move the file to the public/complaints folder
                            $file->move($folderPath, $uniqueFileName);
                
                            // Store the relative path in the database
                            $fileNames[] = 'complaints/' . $complain_no . '/' . $uniqueFileName;
                        }
                    }
                }
                
                // Save filenames as a comma-separated string in the database
                $complaint->complaint_image = implode(',', $fileNames);
                $complaint->save();
                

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
    public function getTypeOfComplaintMobile(Request $request)
        {
            // Fetch categories along with their subcategories using eager loading
            // Check Platform
            $platform = $request->query('platform');
            // Base query
            $locale = Session::get('locale');
            $localeColumn = $locale === 'gu' ? 'name_gu' : 'name_en';
            $query = DB::table('type_of_complaint')->select('id','name_en','name_gu','icon_name');
            // Apply CRM condition
            if ($platform === 'crm') {
                $query->where('status', 1);
            }
            $typeofcomplaint = $query->get();
            return response()->json($typeofcomplaint);
        }
    public function getTypeOfComplaint(Request $request)
        {
            // Fetch categories along with their subcategories using eager loading
            // Check Platform
            $platform = $request->query('platform');
            // Base query
            $locale = Session::get('locale');
            $localeColumn = $locale === 'gu' ? 'name_gu' : 'name_en';
            $query = DB::table('type_of_complaint')->select('id', $localeColumn . ' as name');
            // Apply CRM condition
            if ($platform === 'crm') {
                $query->where('status', 1);
            }
            $typeofcomplaint = $query->get();
            return response()->json($typeofcomplaint);
        }
    public function Category(Request $request)
   {
        // Fetch categories along with their subcategories using eager loading
        // Check Platform
        $platform = $request->query('platform');
        if(!empty($request->query('toc')) && $platform === 'crm'){
            // Base query
            $locale = Session::get('locale');
            $localeColumn = $locale === 'gu' ? 'gujarati_name' : 'name';

            $query = Category::select('id', 'parent_id', $localeColumn . ' as name')
                ->whereNull('parent_id')
                ->with(['subcategories' => function($q) use ($localeColumn) {
                    $q->select('id', 'parent_id', $localeColumn . ' as name');
                }]);

            // Apply CRM condition
            if ($platform === 'crm') {
                $query->where('status', 1);
            }
            $typeofcomplaint = $request->query('toc');
            $categories = $query->where('typeofcomplaint_id',$typeofcomplaint)->get();
        }else{
            $locale = Session::get('locale');
            $localeColumn = $locale === 'gu' ? 'gujarati_name' : 'name';

            $query = Category::select('id', 'parent_id', $localeColumn . ' as name')
                ->whereNull('parent_id')
                ->with(['subcategories' => function($q) use ($localeColumn) {
                    $q->select('id', 'parent_id', $localeColumn . ' as name');
                }]);

            $categories = $query->get();
        }
        return response()->json($categories);
    }
    public function CategoryMobile(Request $request)
    {
         // Fetch categories along with their subcategories using eager loading
         // Check Platform
           // Fetch categories along with their subcategories using eager loading
         // Check Platform
         $query = Category::whereNull('parent_id')
         ->with('subcategories');
 
         $categories = $query->get();
 
         return response()->json($categories);
     }

    public function getCityDetails(Request $request)
    {

    $locations = Location_master::getDistrictsWithTalukasAndAreas();
    return response()->json($locations);
 
    }

    public function getComplaintForUser(Request $request)
        {
                $validator = Validator::make($request->all(), [
                    'consumer_no' => 'required',
                ]);

                if ($validator->fails()) {
                    return response()->json([
                        'success' => false,
                        'errors' => $validator->errors(),
                        'status_code' => 422,
                    ], 422);
                }
            $consumer_no= $request->consumer_no;
            $query = ComplaintMaster::query()->where('consumer_no', $consumer_no);
            // dd($query);
            $query->orderBy('complaint_master.id', 'desc');

            // Execute query
            $details = $query->get();

            // Add public URLs for each complaint image

            $details->transform(function ($complaint) {
                $imageUrls = [];
                if ($complaint->complaint_image) {
                    $images = explode(',', $complaint->complaint_image);
                    foreach ($images as $image) {
                    // Ensure the image path is correctly generated using public_path
                    $imagePath = public_path('complaints/' . $complaint->complain_no . '/' . basename($image));

                    if (File::exists($imagePath)) {
                        $imageUrls[] = asset('complaints/' . $complaint->complain_no . '/' . basename($image));
                    }
                    }
                }
                $complaint->image_urls = $imageUrls;

                 // Assign complaint status label
                    switch ($complaint->complain_status) {
                        case 1:
                            $complaint->complain_status = 'Open';
                            break;
                        case 2:
                            $complaint->complain_status = 'Pending';
                            break;
                        case 3:
                            $complaint->complain_status = 'Pending';
                            break;
                        case 4:
                            $complaint->complain_status = 'Closed';
                            break;
                        default:
                            $complaint->complain_status = 'Open';
                            break;
                    }

                    return $complaint;
            });

            return response()->json([
                'message' => 'Complaint status data',
                'success'=>true,
                'status_code' => 200,
                'data' => $details,
            ], 200);
            
        }

    public function ComplaintById(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'id' => 'required',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors(),
                'status_code' => 422,
            ], 422);
        }
        $id=$request->id;
        $query = ComplaintMaster::query()->where('id', $id);

         // Execute query
         $details = $query->get();

         // Add public URLs for each complaint image

         $details->transform(function ($complaint) {
             $imageUrls = [];
             if ($complaint->complaint_image) {
                 $images = explode(',', $complaint->complaint_image);
                 foreach ($images as $image) {
                     // Ensure the image path is correctly generated using public_path
                    $imagePath = public_path('complaints/' . $complaint->complain_no . '/' . basename($image));

                    if (File::exists($imagePath)) {
                        $imageUrls[] = asset('complaints/' . $complaint->complain_no . '/' . basename($image));
                    }
                 }
             }
             $complaint->image_urls = $imageUrls;

            $complaint->complain_resolve_date= 'N/A';
            $complaint->complain_close_date  = 'N/A';

            if($complaint->complain_status == 3 )
            {
                $compHist = DB::table('complaint_history_detail')->where('complain_no',$complaint->complain_no)->first();
                $complaint->complain_resolve_date = date('d/m/Y H:i:s', strtotime($compHist->original_create_date??''));
            }
            else if($complaint->complain_status == 4)
            {
                $compHist  = DB::table('complaint_history_detail')->where('complain_no',$complaint->complain_no)->first();
                $complaint->complain_resolve_date = date('d/m/Y H:i:s', strtotime($compHist->original_create_date??''));
                $compFollowUp = DB::table('complaint_followup')->where('complaint_master_pid', $complaint->id)->first();
                $complaint->complain_close_date =  date('d/m/Y H:i:s', strtotime($compFollowUp->closed_date??''));
                $complaint->closing_remark = $compFollowUp->remark;
            } 
             // Assign complaint status label
             switch ($complaint->complain_status) {
                case 1:
                    $complaint->complain_status = 'Open';
                    break;
                case 2:
                    $complaint->complain_status = 'Pending';
                    break;
                case 3:
                    $complaint->complain_status = 'Resolved';
                    break;
                case 4:
                    $complaint->complain_status = 'Closed';
                    break;
                default:
                    $complaint->complain_status = 'Open';
                    break;
            }
            $complaint->sdo_name = Location_master::where('sdo_code', $complaint->sdo_code)->value('sdo_name');
            return $complaint;
         });

         return response()->json([
             'message' => 'Complaint data',
             'success'=>true,
             'status_code' => 200,
             'data' => $details,
         ], 200);
    }

    public function getCompaintdetailsForAll(Request $request)
    {
        $userID = $request->userID;
        $roleid = $request->roleid;
        
        // Pagination parameters
        $page_no= $request->input('page_no', 1); // Default to page 1
        $PageSize = $request->input('page_size', 10); // Default to 10 records per page
        $offset = ($page_no- 1) * $PageSize;
    
        $status = $request->input('status');
        $complain_no = $request->input('complain_no');
        $mobile_no = $request->input('mobile_no');
        $consumer_no = $request->input('consumer_no');

    
        // Base query
        $query = ComplaintMaster::query();
    
        // Role-based filtering
        if ($roleid == 2) {
            // Admin role (show complaints from source 1 or role 8)
            $query->where(function ($q) {
                $q->where('complaint_source', 1)
                  ->orWhere('user_role_id', 8);
            });
        } elseif ($roleid == 8) {
            // Fault Center: Only complaints registered by them
            $query->where('user_master_id', $userID)
                  ->where('user_role_id', 8);
            // Dev by Adarsh
        // $query = DB::table('complaint_master as cm')
        //     ->leftJoin('complaint_assigned as ca', 'cm.id', '=', 'ca.complaint_id')
        //     ->where(function($query) use ($id) {
        //         $query->where('cm.user_master_id', $id)
        //               ->orWhere('ca.assigned_user_id', $id);
        //     })
        //     ->select('cm.*');
        } elseif ($roleid == 4) {
            // Agent: Show complaints registered by them + Fault Center complaints
            $query->where(function ($q) use ($userID) {
                $q->where(function ($subQ) use ($userID) {
                    $subQ->where('user_master_id', $userID)
                         ->where('user_role_id', 4);
                })->orWhere('user_role_id', 8);
            });
        }
        elseif($roleid == 9 || $roleid == 11)
        {
            $query = DB::table('complaint_master')
                ->join('complaint_assigned', 'complaint_master.id', '=', 'complaint_assigned.complaint_id')
                ->where('complaint_assigned.assigned_user_id', $userID)
                ->select('complaint_master.*', 'complaint_assigned.assigned_user_id');
        }
        // new changes done for technical offcier -20 nov
        elseif ($roleid == 10)
            {
                // Step 1: Get subdivision code
                $subdivisionCode = DB::table('user_extended')
                    ->where('user_id', $userID)
                    ->value('sdo_code');

                if ($subdivisionCode) 
                {
                    // Step 2: Get all users in same subdivision
                    $userIds = DB::table('user_extended')
                        ->where('sdo_code', $subdivisionCode)
                        ->pluck('user_id');

                    // Step 3: Filter complaints assigned to these users
                    $query = DB::table('complaint_master as cm')
                        ->join('complaint_assigned as coa', 'cm.id', '=', 'coa.complaint_id')
                        ->whereIn('coa.assigned_user_id', $userIds)
                        ->select('cm.*', 'coa.assigned_user_id');
                } 
                else 
                {
                    // No subdivision = return empty
                    // $query->whereRaw('0=1');
                    return response()->json([
                        'status' => 'success',
                        'current_page' => (int)$page_no,
                        'page_size' => (int)$PageSize,
                        'total_records' => 0,
                        'total_pages' => 0,
                        'next_page' => null,
                        'prev_page' => null,
                        'complaints' => [],
                    ], 200);

                }
            }
        //Changes by Adarsh
        elseif($roleid == 13)
        {
            $user_extended = DB::table('user_extended')->where('user_id',$userID)->first();
             //For Circle Officers
            if($user_extended->do_code ==null )
            {
                $query->where('co_code',$user_extended->co_code);
            }
            //For Division Officers
            else
            {
                $query->where('co_code',$user_extended->co_code)
                ->where('do_code',$user_extended->do_code);
            }
        }
        // Apply filters

        if ($status) {
            $query->where('complain_status', $status);
        }
        if ($complain_no) {
            $query->where('complain_no', 'like', "%$complain_no%");
        }
        if ($mobile_no) {
            $query->where('mobile_no', 'like', "%$mobile_no%");
        }
        if($consumer_no){
            $query->where('consumer_no', 'like', "%$consumer_no%");
        }

        
        // $sql = vsprintf(str_replace('?', "'%s'", $query->toSql()), $query->getBindings());
        // dd($sql);
    
        // Count total filtered records
        $totalRecords = $query->count();
    
        // Apply pagination using LIMIT and OFFSET
        $query->orderBy('complaint_master.id', 'desc')
              ->limit($PageSize)
              ->offset($offset);
    
        // Execute query
        $details = $query->get();
    
        // Transform the data
        $details->transform(function ($complaint) {
            $imageUrls = [];
            if ($complaint->complaint_image) {
                $images = explode(',', $complaint->complaint_image);
                foreach ($images as $image) {
                    $imagePath = public_path('complaints/' . $complaint->complain_no . '/' . basename($image));
                    if (File::exists($imagePath)) {
                        $imageUrls[] = asset('complaints/' . $complaint->complain_no . '/' . basename($image));
                    }
                }
            }
            $complaint->image_urls = $imageUrls;
    
            // Assign complaint status label
            switch ($complaint->complain_status) {
                case 1: $complaint->complain_status = 'Open'; break;
                case 2: $complaint->complain_status = 'Pending'; break;
                case 3: $complaint->complain_status = 'Resolved'; break;
                case 4: $complaint->complain_status = 'Closed'; break;
                default: $complaint->complain_status = 'Open'; break;
            }
    
            return $complaint;
        });
    
        // Calculate pagination metadata
        $totalPages = ceil($totalRecords / $PageSize);
        $nextPage = ($page_no< $totalPages) ? $page_no+ 1 : null;
        $prevPage = ($page_no> 1) ? $page_no- 1 : null;
    
        return response()->json([
            'status' => 'success',
            'current_page' => (int) $page_no,
            'page_size' => (int) $PageSize,
            'total_records' => $totalRecords,
            'total_pages' => $totalPages,
            'next_page' => $nextPage,
            'prev_page' => $prevPage,
            'complaints' => $details,
        ],200);
    }

    public function ComplaintPriority()
    {
        $priorities = ComplaintPriority::all();
        return response()->json([
            'success' => true,
            'data' => $priorities
        ], 200);
    }

    public function getConsumerDetails($consumerNumber){

        try {
            if (!empty($consumerNumber)) {
                $customerDetails = Dgvclapi::dgvclConsumerDetailsApi($consumerNumber);
                $billinghistorys = Dgvclapi::BillingHistory($consumerNumber);
                $billView = Dgvclapi::BillViewApi($consumerNumber);
            }else{
              $data->message = 'No Data';  
            }
            $data = new \stdClass;
            $data->customerDetails =$customerDetails;
            $data->billinghistorys =$billinghistorys;
            $data->billView =$billView;

            // dd($data->billView['data'][0]['BillView']);
            return response()->json([
                'success' => true,
                'data' => $data
            ], 200);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['errors' => ['Error occurred while process.']]);
        }
    }
    public function getAreaOutage($consumerNumber){

        try {
            if (!empty($consumerNumber)) {
                $areaOutage = Dgvclapi::dgvclAreaOutageApi($consumerNumber);
            }else{
              $data->message = 'No Data';  
            }
            $data = new \stdClass;
            $data->areaOutage =$areaOutage;
            return response()->json([
                'success' => true,
                'data' => $data
            ], 200);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['errors' => ['Error occurred while process.']]);
        }
    }
    /////07-04-2025 Adarsh
    public function getComplaintForMobileUser(Request $request)
        {
            $validator = Validator::make($request->all(), [
                'consumer_no' => 'required',
            ]);
    
            if ($validator->fails()) {
                return response()->json([
                    'success' => false,
                    'errors' => $validator->errors(),
                    'status_code' => 422,
                ], 422);
            }
    
        // Pagination parameters
        $page_no= $request->input('page_no', 1); // Default to page 1
        $PageSize = $request->input('page_size', 10); // Default to 10 records per page
        $offset = ($page_no- 1) * $PageSize;
    
    
    
        $status = $request->input('status');
        $consumer_no= $request->consumer_no;
        $complain_no = $request->input('complain_no');
        $query = ComplaintMaster::query()->where('consumer_no', $consumer_no);
        // dd($query);
        if($complain_no){
            $query->where('complain_no', 'like', "%$complain_no%");
        }
        if($status){
            $query->where('complain_status',$status);
        }
            
        $query->orderBy('complaint_master.id', 'desc');
    
        
        // Count total filtered records
        $totalRecords = $query->count();
    
        // Apply pagination using LIMIT and OFFSET
        $query->orderBy('complaint_master.id', 'desc')
            ->limit($PageSize)
            ->offset($offset);
    
        // Execute query
        $details = $query->get();
    
        // Add public URLs for each complaint image
    
        $details->transform(function ($complaint) {
            $imageUrls = [];
            if ($complaint->complaint_image) {
                $images = explode(',', $complaint->complaint_image);
                foreach ($images as $image) {
                // Ensure the image path is correctly generated using public_path
                $imagePath = public_path('complaints/' . $complaint->complain_no . '/' . basename($image));
    
                if (File::exists($imagePath)) {
                    $imageUrls[] = asset('complaints/' . $complaint->complain_no . '/' . basename($image));
                }
                }
            }
            $complaint->image_urls = $imageUrls;
    
             // Assign complaint status label
                switch ($complaint->complain_status) {
                    case 1:
                        $complaint->complain_status = 'Open';
                        break;
                    case 2:
                        $complaint->complain_status = 'Pending';
                        break;
                    case 3:
                        $complaint->complain_status = 'Pending';
                        break;
                    case 4:
                        $complaint->complain_status = 'Closed';
                        break;
                    default:
                        $complaint->complain_status = 'Open';
                        break;
                }
    
                return $complaint;
        });
    
        // Calculate pagination metadata
        $totalPages = ceil($totalRecords / $PageSize);
        $nextPage = ($page_no< $totalPages) ? $page_no+ 1 : null;
        $prevPage = ($page_no> 1) ? $page_no- 1 : null;
        
        return response()->json([
            'message' => 'Complaint status data',
            'success'=>true,
            'status_code' => 200,
            'current_page' => (int) $page_no,
            'page_size' => (int) $PageSize,
            'total_records' => $totalRecords,
            'total_pages' => $totalPages,
            'next_page' => $nextPage,
            'prev_page' => $prevPage,
            'data' => $details,
        ], 200);
        
    }
    public function otpForNonRegisteredUsers(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'mobile_no' => 'required|digits:10',
        ]);

        if ($validator->fails()) {
            return response()->json(['message' => $validator->errors(),'status_code' =>400], 400);
        }

        $mobile_no = $request->mobile_no;
        // Generate a random OTP 
        $otp = rand(10000, 99999); 
        $templateId = '1207174297443201256'; 
        $message = 'Your login OTP is '.$otp.' . Kindly do not share this OTP with anyone for security reasons. -DGVCL';
        $mesageText = 'NoN Register User';
        $complaintNo = 'OTP';
        $result = SmsService::sendAclgatewaySms($mobile_no, $message, $mesageText, $complaintNo, $templateId);
        Cache::put('otp_' . $mobile_no, ['otp' => $otp], now()->addMinutes(5));
        // Send OTP via SMS (implement the SMS gateway here)
        return response()->json(['message' => 'OTP sent successfully.', 'status_code' =>200], 200);
    }

    public function verifyOtpForNonRegisteredUsers(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'mobile_no' => 'required|digits:10',
            'otp' => 'required|digits:5',
        ]);

        if ($validator->fails()) {
            return response()->json(['message' => $validator->errors(),'status_code' =>400], 400);
        }

        $otp = $request->otp;
        $mobile_no = $request->mobile_no;
        // Retrieve OTP from cache
        $cachedOtp = Cache::get('otp_' . $request->mobile_no);

        if (!$cachedOtp) {
            return response()->json(['message' => 'OTP has expired or is invalid','status_code' =>400], 400);
        }

        // Check if the OTP matches
        if ($cachedOtp['otp'] != $otp) {
            return response()->json(['message' => 'Invalid OTP','status_code' =>400], 400);
        }

        Cache::forget('otp_' . $mobile_no);

        return response()->json(['message' => 'User verified successfully','status_code' =>200], 200);

    }
    public function deleteMappingConsumerNo(Request $request){
        $mobile = $request->mobile;
        $consumerNo = $request->consumerNo;
        
        try {
            $record = DB::table('user_consumer_no_mapping')
                ->where('mobile_no', $mobile)
                ->where('consumer_no', $consumerNo)
                ->first();
        
            if ($record) {
                DB::table('user_consumer_no_mapping')
                    ->where('mobile_no', $mobile)
                    ->where('consumer_no', $consumerNo)
                    ->delete();
        
                return response()->json([
                    'status' => 'success',
                    'message' => 'Consumer number deleted successfully',
                ], 200);
            } else {
                return response()->json([
                    'status' => 'error',
                    'message' => 'No record found for this mobile and consumer number.',
                ], 404);
            }
        
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Failed to delete consumer number. ' . $e->getMessage(),
            ], 500);
        }
        
    }
    public function sendOTP(Request $request){

        try{
            $mobile_no = $request->mobile;
            $length = Str::length($request->mobile);
            if ($length == 10 || $length == 11) {
                $mesageText = 'Mobile OTP';
                $otp = rand(10000, 99999); 
                $templateId = '1207174297623870108';
                $message = 'Your registration OTP is '.$otp.'. Kindly do not share this OTP with anyone for security reasons. - DGVCL';
                $result = SmsService::sendAclgatewaySms($mobile_no, $message, $mesageText, $templateId);
                Cache::put('otp_' . $mobile_no, ['otp' => $otp], now()->addMinutes(5));
                return response()->json([
                    'status' => 'success',
                    'message' => 'OTP sent your '.$mobile_no.' mobile number.',
                ], 200);
            }else{
                return response()->json([
                    'status' => 'error',
                    'message' => 'incorrect mobile number.',
                ], 404);
            }
        }catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Failed to mobile number. ' . $e->getMessage(),
            ], 500);
        }
    }
    public function verifyOtp(Request $request)
    {
        $mobile_no = $request->mobile;
        $userOtp = $request->otp;

        // Get the stored OTP and expiry time from cache
        $storedOtp = Cache::get('otp_' . $mobile_no);
        $expiresAt = Cache::get('otp_expire_' . $mobile_no);
        // Check if OTP exists and is still valid
        if (!$storedOtp || $expiresAt|| now()->gt($expiresAt)) {
            return response()->json([
                'status' => 'error',
                'message' => 'OTP expired or not found.',
            ], 401);
        }

        // Compare OTPs
        if ($storedOtp['otp'] == $userOtp) {
            // Optionally remove OTP after successful verification
            Cache::forget('otp_' . $mobile_no);
            Cache::forget('otp_expire_' . $mobile_no);

            return response()->json([
                'status' => 'success',
                'message' => 'OTP verified successfully.',
            ], 200);
        }

        // If OTP does not match
        return response()->json([
            'status' => 'error',
            'message' => 'Invalid OTP.',
        ], 401);

    }

    public function SmartMeterCreateComplaint(Request $request)
{
    // 1. IP Whitelisting
    $clientIp = $request->ip();
    // $allowedIps = array_filter(explode(',', env('DGVCL_WHITELIST_IPS', '')));

    // dd($clientIp, $allowedIps);

    // if (!in_array($clientIp, $allowedIps)) {
    //     return response()->json([
    //         "status" => 200,
    //         "status_message" => "00",
    //         "data" => ["message" => "Unauthorized IP : " . $clientIp]
    //     ]);
    // }

    // 2. Token Verification
    if ($request->input('token') !== env('DGVCL_API_TOKEN')) {
        return response()->json([
            "status" => 200,
            "status_message" => "01",
            "data" => ["message" => "Request is not authorized to access this resource due to in-valid token."]
        ]);
    }

    // 3. Decode JSON data
    $jsonString = $request->input('data');
    if (!$jsonString) {
        return response()->json([
            "status" => 200,
            "status_message" => "02",
            "data" => ["message" => "Missing data parameter."]
        ]);
    }

    $data = json_decode($jsonString, true);

    if (json_last_error() !== JSON_ERROR_NONE) {
        return response()->json([
            "status" => 200,
            "status_message" => "03",
            "data" => ["message" => "Invalid JSON format."]
        ]);
    }

    // 4. Validation
    $validator = Validator::make($data, [
        'consumer_no'      => 'required',
        'userid'           => 'required',
        'mobile_no'        => 'required',
        'complain_type_id' => 'required',
        'consumer_name'  => 'required',
        'description'    => 'required',

    ]);

    if ($validator->fails()) {
        return response()->json([
            "status" => 200,
            "status_message" => "04",
            "data" => [
                "message" => "Request is missing some parameters.",
                "errorlist" => $validator->errors()->all()
            ]
        ]);
    }

    // dd($request->all());    

    try {

        // Extract decoded values properly
        $consumerNo  = $data['consumer_no'];
        $mobileNo    = $data['mobile_no'];
        // $complainTypeId = $data['complain_type_id'];
        $consumerName = $data['consumer_name'] ?? '';
        $description = $data['description'] ?? '';
        // $isatlocation = $data['isatlocation'] ?? 'N';
        $isatlocation = (isset($data['isatlocation']) && strtoupper($data['isatlocation']) === 'Y') ? 1 : 0;


        // Fetch SDO mapping
        $getSdoCode = substr($consumerNo, 0, 3);

        $location = DB::table('location_master')
                        ->where('sdo_code', $getSdoCode)
                        ->first();
        $latitude = $data['latitude'];
        $longitude = $data['longitude'];
        // dd($location);

        //Convert complaint type id of smart meter team into our complaint type id

        if ($data['complain_type_id'] == 2) {
            $complainTypeId = 3; // Smart Meter Related
        } elseif ($data['complain_type_id'] == 0) {
            $complainTypeId = 5; // Safety Related -> Others
        } 
        elseif($data['complain_type_id'] == 1){
            $complainTypeId = 1; // Power Supply Related
        }
        $complain_no = generateNumericUUID();
        $cmpno = str_replace('CMP', '', $complain_no);
        $hdTicketId = 'DGVCL' . $cmpno;
        $complaint = ComplaintMaster::create([
            'complain_type_id' => $complainTypeId,
            'description'      => $description,
            'consumer_no'      => $consumerNo,
            'ho_code'          => $location->ho_code ?? '1',
            'co_code'          => $location->co_code ?? '',
            'do_code'          => $location->do_code ?? '',
            'sdo_code'         => $location->sdo_code ?? '',
            'complainant_name' => $consumerName,
            'mobile_no'        => $mobileNo,
            'is_at_location'   => $isatlocation,
            'complaint_source' => '4',
            'is_grievance'     => '1',
            'assigned_reassigned_resolved' => '1',
            'complain_status'  => '1',
            'user_master_id'   => 999999,
            'user_role_id'     => '1',
            'complaint_priority'=> '1',
            'complain_no'      => $complain_no,
            'complaint_from'   => '6',
            'hd_ticket_id'     => $complainTypeId == 3 ? $hdTicketId : null,
            'latitude'         => $latitude,
            'longitude'        => $longitude,
        ]);

        // dd($complaint);

        // write logic to post complaint to wfm if its smart meter complaint

            if ($complainTypeId == 3)// Smart Meter Related
            {
                $smartMeterService = new SmartMeterApiService();
                $complain_date = now()->format('Y-m-d H:i:s');
                $agent_name = "user";
                $meterNumber = $data['smart_meter_no'] ?? '';
                // $meterNumber = 'DGSP1587219';
                $smartMeterResponse = $smartMeterService->getSmartMeterComplaintRaised($hdTicketId, $complain_date,$data['category'] ?? 'Smart Meter', $data['description'] ?? 'desc', $data['consumer_no'],'',$agent_name,$data['mobile_no'] ?? '');
                // dd($smartMeterResponse);
                    if (!empty($smartMeterResponse['data']['HDticketID']) && !empty($smartMeterResponse['data']['SMOticketID']))
                    {
                        ComplaintMaster::where('hd_ticket_id', $hdTicketId)
                            ->update([
                                'smo_ticket_id' => $smartMeterResponse['data']['SMOticketID']
                            ]);
                    }
            }

        // Send SMS
        if (!empty($mobileNo)) {
            $message = "Dear {$consumerName}, Your complaint has been successfully registered. Complaint No.: {$complain_no}. - DGVCL CCC";
            SmsService::sendAclgatewaySms($mobileNo, $message, 'New Complaint', $complain_no, '1207175454099238500');
        }

        return response()->json([
            "status" => 200,
            "status_message" => "99",
            "data" => [
                "message" => "Complaint created successfully.",
                "complain_no" => $complain_no
            ]
        ]);

    } catch (\Throwable $e) {

    \Log::error('SMART METER API ERROR', [
        'message' => $e->getMessage(),
        'line'    => $e->getLine(),
        'file'    => $e->getFile(),
        'trace'   => $e->getTraceAsString()
    ]);

    return response()->json([
        "status" => 500,
        "status_message" => "98",
        "error" => [
            "message" => $e->getMessage(),
            // "line"    => $e->getLine(),
            // "file"    => $e->getFile()
        ]
    ]);
}

}


public function getSmartMeterComplaintDetails(Request $request)
{
    // 1. IP Whitelisting 
    $clientIp = $request->ip();
    /*
    $allowedIps = array_filter(explode(',', env('DGVCL_WHITELIST_IPS', '')));
    if (!in_array($clientIp, $allowedIps)) {
        return response()->json([
            "status" => 200,
            "status_message" => "00",
            "data" => ["message" => "Request is not authorized to access this resource for IP : " . $clientIp]
        ]);
    }
    */

    // 2. Token Verification
    if ($request->input('token') !== env('DGVCL_API_TOKEN')) {
        return response()->json([
            "status" => 200,
            "status_message" => "01",
            "data" => ["message" => "Request is not authorized to access this resource due to in-valid token."]
        ]);
    }

    // 3. Decode and Validate JSON data
    $jsonString = $request->input('data');
    if (!$jsonString) {
        return response()->json([
            "status" => 200,
            "status_message" => "02",
            "data" => ["message" => "Request is missing some parameters."]
        ]);
    }

    $data = json_decode($jsonString, true);

    
    if (json_last_error() !== JSON_ERROR_NONE) {
        return response()->json([
            "status" => 200,
            "status_message" => "03", // Per your spec for invalid format/missing
            "data" => ["message" => "Invalid JSON format."]
        ]);
    }

    // 4. Validation for Consumer Number
    if (empty($data['consumer_no'])) {
        return response()->json([
            "status" => 200,
            "status_message" => "04",
            "data" => [
                "message" => "Request is missing some parameters.",
                "errorlist" => ["Consumer Number can not be empty."]
            ]
        ]);
    }

    try {
        // 5. Fetch Complaints
        // Filtering by consumer_no and complaint_from = 6(smart meter app complaint) as requested
        $complaints = DB::table('complaint_master as cm')->leftjoin('complaint_followup as cf', 'cm.id', '=', 'cf.complaint_master_pid')
            ->select(
                'cm.id as Id',
                'cm.description as Description',
                'cm.complain_no as ComplainNo',
                'cm.consumer_no as ConsumerNo',
                'cm.ho_code as HOCode',
                'cm.co_code as COCode',
                'cm.do_code as DOCode',
                'cm.sdo_code as SDOCode',
                'cm.complainant_name as ComplainantName',
                'cm.created_at as ComplainDate',
                'cm.complain_status as ComplainStatus',
                'cf.closed_date as ComplainCloseDate',
                'cf.remark as ClosingComment',
            )
            ->where('cm.consumer_no', $data['consumer_no'])
            ->where('cm.complaint_from', '6') 
            ->get();

            
        // 6. Return Success Response
        return response()->json([
            "status" => 200,
            "status_message" => "99",
            "data" => [
                "message" => "Complaint fetched successfully.",
                "data" => $complaints
            ]
        ]);

    } catch (\Throwable $e) {
        \Log::error('SMART METER FETCH API ERROR', [
            'message' => $e->getMessage()
        ]);

        return response()->json([
            "status" => 200, // Spec indicates 200 even for fetch errors
            "status_message" => "98",
            "data" => [
                "message" => "Error in complaint fetching."
            ]
        ]);
    }


}


    
    
}
