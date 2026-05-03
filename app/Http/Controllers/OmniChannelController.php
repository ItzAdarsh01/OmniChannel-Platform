<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\OmnichannelMessage;
use Carbon\Carbon;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Illuminate\Pagination\LengthAwarePaginator;
use Firebase\JWT\JWT;
use GuzzleHttp\Client;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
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
use Illuminate\Support\Facades\Storage;
use App\Models\VipNotoConsumer;
use App\Mail\ComplaintRegisterMail;
use Illuminate\Support\Facades\Mail;
use App\Services\Dgvclapi;
use App\Services\SmsService;
use App\Services\ComplaintFilterService;
use Auth;
use DateTime;
use App\Mail\ComplaintFeedbackMail;
use App\Models\SmtpSetting;
use App\Models\SlaMaster;
use Symfony\Component\HttpFoundation\StreamedResponse;


class OmniChannelController extends Controller
{
    public function __construct()
    {
        URL::forceScheme('https');
    }
    private $API_TOKEN = 'cyf_prp_978923402134';
    // Common function for token validation
    private function validateToken($request)
    {
        $token = $request->bearerToken(); // Laravel built-in

        if (!$token || $token !== $this->API_TOKEN) {
            return response()->json([
                'status' => false,
                'message' => 'Unauthorized'
            ], 401)->send();
        }
    }
    public function emailmessage(Request $request)
    {
        $q = OmnichannelMessage::query();

        //  (Optional) only email & sms records
        $q->whereIn('channel', ['email', 'sms']);

        //  Date filters
        if ($request->filled('from_date')) {
            $from = Carbon::createFromFormat('d/m/Y', $request->from_date)
                ->startOfDay(); // 00:00:00

            $q->where('created_at', '>=', $from);
        }
        if ($request->filled('to_date')) {
            $to = Carbon::createFromFormat('d/m/Y', $request->to_date)
                ->endOfDay(); // 23:59:59

            $q->where('created_at', '<=', $to);
        }

        // dd($q->toSql(), $q->getBindings());
        //  latest first
        $emailsmslogs = $q->orderBy('id', 'desc')->paginate(10);

        // dd( $emailsmslogs );

        return view('omnichannel.emailmessage', compact('emailsmslogs'));
    }

    public function facebookHandle(Request $request)
    {
        $verify_token = env('FB_VERIFY_TOKEN');

        // dd($verify_token);  
        // STEP 1: Verification
        if ($request->isMethod('get')) {

            $mode = $request->query('hub_mode');
            $token = $request->query('hub_verify_token');
            $challenge = $request->query('hub_challenge');

            if ($mode === 'subscribe' && $token === $verify_token) {
                return response($challenge, 200)
                        ->header('Content-Type', 'text/plain');
            }

            \Log::info('Facebook Webhook Payload:', $request->all());
            return response('Forbidden', 403);
        }

        // STEP 2: Handle Messages
        if ($request->isMethod('post')) {
            \Log::info('Facebook Webhook Payload:', $request->all());
            return response('EVENT_RECEIVED', 200);
        }
    }

    private function storeComplaint($phone, $message)
    {
        $complaint = OmnichannelMessage::create([
            'phone' => $phone,
            'message' => $message,
            'source' => 'whatsapp',
            'status' => 'open'
        ]);

        return $complaint->id;
    }

