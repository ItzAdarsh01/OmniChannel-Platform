<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\ComplaintMaster;
use App\Models\User;
use App\Models\Module;
use App\Models\Userpermission;
use Illuminate\Support\Facades\Validator;
use App\Models\ComplaintAssigned;
use App\Services\SmsService;
use App\Mail\AssignedDGVCLUserMail;
use App\Mail\ComplaintResolvedMail;
use App\Mail\ComplaintAssignmentConsumerMail;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use App\Services\ComplaintFilterService;
use Auth,DB;
use DateTime;
use Illuminate\Support\Facades\URL;
use App\Mail\ComplaintFeedbackMail;

class CreatedComplaintController extends Controller
{
    public function index(Request $request, ComplaintFilterService $filterService){
        // dd($request->complaint_from);
        $userId = Auth::user()->id;
        $userRoleId = Auth::user()->role_id;
        $query = DB::table('complaint_master as cm')
            ->join('users', 'cm.user_master_id', '=', 'users.id')
            ->select([
                'cm.*',
                'users.name as user_name',
                DB::raw("DATE_FORMAT(cm.complain_date, '%d/%m/%Y %H:%i:%s') as complain_date")
            ]);
        $mobile = trim($request->commobile);
        $length = Str::length($mobile);
        // Role-Based Access Control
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
        if($request->complaint_from)
        {
            $query->where('cm.complaint_from',$request->complaint_from);
        }
        // Final result
        $query = $filterService->applyRoleFilters($query, $userRoleId, $userId);
        $complaintList = $query->orderByDesc('cm.id')->paginate(10);
        $taggedComplaints = DB::table('complaint_tag_logs as t')
                                    ->join('complaint_master as cm', 'cm.complain_no', '=', 't.complaint_no')
                                    ->where('t.assigned_agent_id', auth()->id())
                                    ->where('t.is_read', 0)
                                    ->select('cm.complain_no', 't.notes')
                                    ->latest('t.id')
                                    ->get();

        if ($taggedComplaints->count() > 0) 
        {
            DB::table('complaint_tag_logs')
                ->where('assigned_agent_id', auth()->id())
                ->where('is_read', 0)
                ->update(['is_read' => 1]);
        }
                
        $moduleid = Module::where('module_name', 'vip/notorious consumer')->first()->id ?? null;
        $userPermission = Userpermission::where('user_id', $userId)->where('module_id', $moduleid)->first();
        
        $user_role_id = $userRoleId;
        return view('complaint.new-complaint-list',
                    compact('complaintList','user_role_id','taggedComplaints'));
    }

