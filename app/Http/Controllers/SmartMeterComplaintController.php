<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\ComplaintMaster;
use App\Models\User;
use App\Models\Module;
use App\Models\Userpermission;
use Illuminate\Support\Facades\Validator;
use App\Models\ComplaintAssigned;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use App\Services\ComplaintFilterService;
use Auth,DB;
use DateTime;
use App\Services\SmartMeterApiService;

class SmartMeterComplaintController extends Controller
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
        // $query = $filterService->applyRoleFilters($query, $userRoleId, $userId);
        // $complaintList = $query->orderByDesc('cm.id')->whereNotNull('cm.hd_ticket_id')->whereNotNull('cm.smo_ticket_id')->paginate(10);
        // $complaintList = $query->orderByDesc('cm.id')->whereNotNull('cm.smo_ticket_id')->paginate(10);
        $complaintList = $query->whereNotNull('cm.smo_ticket_id')
                       ->orderByDesc('cm.id')
                       ->paginate(10);
        
        // $moduleid = Module::where('module_name', 'vip/notorious consumer')->first()->id ?? null;
        // $userPermission = Userpermission::where('user_id', $userId)->where('module_id', $moduleid)->first();
        
        $user_role_id = $userRoleId;
        return view('complaint.smartmeter-complaint-list',
                    compact('complaintList','user_role_id'));
    }

    public function getSmartMeterCompaintDetails($id){
       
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

            $smartMeter = new SmartMeterApiService();
            $smartMeterDetails = $smartMeter->getSmartMeterComplaintStatus($complaintdetails->hd_ticket_id,$complaintdetails->smo_ticket_id);
            $smartMeterDetailsArray = $smartMeterDetails->getData(true);
            // dd($smartMeterDetails);
            
            
            $data->complaint_history = $complaint_historys;
            $data->complaint_followup = $complaint_followup;
            $data->allcomplaint_followup = $allcomplaint_followup_details;
            $data->follow_up_SDO = $followUpSDO;
            $data->combined_history = $combined_history;
            $data->smart_meter_details =  $smartMeterDetailsArray;

        }
        // dd($data->complaintdetail);
        return response()->json($data);

    }
}