    public function whatsappWebhook(Request $request)
{
    Log::channel('whatsapp_webhook')->info('WHATSAPP WEBHOOK HIT');

    // Webhook Verification
    if ($request->isMethod('get')) {
        if ($request->hub_verify_token === env('WHATSAPP_VERIFY_TOKEN')) {
            return response($request->hub_challenge, 200);
        }
        return response('Invalid token', 403);
    }

    $payload = $request->all();

    Log::channel('whatsapp_webhook')->info('Webhook Payload Received', $payload);
    $value = $payload['entry'][0]['changes'][0]['value'] ?? null;
    // Ignore status updates
    if (isset($value['statuses'])) {
        return response()->json(['status' => 'status ignored']);
    }

    if (!isset($value['messages'][0])) {
        return response()->json(['status' => 'no message']);
    }

    $messageData = $value['messages'][0];

    // Only process text messages
    if (($messageData['type'] ?? '') !== 'text') {
        return response()->json(['status' => 'not text']);
    }

    $messageId = $messageData['id'] ?? null;

    // Prevent duplicate insert
    if (OmnichannelMessage::where('external_message_id', $messageId)->exists()) {
        return response()->json(['status' => 'duplicate ignored']);
    }

    $from = $messageData['from'];
    $text = $messageData['text']['body'] ?? '';

    $conversationId = 'CRM-WHATSAPP-' . now()->format('YmdHis') . '-' . rand(100, 999);

    OmnichannelMessage::create([
        'conversation_id' => $conversationId,
        'external_thread_id' => $from,
        'channel' => 'whatsapp',
        'direction' => 'inbound',
        'from_identity' => $from,
        'external_message_id' => $messageId,
        'body_text' => $text,
        'ticket_status' => 'open',
        'raw_payload_json' => $payload
    ]);

    Log::channel('whatsapp_webhook')->info('Message saved successfully');
    $this->sendWhatsAppReply($from, $conversationId);
    Log::channel('whatsapp_webhook')->info('Reply sent');

    return response()->json(['status' => 'ok']);
}

private function sendWhatsAppReply($to, $conversationId)
{
    $phoneNumberId = env('WHATSAPP_PHONE_NUMBER_ID');
    $accessToken   = env('WHATSAPP_ACCESS_TOKEN');

    //  Generate Signed Secure URL
    $signedUrl = URL::temporarySignedRoute(
        'complaint.register',
        now()->addMinutes(15),
        ['conversation_id' => $conversationId]
    );

    $response = Http::withToken($accessToken)
        ->post("https://graph.facebook.com/v22.0/$phoneNumberId/messages", [
            "messaging_product" => "whatsapp",
            "to" => $to,
            "type" => "text",
            "text" => [
                "body" => "Dear Consumer,we have received your message.\n\nPlease fill your complaint here:\n\n$signedUrl"
            ]
        ]);

    Log::info('WhatsApp Reply Response:', [
        'status' => $response->status(),
        'body'   => $response->body()
    ]);
}

// X INTEGRATION

public function twitterHandle(Request $request)
    {
        // 1. Handshake (CRC Check)
        if ($request->isMethod('get')) {
            $crc_token = $request->query('crc_token');
            if ($crc_token) {
                $hash = hash_hmac('sha256', $crc_token, env('X_CONSUMER_SECRET'), true);
                return response()->json([
                    'response_token' => 'sha256=' . base64_encode($hash)
                ]);
            }
        }

        // 2. Receive Tweet (POST)
        $data = $request->all();

        if (isset($data['tweet_create_events'])) {
            foreach ($data['tweet_create_events'] as $tweet) {
                
                // Skip your own tweets to avoid loops
                // You can find your user_id in the X dashboard
                if ($tweet['user']['id_str'] == 'YOUR_X_USER_ID') continue;

                OmnichannelMessage::create([
                    'conversation_id'   => 'CRM-TWITTER-' . time() . '-' . Str::random(3),
                    'external_thread_id'=> $tweet['id_str'],
                    'channel'           => 'twitter',
                    'direction'         => 'inbound',
                    'from_identity'     => $tweet['user']['id_str'],
                    'from_name'         => $tweet['user']['screen_name'],
                    'to_identity'       => 'YourBrandAccount',
                    'external_message_id'=> $tweet['id_str'],
                    'subject'           => 'Twitter Mention from @' . $tweet['user']['screen_name'],
                    'body_text'         => $tweet['text'],
                    'ticket_status'     => 'open',
                    'priority'          => 'normal',
                    'raw_payload_json'  => json_encode($tweet),
                ]);
            }
        }

        return response(200);
    }

    public function chatwootIntegartion()
    {
        return view('omnichannel.chatwoot');
    }

    public function cobrowserIntegartion()
    {
        return view('omnichannel.cobrowse');
    }

    public function ivrData(Request $request)
    {
        $from = $request->from_date 
        ? Carbon::createFromFormat('d/m/Y', $request->from_date)->format('Y-m-d')
        : null;

        $to = $request->to_date 
            ? Carbon::createFromFormat('d/m/Y', $request->to_date)->format('Y-m-d')
            : null;

        $apiUrl = "http://49.50.73.170/ivr_data_api.php";

        try {
                $response = Http::timeout(15)->get($apiUrl, [
                    'start_date' => $from,
                    'end_date'   => $to
                ]);
                // dd($response->body(),$from,$to);
                $data = $response->json();
                $collection = collect($data['data'] ?? []);

            } catch (\Exception $e) {
                // fallback data
                $collection = collect([]);
            }

        //  Pagination Logic
        $perPage = 10; // items per page
        $currentPage = LengthAwarePaginator::resolveCurrentPage();

        $currentItems = $collection->slice(($currentPage - 1) * $perPage, $perPage)->values();

        $ivrdata = new LengthAwarePaginator(
            $currentItems,
            $collection->count(),
            $perPage,
            $currentPage,
            [
                'path' => request()->url(),
                'query' => request()->query()
            ]
        );

        // dd($ivrdata);
        return view('omnichannel.ivrdata', compact('ivrdata'));
    }
    public function getChatwootSSOLink()
    {
        // $user = auth()->user();

        // IMPORTANT: ye Chatwoot ka user ID hona chahiye
        $chatwootUserId = 1; 

        $response = Http::withHeaders([
            'api_access_token' => env('CHATWOOT_API_TOKEN')
        ])->get(env('CHATWOOT_BASE_URL') . "/api/v1/users/{$chatwootUserId}/login");

        if ($response->successful()) {
            return response()->json([
                'status' => 'success',
                'url' => $response->json()['url']
            ]);
        }

        return response()->json([
            'status' => 'error',
            'message' => 'Failed to get SSO link'
        ]);
    }