    public function complaintAssignProcess(Request $request){

        $userid=Auth::user()->id;
        $user_role_id = Auth::user()->role_id;
        \Log::info('Request Data:', $request->all());
        if($request->complaint_AsignType =='assign'){
            $request['remark'] = 'Assign';
        }elseif($request->complaint_AsignType =='reassign'){
            $request['assigned_user_id'] = $request->assigned_user_id;
        }elseif($request->complaint_AsignType =='resolved'){
            $request['assigned_user_id'] = $userid;
        }else{
            $request['assigned_user_id'] = $userid;
        }
        $validator = Validator::make($request->all(), [
            'complaint_id' => 'required|exists:complaint_master,id',
            'complaint_AsignType' => 'required',
            'assigned_user_id' => 'required|exists:users,id',
            'remark' => 'required|string',
        ]);
        
        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()]);
        }
        $comData = DB::table('complaint_master')->where('id', $request->complaint_id)->first();
        $comAssignData = DB::table('users')->where('id', $request->assigned_user_id)->first();
        if($request->complaint_AsignType =='assign'){
            $mesageText = 'Assign';
            $assigned_reassigned_resolved = 1;
            $complain_status = 2;
            $remarks ='Assign';
            $message = 'Dear '.$comAssignData->name.', A new complaint '.$comData->complain_no.' has been assigned to you. Kindly check your panel and update the status. - DGVCL';
            $otp_mobile = $comAssignData->mobile_no;
            $user_email=$comAssignData->email;
            $consumer_email=$comData->email;
            $mailType = 'a';
            $asignedUser = $comAssignData->name;
            $complaintDate = $comData->complain_date;
        }elseif($request->complaint_AsignType =='reassign'){
            $mesageText = 'Reassign';
            $assigned_reassigned_resolved = 2;
            $complain_status = 2;
            $remarks =$request->remark;
            $message = 'Dear '.$comAssignData->name.', A new complaint '.$comData->complain_no.' has been assigned to you. Kindly check your panel and update the status. - DGVCL';
            $otp_mobile = $comAssignData->mobile_no;
            $user_email=$comAssignData->email;
            $consumer_email=$comData->email;
            $mailType = 'a';
            $asignedUser = $comAssignData->name;
            $complaintDate = $comData->complain_date;
        }elseif($request->complaint_AsignType =='resolved'){
            $mesageText = 'Resolved';
            $assigned_reassigned_resolved = 3;
            $complain_status = 3;
            $remarks =$request->remark;
            //updated
            // $consumer_email=$comData->email;
            // $mailType = 'r';
            // $complaintDate = $comData->complain_date;
            // $feedback_link = URL::temporarySignedRoute('feedback.show',now()->addHours(24),['complaint_no' => $comData->complain_no]);
            //$message = 'Dear '.$comData->complainant_name.', Your complaint '.$comData->complain_no.' is now resolved. - DGVCL';
            //$otp_mobile = $comData->mobile_no;
            
            
            
        }else{
            $mesageText = 'Cancel';
            $assigned_reassigned_resolved = 4;
            $complain_status = 5;
            $remarks =$request->remark;
            $mailType = 'c';
        }
       
        DB::beginTransaction();
        // ComplaintAssigned::updateOrCreate(
        //     ['complaint_id' => $request->complaint_id],
        //     ['assigned_user_id' => $request->assigned_user_id]
        // );
        $complaint = ComplaintMaster::where('id', $request->complaint_id)->first();
        try {
            if($request->complaint_AsignType =='assign')
            {
            DB::table('complaint_history_detail')->insert([
                'complain_no' => $complaint->complain_no,
                //'last_complain_owner' => $complaint->user_master_id,
                'current_complain_owner' => $request->assigned_user_id,
                'last_complain_owner' => $userid,
                'complain_sts' => 1,
            ]);
            }
            elseif($request->complaint_AsignType =='reassign')
            {
                $last_complain_owner = ComplaintAssigned::where('complaint_id', $request->complaint_id)->first();
                    DB::table('complaint_history_detail')->insert([
                    'complain_no' => $complaint->complain_no,
                    //'last_complain_owner' => $last_complain_owner->assigned_user_id,
                    'current_complain_owner' => $request->assigned_user_id,
                    'remarks' => $remarks,
                    'last_complain_owner' => $userid,
                    'complain_sts' => 2,
            ]);
            }
            elseif($request->complaint_AsignType =='resolved')
            {
                // Get the last assigned user
                $complain_owner = ComplaintAssigned::where('complaint_id', $request->complaint_id)->first();
                DB::table('complaint_history_detail')->insert([
                    'complain_no' => $complaint->complain_no,
                    //'last_complain_owner' => $complain_owner ? $complain_owner->assigned_user_id : $complaint->user_master_id,
                    'current_complain_owner' => $userid,
                    'remarks' => $remarks,
                    'last_complain_owner' => $userid,
                    'complain_sts' => 3,
                ]);

            }

            ComplaintAssigned::updateOrCreate(
                ['complaint_id' => $request->complaint_id],
                ['assigned_user_id' => $request->assigned_user_id]
            );
            DB::table('complaint_master')->where('id', $request->complaint_id)
                                        ->update(['assigned_reassigned_resolved' => $assigned_reassigned_resolved,
                                        'complain_status' => $complain_status]);
            DB::commit();
            if(!empty($otp_mobile) && !empty($message)){
                $complaintNo = $complaint->complain_no;
                $templateId = '1207174297542540000';
                $result = SmsService::sendAclgatewaySms($otp_mobile, $message, $mesageText, $complaintNo, $templateId);
            }
            try {
                if(!empty($user_email)){
                    $complaintMailData = [
                        'id' => $complaint->complain_no,
                        'customer_name' => $comAssignData->name,
                        'status' => $mesageText
                    ];
                    
                    Mail::to($user_email)->send(new AssignedDGVCLUserMail($complaintMailData));
                    DB::table('email_sms_logs')->insert([
                        'email_sms' => $mesageText,
                        'user_send' => $complaint->complain_no,
                        'user_to' => $user_email,
                        'status' => 1, 
                        'mode' => 'Email',
                        'api_response' => 'success',
                    ]);
                    Log::info('Complaint Assign User email sent successfully! with Complaint ID: ' . ($complaint->complain_no ?? ''), ['email' => $user_email ?? '']);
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
                if (!empty($consumer_email) && $mailType =='a') {
                    $complaintMailData = [
                        'id' => $complaint->complain_no,
                        'customer_name' => $comData->complainant_name,
                        'status' => $mesageText,
                        'complaint_date' => $complaintDate,
                        'assigned_user' => $asignedUser,
                    ];
                    Mail::to($consumer_email)->send(new ComplaintAssignmentConsumerMail($complaintMailData));
                    DB::table('email_sms_logs')->insert([
                        'email_sms' => $mesageText,
                        'user_send' => $complaint->complain_no,
                        'user_to' => $consumer_email,
                        'status' => 1, 
                        'mode' => 'Email',
                        'api_response' => 'success',
                    ]);
                    Log::info('Complaint Resolved email sent successfully! with Complaint ID: ' . ($complaint->complain_no ?? ''), [
                        'email' => $consumer_email,
                    ]);
                }
                // if (!empty($consumer_email) && $mailType =='r') {
                //     $complaintMailData = [
                //         'id' => $complaint->complain_no,
                //         'customer_name' => $comData->complainant_name,
                //         'status' => $mesageText,
                //         'complaint_date' => $complaintDate,
                //         // 'assigned_user' => $asignedUser,
                //     ];
                //     Mail::to($consumer_email)->send(new ComplaintFeedbackMail($complaintMailData, $feedback_link));
                //     DB::table('email_sms_logs')->insert([
                //         'email_sms' => $mesageText,
                //         'user_send' => $complaint->complain_no,
                //         'user_to' => $consumer_email,
                //         'status' => 1, 
                //         'mode' => 'Email',
                //         'api_response' => 'success',
                //     ]);
                //     Log::info('Complaint Resolved email sent successfully! with Complaint ID: ' . ($complaint->complain_no ?? ''), [
                //         'email' => $consumer_email,
                //     ]);
                // }
                } catch (\Exception $e) {
                    DB::table('email_sms_logs')->insert(['email_sms' => $mesageText,
                        'user_send' => $complaint->complain_no,
                        'user_to' => $consumer_email,
                        'status' => 1, 
                        'mode' => 'Email',
                        'api_response' => $e->getMessage(),
                    ]);
                }
            return response()->json(['success' => 'Complaint '.$mesageText.' successfully!']);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['errors' => ['Error occurred while process.']]);
        }
    }

    public function tagComplaint(Request $request)
    {
        DB::table('complaint_tag_logs')->insert([
            'complaint_no'      => $request->complaint_no,
            'current_agent_id'  => auth()->id(),
            'assigned_agent_id' => $request->assigned_agent_id,
            'notes'             => $request->notes,
            'created_at'        => now(),
            'updated_at'        => now()
        ]);

        // Main transfer logic
        DB::table('complaint_master')
            ->where('complain_no', $request->complaint_no)
            ->update([
                'user_master_id' => $request->assigned_agent_id
            ]);

        return response()->json(['status' => 'success']);
    }

    public function getAgents()
        {
            $agents = DB::table('users')
                ->where('role_id', 4) // agent role
                ->select('id', 'name')
                ->get();

            return response()->json($agents);
        }

}