    public function chatwootAutoLogin()
    {
        $client = new Client([
            'base_uri' => env('CHATWOOT_BASE_URL'),
            'verify' => false
        ]);

        try {
            $response = $client->post('/auth/sign_in', [
                'form_params' => [
                    'email' => 'singhprakhar359@gmail.com', 
                    'password' => 'Feb@2025'
                ]
            ]);

            return response()->json([
                'status' => 'success'
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => $e->getMessage()
            ]);
        }
    }


//  Create Complaint API
    // public function whatsappComplaintStore(Request $request)
    // {
    //     // dd($request->headers->all());
    //     //  Token check (optional)
    //     if ($res = $this->validateToken($request)) return;

    //     //  Custom validation
    //     $validator = Validator::make($request->all(), [
    //         'consumer_no' => 'required',
    //         'complaint_type' => 'required',
    //         'description' => 'required'
    //     ], [
    //         'consumer_no.required' => 'Consumer number is required',
    //         'complaint_type.required' => 'Complaint type is required',
    //         'description.required' => 'Description is required'
    //     ]);

    //     // Validation fail
    //     if ($validator->fails()) {
    //         return response()->json([
    //             'status' => false,
    //             'message' => 'Validation error',
    //             'errors' => $validator->errors()
    //         ], 422);
    //     }

    //     try {
    //         //  Ticket generate
    //         $ticket = 'COMP' . time() . rand(100,999);

    //         DB::table('whatsapp_complaints')->insert([
    //             'ticket_no' => $ticket,
    //             'consumer_no' => $request->consumer_no,
    //             'complaint_type' => $request->complaint_type,
    //             'description' => $request->description,
    //             'status' => 'open',
    //             'source' => 'whatsapp',
    //             'created_at' => now(),
    //             'updated_at' => now()
    //         ]);

    //         return response()->json([
    //             'status' => true,
    //             'ticket_no' => $ticket,
    //             'message' => 'Complaint created successfully'
    //         ]);

    //     } catch (\Exception $e) {

    //         // Log::error('Complaint Create Error: ' . $e->getMessage());

    //         return response()->json([
    //             'status' => false,
    //             'message' => 'Something went wrong',
    //             'error' => $e->getMessage() // optional (remove in production)
    //         ], 500);
    //     }
    // }

    public function whatsappComplaintStore(Request $request)
{
    // Token check (optional)
    if ($res = $this->validateToken($request)) return;

    //  Get params from query (GET request)
    $data = [
        'consumer_no' => $request->query('consumer_no'),
        'complaint_type' => $request->query('complaint_type'),
        'description' => $request->query('description')
    ];

    // Validation
    $validator = Validator::make($data, [
        'consumer_no' => 'required',
        'complaint_type' => 'required',
        'description' => 'required'
    ], [
        'consumer_no.required' => 'Consumer number is required',
        'complaint_type.required' => 'Complaint type is required',
        'description.required' => 'Description is required'
    ]);

    // Validation fail
    if ($validator->fails()) {
        return response()->json([
            'status' => false,
            'message' => 'Validation error',
            'errors' => $validator->errors()
        ], 422);
    }

    try {
        // Ticket generate
        $ticket = 'COMP' . time() . rand(100,999);

        DB::table('whatsapp_complaints')->insert([
            'ticket_no' => $ticket,
            'consumer_no' => $data['consumer_no'],
            'complaint_type' => $data['complaint_type'],
            'description' => $data['description'],
            'status' => 'open',
            'source' => 'whatsapp',
            'created_at' => now(),
            'updated_at' => now()
        ]);

        return response()->json([
            'status' => true,
            'ticket_no' => $ticket,
            'message' => 'Complaint created successfully'
        ]);

    } catch (\Exception $e) {

        return response()->json([
            'status' => false,
            'message' => 'Something went wrong',
            'error' => $e->getMessage() // remove in production
        ], 500);
    }
}

    //  Complaint Status API
    public function whatsappComplaintStatus(Request $request, $ticket_no)
    {
        //  Token check
        if ($res = $this->validateToken($request)) return;

        $complaint = DB::table('whatsapp_complaints')
            ->where('ticket_no', $ticket_no)
            ->first();

        if (!$complaint) {
            return response()->json([
                'success' => false,
                'message' => 'Invalid ticket number'
            ]);
        }

        return response()->json([
            'success' => true,
            'ticket_no' => $complaint->ticket_no,
            'consumer_no' => $complaint->consumer_no,
            'complaint_type' => $complaint->complaint_type,
            'status' => $complaint->status,
            'description' => $complaint->description,
            'created_at' => $complaint->created_at,
        ]);
    }

    public function whatsappMessageList(Request $request)
{
    // dd($request->all());
    try {
        $query = DB::table('whatsapp_complaints');

        // Filters
        if ($request->status) {
            $query->where('status', $request->status);
        }

        if ($request->consumer_no) {
            $query->where('consumer_no', $request->consumer_no);
        }

        if ($request->from_date && $request->to_date) {

            $from = Carbon::createFromFormat('d/m/Y', $request->from_date)->startOfDay();
            $to   = Carbon::createFromFormat('d/m/Y', $request->to_date)->endOfDay();

            $query->whereBetween('created_at', [$from, $to]);
        }

        // dd($query->toSql(), $query->getBindings());

        // Pagination
        $complaints = $query
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        // dd($complaints);

        return view('omnichannel.complaint_from_whatsapp', compact('complaints'));

    } catch (\Exception $e) {

        \Log::error('Complaint List Error: ' . $e->getMessage());

        return redirect()->back()->with('error', 'Something went wrong');
    }
}

    public function updateWhatsappComplaintStatus(Request $request)
{
    $validator = Validator::make($request->all(), [
        'ticket_no' => 'required',
        'status' => 'required|in:in_progress,closed'
    ]);

    if ($validator->fails()) {
        return response()->json([
            'status' => false,
            'message' => $validator->errors()->first()
        ]);
    }

    try {
        $updated = DB::table('whatsapp_complaints')
            ->where('ticket_no', $request->ticket_no)
            ->update([
                'status' => $request->status,
                'updated_at' => now()
            ]);

        if (!$updated) {
            return response()->json([
                'status' => false,
                'message' => 'Invalid ticket number'
            ]);
        }

        return response()->json([
            'status' => true,
            'message' => 'Status updated successfully'
        ]);

    } catch (\Exception $e) {

        return response()->json([
            'status' => false,
            'message' => 'Something went wrong'
        ]);
    }
}
public function EmailReplyForm($id)
{
    $email = DB::table('omnichannel_messages')->where('id', $id)->first();
    // dd($email);
    return view('omnichannel.email_reply_form2', compact('email'));
}

public function RegisterEmailComplaintAndSendReply(Request $request)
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
            'email.required' => 'Email is required.',
            'email.email' => 'Email must be a valid email address.',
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
            'consumer_no' =>'required|numeric|digits:11',
            'email' => 'required|email',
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
            
            if($request->category ==='New connection' || empty($request->consumer_no)){
                $getHoCoDoCode = DB::table('location_master')->where('sdo_code', $request->sdo_code)->first();
            }elseif(empty($request->consumer_no)){
                $getHoCoDoCode = DB::table('location_master')->where('sdo_code', $request->sdo_code)->first();
            }else{
                $getSdoCode = substr($request->consumer_no, 0, 3);
                $getHoCoDoCode = DB::table('location_master')->where('sdo_code', $getSdoCode)->first();
            }
           
            if (empty($getHoCoDoCode->co_code) || empty($getHoCoDoCode->do_code) || empty($getHoCoDoCode->sdo_code)) {
                return response()->json([
                    'success' => false,
                    'message' => 'Unable to determine complaint location. co_code, do_code, or sdo_code is missing.',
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
            if(!empty($request->email)){
                try {
                    Mail::raw($request->reply_message, function ($message) use ($request) {

                        $message->to($request->to_email)
                                ->subject($request->subject);

                        // CC handling
                        if (!empty($request->cc_email)) {
                            $ccEmails = array_filter($request->cc_email); // remove empty inputs
                            if (!empty($ccEmails)) {
                                $message->cc($ccEmails);
                            }
                        }

                         // BCC handling
                        if (!empty($request->bcc_email)) {
                            $bccEmails = array_filter($request->bcc_email);
                            if (!empty($bccEmails)) {
                                $message->bcc($bccEmails);
                            }
                        }
                    });
                } catch (\Exception $e) {
                    \Log::error("Reply Mail Failed: ".$e->getMessage());
                }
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
            // dd($request->message_id);
            DB::table('omnichannel_messages')
                        ->where('id', $request->message_id)
                        ->update([
                            'is_replied' => '1',
                            'updated_at' => now()
                        ]);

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

public function SentimentAnalysis(Request $request)
{
    $page = max((int) $request->get('page', 1), 1);

    $from_date = $request->get('from_date');
    $to_date   = $request->get('to_date');

    $result = [
        'data' => collect([]),
        'current_page' => 1,
        'last_page' => 1,
        'total' => 0,
        'per_page' => 10,
        'error' => null
    ];

    try {

        $response = app()->make(\App\Services\Dgvclapi::class)
            ->getConsumerRecodingCallForSentimentAnalysis($page, $from_date, $to_date);

        if (!is_array($response) || !isset($response['data'])) {
            $result['error'] = 'Invalid response from API';
            return view('sentimentanalysis', $result);
        }

        // Page overflow fix
        if ($page > $response['last_page'] && $response['last_page'] > 0) {
            $response = app()->make(\App\Services\Dgvclapi::class)
                ->getConsumerRecodingCallForSentimentAnalysis(
                    $response['last_page'],
                    $from_date,
                    $to_date
                );
        }

        $result = [
            'data' => collect($response['data']),
            'current_page' => $response['current_page'],
            'last_page' => $response['last_page'],
            'total' => $response['total'],
            'per_page' => $response['per_page'],
            'error' => $response['error'] ?? null
        ];

    } catch (\Exception $e) {
        $result['error'] = $e->getMessage();
    }

    return view('sentimentanalysis', $result);
}

public function SentimentAnalysisExportExcel(Request $request)
{
    $from_date = $request->get('from_date');
    $to_date   = $request->get('to_date');

    $service = app()->make(\App\Services\Dgvclapi::class);

    $allData = collect();
    $page = 1;

    try {

        do {
            $response = $service->getConsumerRecodingCallForSentimentAnalysis($page, $from_date, $to_date);

            if (!empty($response['data'])) {
                $allData = $allData->merge($response['data']);
            }

            $lastPage = $response['last_page'] ?? 1;
            $page++;

        } while ($page <= $lastPage);

    } catch (\Exception $e) {
        return back()->with('error', 'Failed to fetch data for export');
    }

    if ($allData->isEmpty()) {
        return back()->with('error', 'No data available for export');
    }

    //  Stream Excel (CSV format)
    $fileName = 'call_recordings_' . now()->format('dmY_His') . '.csv';

    return new StreamedResponse(function () use ($allData) {

        $handle = fopen('php://output', 'w');

        // Header row
        fputcsv($handle, [
            'Recording ID',
            'Channel',
            'Server IP',
            'Start Time',
            'Duration (min)'
        ]);

        foreach ($allData as $row) {
            fputcsv($handle, [
                $row['recording_id'] ?? '',
                $row['channel'] ?? '',
                $row['server_ip'] ?? '',
                $row['start_time'] ?? '',
                $row['length_in_min'] ?? ''
            ]);
        }

        fclose($handle);

    }, 200, [
        "Content-Type" => "text/csv",
        "Content-Disposition" => "attachment; filename={$fileName}",
    ]);
}

public function saveQaScoreForSentimentAnalysis(Request $request)
{
    $request->validate([
        'recording_id'   => 'required',
        'qa_score'       => 'required',
        'agent_tone'      => 'required|integer|min:1|max:10',
        'professionalism' => 'required|integer|min:1|max:10',
        'clarity'         => 'required|integer|min:1|max:10',
        'empathy'         => 'required|integer|min:1|max:10',
    ]);

    //  check already exists (update or insert)
    $existing = DB::table('qa_scores')
        ->where('recording_id', $request->recording_id)
        ->first();

    if ($existing) {
        // UPDATE
        DB::table('qa_scores')
            ->where('recording_id', $request->recording_id)
            ->update([
                'qa_score'        => $request->qa_score,
                'agent_tone'      => $request->agent_tone,
                'professionalism' => $request->professionalism,
                'clarity'         => $request->clarity,
                'empathy'         => $request->empathy,
                'updated_at'      => now()
            ]);
    } else {
        // INSERT
        DB::table('qa_scores')->insert([
            'recording_id'   => $request->recording_id,
            'qa_score'       => $request->qa_score,
            'agent_tone'     => $request->agent_tone,
            'professionalism'=> $request->professionalism,
            'clarity'        => $request->clarity,
            'empathy'        => $request->empathy,
            'created_at'     => now(),
            'updated_at'     => now()
        ]);
    }

    return response()->json([
        'status' => 'success',
        'message' => 'QA Score saved successfully'
    ]);
}

public function getManualQAScoreForSentimentAnalysis($recording_id)
{
    $score = DB::table('qa_scores')
        ->where('recording_id', $recording_id)
        ->first();

    return response()->json([
        'status' => 'success',
        'data' => $score
    ]);


}


public function getAIScore($recording_id)
{
    $page = request()->get('page', 1);
    // dd($page);
    $apiData = app()->make(\App\Services\Dgvclapi::class)
                        ->getConsumerRecodingCallForSentimentAnalysis($page);

    $record = collect($apiData['data'])
        ->firstWhere('recording_id', $recording_id);
    
        // dd($record);

    return response()->json([
        'status' => 'success',
        'data' => $record
    ]);
}

public function csatReport(Request $request)
{
    $page = max((int)$request->get('page', 1), 1);

    $from_date = $request->get('from_date');
    $to_date   = $request->get('to_date');

    $response = app()->make(\App\Services\Dgvclapi::class)
                    ->getCsatData($page, $from_date, $to_date);

    if (isset($response['error']) && $response['error'] === true) {
        return view('csatreport', [
            'data' => [],
            'error' => $response['message']
        ]);
    }

    return view('csatreport', [
        'data' => $response['data'] ?? [],
        'current_page' => $response['current_page'] ?? 1,
        'total_pages' => $response['total_pages'] ?? 1,
        'from_date' => $from_date,
        'to_date' => $to_date
    ]);
}

public function exportCsatExcel(Request $request)
{
    $from_date = $request->get('from_date');
    $to_date   = $request->get('to_date');

    $service = app()->make(\App\Services\Dgvclapi::class);

    $allData = collect();
    $page = 1;

    try {

        do {
            $response = $service->getCsatData($page, $from_date, $to_date);

            if (!empty($response['data'])) {
                $allData = $allData->merge($response['data']);
            }

            $lastPage = $response['total_pages'] ?? 1;
            $page++;

        } while ($page <= $lastPage);

    } catch (\Exception $e) {
        return back()->with('error', 'Export failed');
    }

    if ($allData->isEmpty()) {
        return back()->with('error', 'No data found');
    }

    return response()->streamDownload(function () use ($allData) {

        $handle = fopen('php://output', 'w');

        fputcsv($handle, [
            'Phone',
            'Campaign',
            'Status',
            'Call Date',
            'Length',
            'Comments',
            'Reason'
        ]);

        foreach ($allData as $row) {
            fputcsv($handle, [
                $row['phone_number'] ?? '',
                $row['campaign_id'] ?? '',
                $row['status'] ?? '',
                $row['call_date'] ?? '',
                $row['length_in_sec'] ?? '',
                $row['comments'] ?? '',
                $row['term_reason'] ?? ''
            ]);
        }

        fclose($handle);

    }, 'csat_report.csv');
}

    public function ahtReport(Request $request)
{
    $page = max((int)$request->get('page', 1), 1);

    $from_date = $request->get('from_date');
    $to_date   = $request->get('to_date');

    $response = app()->make(\App\Services\Dgvclapi::class)
                    ->getAHTData($page, $from_date, $to_date);

    if (isset($response['error']) && $response['error'] === true) {
        return view('ahtreport', [
            'data' => [],
            'error' => $response['message']
        ]);
    }

    return view('ahtreport', [
        'data' => $response['data'] ?? [],
        'current_page' => $response['current_page'] ?? 1,
        'total_pages' => $response['total_pages'] ?? 1,
        'from_date' => $from_date,
        'to_date' => $to_date
    ]);
}

public function exportAhtExcel(Request $request)
{
    $from_date = $request->get('from_date');
    $to_date   = $request->get('to_date');

    $service = app()->make(\App\Services\Dgvclapi::class);

    $allData = collect();
    $page = 1;

    try {

        do {
            $response = $service->getAHTData($page, $from_date, $to_date);

            if (!empty($response['data'])) {
                $allData = $allData->merge($response['data']);
            }

            $lastPage = $response['total_pages'] ?? 1;
            $page++;

        } while ($page <= $lastPage);

    } catch (\Exception $e) {
        return back()->with('error', 'Export failed');
    }

    if ($allData->isEmpty()) {
        return back()->with('error', 'No data found');
    }

    return response()->streamDownload(function () use ($allData) {

        $handle = fopen('php://output', 'w');

        fputcsv($handle, [
            'User',
            'Name',
            'Calls',
            'Total Time',
            'Talk Time',
            'Wait Time',
            'Dispo Time',
            'Pause Time',
            'Dead Time',
            'AHT'
        ]);

        foreach ($allData as $row) {
            fputcsv($handle, [
                $row['user'] ?? '',
                $row['name'] ?? '',
                $row['calls'] ?? 0,
                $row['total_time'] ?? '',
                $row['talk_time'] ?? '',
                $row['wait_time'] ?? '',
                $row['dispo_time'] ?? '',
                $row['pause_time'] ?? '',
                $row['dead_time'] ?? '',
                $row['aht'] ?? ''
            ]);
        }

        fclose($handle);

    }, 'aht_report.csv');
}

    public function callsAnsweredAbandonedReport(Request $request)
{
    $page = max((int)$request->get('page', 1), 1);

    $from_date = $request->get('from_date');
    $to_date   = $request->get('to_date');

    $response = app()->make(\App\Services\Dgvclapi::class)
                    ->callsAnsweredAbandonedApi($page, $from_date, $to_date);

    if (isset($response['error']) && $response['error'] === true) {
        return view('calls_answered_abandoned_report', [
            'data' => [],
            'error' => $response['message']
        ]);
    }

    return view('calls_answered_abandoned_report', [
        'data' => $response['data'] ?? [],
        'current_page' => $response['current_page'] ?? 1,
        'total_pages' => $response['total_pages'] ?? 1,
        'from_date' => $from_date,
        'to_date' => $to_date
    ]);
}

public function exportCaarExcel(Request $request)
{
    $from_date = $request->get('from_date');
    $to_date   = $request->get('to_date');

    $service = app()->make(\App\Services\Dgvclapi::class);

    $allData = collect();
    $page = 1;

    try {

        do {
            $response = $service->callsAnsweredAbandonedApi($page, $from_date, $to_date);

            if (!empty($response['data'])) {
                $allData = $allData->merge($response['data']);
            }

            $lastPage = $response['total_pages'] ?? 1;
            $page++;

        } while ($page <= $lastPage);

    } catch (\Exception $e) {
        return back()->with('error', 'Export failed');
    }

    if ($allData->isEmpty()) {
        return back()->with('error', 'No data found');
    }

    return response()->streamDownload(function () use ($allData) {

        $handle = fopen('php://output', 'w');

        fputcsv($handle, [
            'Date',
            'Offered Calls',
            'Answered Calls',
            'Agents Answered',
            'Abandoned Calls',
            'Abandon %',
            'Avg Answer Speed',
            'Avg Talk Time',
            'Total Talk Time',
            'Total Call Time'
        ]);

        foreach ($allData as $row) {
            fputcsv($handle, [
                $row['date'] ?? '',
                $row['offered_calls'] ?? 0,
                $row['answered_calls'] ?? 0,
                $row['agents_answered'] ?? 0,
                $row['abandoned_calls'] ?? 0,
                $row['abandon_percentage'] ?? 0,
                $row['avg_answer_speed'] ?? '',
                $row['avg_talk_time'] ?? '',
                $row['total_talk_time'] ?? '',
                $row['total_call_time'] ?? ''
            ]);
        }

        fclose($handle);

    }, 'calls_answered_abandoned_report.csv');
}
    public function callsAnsweredAbandonedReportExport()
    {
        $allData = [];
        $page = 1;

        do {
            $response = \Illuminate\Support\Facades\Http::get('http://49.50.73.170/cyserve/calls_answered_abandoned_api.php', [
                'page' => $page,
                'per_page' => 10 
            ]);

            $result = $response->json();

            $data = $result['data'] ?? [];
            $totalPages = $result['total_pages'] ?? 1;

            // merge data
            $allData = array_merge($allData, $data);

            $page++;

        } while ($page <= $totalPages);

        // CSV export (recommended)
        $filename = "calls_answered_abandoned_report.csv";

        $headers = [
            "Content-type" => "text/csv",
            "Content-Disposition" => "attachment; filename=$filename",
        ];

        $callback = function () use ($allData) {
            $file = fopen('php://output', 'w');

            fputcsv($file, [
                'Date',
                'Offered Calls',
                'Answered Calls',
                'Agents Answered',
                'Abandoned Calls',
                'Abandon %',
                'Avg Answer Speed',
                'Avg Talk Time',
                'Total Talk Time',
                'Total Call Time'
            ]);

            foreach ($allData as $row) {
                fputcsv($file, [
                    date('d/m/Y', strtotime($row['date'] ?? '')),
                    $row['offered_calls'] ?? 0,
                    $row['answered_calls'] ?? 0,
                    $row['agents_answered'] ?? 0,
                    $row['abandoned_calls'] ?? 0,
                    ($row['abandon_percentage'] ?? 0) . '%',
                    $row['avg_answer_speed'] ?? '00:00:00',
                    $row['avg_talk_time'] ?? '00:00:00',
                    $row['total_talk_time'] ?? '00:00:00',
                    $row['total_call_time'] ?? '00:00:00',
                ]);
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    public function configureSmtp()
    {
        // latest DB record
        $smtp = SmtpSetting::latest()->first();

        // agar DB empty hai to .env/config use karo
        $data = [
            'mail_mailer'      => $smtp->mail_mailer      ?? config('mail.default'),
            'mail_host'        => $smtp->mail_host        ?? config('mail.mailers.smtp.host'),
            'mail_port'        => $smtp->mail_port        ?? config('mail.mailers.smtp.port'),
            'mail_username'    => $smtp->mail_username    ?? config('mail.mailers.smtp.username'),
            'mail_password'    => $smtp->mail_password    ?? config('mail.mailers.smtp.password'),
            'mail_encryption'  => $smtp->mail_encryption  ?? config('mail.mailers.smtp.encryption'),
            'mail_from_address'=> $smtp->mail_from_address?? config('mail.from.address'),
            'mail_from_name'   => $smtp->mail_from_name   ?? config('mail.from.name'),
        ];

        return view('omnichannel.configure_smtp', compact('data'));
    }

    public function saveSmtp(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'mail_host' => 'required',
            'mail_port' => 'required|numeric',
            'mail_username' => 'required|email',
            'mail_password' => 'required',
            'mail_encryption' => 'required|in:tls,ssl',
            'mail_from_address' => 'required|email',
            'mail_from_name' => 'required',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'errors' => $validator->errors()
            ], 422);
        }

        SmtpSetting::create($request->all());

        return response()->json([
            'message' => 'SMTP saved successfully'
        ]);
    }

    public function configureImap()
    {
        // latest IMAP config from DB
        $imap = \DB::table('imap_settings')->orderBy('id', 'desc')->first();

        // fallback defaults (for first time UI)
        $data = [
            'imap_host'        => $imap->host ?? 'imap.gmail.com',
            'imap_port'        => $imap->port ?? 993,
            'imap_username'    => $imap->email ?? '',
            'imap_password'    => isset($imap->password) ? \Crypt::decrypt($imap->password) : '',
            'imap_encryption'  => $imap->encryption ?? 'ssl',
            'imap_protocol'    => $imap->protocol ?? 'imap',
            'imap_validate_cert' => $imap->validate_cert ?? 0,
        ];

        return view('omnichannel.configure_imap', compact('data'));
    }

    public function saveImap(Request $request)
    {
        $validator = \Validator::make($request->all(), [
            'imap_host'        => 'required',
            'imap_port'        => 'required|numeric',
            'imap_username'    => 'required|email',
            'imap_password'    => 'required',
            'imap_encryption'  => 'required|in:ssl,tls',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'errors' => $validator->errors()
            ], 422);
        }

        \DB::insert("
            INSERT INTO imap_settings 
            (email, password, host, port, encryption, protocol, validate_cert, active, created_at, updated_at)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, NOW(), NOW())
        ", [
            $request->imap_username,
            \Crypt::encrypt($request->imap_password),
            $request->imap_host,
            $request->imap_port,
            $request->imap_encryption,
            'imap',
            0,
            1
        ]);

        return response()->json([
            'message' => 'IMAP saved successfully'
        ]);
    }
    public function formBuilder()
    {
        return view('form-builder.form-create');
    }

    public function facebookCompaint()
    {
        return view('omnichannel.facebook_complaint');
    }

    public function socialMediaComplaint()
    {
        $socialMedias = DB::table('social_media_master')
                        ->where('status', 1)
                        ->get();
        // dd($socialMedias);
        return view('omnichannel.socialmediacomplaint', compact('socialMedias'));
    }
    
    public function configureSocialMedia()
    {
        $socials = DB::table('social_media_master')->get()->keyBy('platform');
        return view('omnichannel.configure_socialmedia', compact('socials'));
    }


    public function saveSocialMediaCredentials(Request $request)
{
    $request->validate([
        'platform' => 'required',
        'url' => 'nullable|url',
        'email' => 'nullable|email',
        'password' => 'nullable',
        'access_token' => 'nullable',
    ]);

    DB::table('social_media_master')->updateOrInsert(
        ['platform' => $request->platform], // unique per platform
        [
            'name' => ucfirst($request->platform),
            'url' => $request->url,
            'email' => $request->email,
            'password' => $request->password, //  encrypt in production
            'access_token' => $request->access_token,
            'icon' => $request->icon,
            'updated_at' => now(),
            'created_at' => now()
        ]
    );

    return response()->json([
        'message' => ucfirst($request->platform) . ' credentials saved successfully'
    ]);
}

    public function complaintRegisterByOmniChannel(Request $request)
    {
        $id = Auth::user()->id;
        $role_id = User::where('id', $id)->pluck('role_id')->first();
        $priorities = ComplaintPriority::all();
        return view('complaint.omnichannel_complaint_form',compact('id','role_id','priorities'));
    }

    // list page
public function slaMaster()
{
    $slas = SlaMaster::where('status',1)->latest()->get();

    if(request()->ajax()){
        return response()->json(['slas' => $slas]);
    }

    return view('omnichannel.configure_sla', compact('slas'));
}

public function saveSla(Request $request)
{
    $request->validate([
        'name' => 'required',
        'sla_time' => 'required|numeric'
    ]);

    $sla = SlaMaster::updateOrCreate(
        ['id' => $request->id],
        [
            'name' => $request->name,
            'sla_time' => $request->sla_time,
            'status' => 1
        ]
    );

    return response()->json([
        'message' => 'SLA saved successfully',
        'data' => $sla
    ]);
}

// DELETE (status = 0)
public function deleteSla(Request $request)
{
    SlaMaster::where('id', $request->id)->update(['status' => 0]);

    return response()->json(['message' => 'Deleted successfully']);
}

public function campaignList(Request $request)
{
    $page = max((int)$request->get('page', 1), 1);

    $response = app()->make(\App\Services\Dgvclapi::class)
                    ->getCampaignList($page);

    if (isset($response['error']) && $response['error']) {
        return view('omnichannel.campaign_list', [
            'data' => [],
            'current_page' => 1,
            'total_pages' => 1,
            'error' => $response['message']
        ]);
    }

    return view('omnichannel.campaign_list', [
        'data' => $response['data'],
        'current_page' => $response['current_page'],
        'total_pages' => $response['total_pages'],
        'total_records' => $response['total_records'],
        'error' => null
    ]);
}
}

