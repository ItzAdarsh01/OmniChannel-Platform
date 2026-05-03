<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\ComplaintMaster;
use Illuminate\Support\Str;
use App\Services\ComplaintFilterService;
use Auth, DB;
use DateTime;
use Carbon\Carbon;

class DashboardController extends Controller
{
   public function index(){
        $userId = Auth::user()->id;
        $userRoleId = Auth::user()->role_id;
        $facebookOpenCommentsCount = DB::table('facebook_comments')->where('status', 'open')->count();
        $whatsappOpenMessagesCount = DB::table('whatsapp_complaints')->where('status', 'open')->count();
        return view('dashboard2', [
                    'facebookCount' => $facebookOpenCommentsCount,
                    'whatsappCount' => $whatsappOpenMessagesCount
                    ]);
   }

   public function filterComplaints(Request $request, ComplaintFilterService $filterService)
        {
            $userId = Auth::user()->id;
            $userRoleId = Auth::user()->role_id;
           // $query = ComplaintMaster::query();
            $query = DB::table('complaint_master as cm');

            // Filtering based on request values
            if ($request->from_date) {
            $fromDate = \Carbon\Carbon::createFromFormat('d/m/Y', $request->from_date)->format('Y-m-d');
                $query->whereDate('cm.created_at', '>=', $fromDate);
            }

            if ($request->to_date) {
            $toDate = \Carbon\Carbon::createFromFormat('d/m/Y', $request->to_date)->format('Y-m-d');
                $query->whereDate('cm.created_at', '<=', $toDate);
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
            if ($request->type_of_complaint) {
                $query->where('cm.complain_type_id', $request->type_of_complaint);
            }
            if ($request->complaint_category) {
                $query->where('cm.category', $request->complaint_category);
            }

            if ($request->complaint_subcategory) {
                $query->where('cm.subcategory', $request->complaint_subcategory);
            }
            $query = $filterService->applyRoleFilters($query, $userRoleId, $userId);
            // Get filtered complaints
            $filteredComplaints = $query->get();
            // Count Summary
            $totalComplaints = $filteredComplaints->count();
            $complaintsAssigned = $filteredComplaints->where('complain_status', 2)->count();
            $complaintsPendingToAssign = $filteredComplaints->where('complain_status', 1)->count();
            $complaintsResolved = $filteredComplaints->where('complain_status', 3)->count();
            // $compalintsPendingToResolve = $complaintsAssigned + $complaintsPendingToAssign;
            $complaintsClosed = $filteredComplaints->where('complain_status', 4)->count();
            $callbackRequired = $filteredComplaints->where('callback_required', 1)->count();
            // $complaintsPendingToClose = $complaintsAssigned  + $complaintsPendingToAssign + $complaintsResolved;
            // $complaintgenerated = ($complaintsAssigned + $complaintsClosed)
            // $typeOfComplaintsCount = $query
            //         ->join('type_of_complaint', 'cm.complain_type_id', '=', 'type_of_complaint.id')
            //         ->select('type_of_complaint.name_en', DB::raw('count(*) as count'))
            //         ->groupBy('type_of_complaint.name_en')
            //         ->get();
            $typeOfComplaintsCountquery = clone $query;
            $typeOfComplaintsCount = $typeOfComplaintsCountquery
                    ->join('type_of_complaint', 'cm.complain_type_id', '=', 'type_of_complaint.id')
                    ->select('type_of_complaint.name_en', DB::raw('count(*) as count'))
                    ->groupBy('type_of_complaint.name_en')
                    ->get();   
            $ratingcountquery = clone $query;
            $ratingcount = $ratingcountquery->join('complaint_followup as cf','cm.id','=','cf.complaint_master_pid')
                                            ->select('cf.rating',DB::raw('count(*) as count'))
                                            ->groupBy('cf.rating')
                                            ->get();
            // dd($complaintsClosed);

            return response()->json([
            //   'filtered_complaints' => $filteredComplaints,
                'total_complaints' => $totalComplaints,
                'complaints_assigned' => $complaintsAssigned,
                'complaints_pending_to_assign' => $complaintsPendingToAssign,
                'complaints_resolved' => $complaintsResolved,
                // 'complaints_pending_to_resolve' => $compalintsPendingToResolve,
                'complaints_closed' => $complaintsClosed,
                // 'complaints_pending_to_close' => $complaintsPendingToClose,
                'type_of_complaints_count' => $typeOfComplaintsCount,
                'ratingcount' =>$ratingcount,
                'callback_required_count' => $callbackRequired,

            ]);
        }

public function ComplaintListByStatusRating(Request $request, ComplaintFilterService $filterService)
{
    // dd($request->all());
    $userId = Auth::user()->id;
    $userRoleId = Auth::user()->role_id;
    //$query = ComplaintMaster::query();
    $query = DB::table('complaint_master as cm')
        ->leftJoin('users', 'cm.user_master_id', '=', 'users.id')
        ->select([
            'cm.*',
            'users.name as user_name',
            DB::raw("DATE_FORMAT(cm.complain_date, '%d/%m/%Y %h:%i %p') as complain_date")
        ]);
    $headingName ='';
    $status = $request->input('status');
    //dd($status);
    $rating = $request->input('rating');
    $fromDate = null;
    $toDate = null;
    $mobile = trim($request->commobile);
    $length = Str::length($mobile);
    // Filters
    if ($request->from_date && $request->to_date) {
        $from = DateTime::createFromFormat('d/m/Y', $request->from_date)->format('Y-m-d').' 00:00:00';
        $to   = DateTime::createFromFormat('d/m/Y', $request->to_date)->format('Y-m-d') . ' 23:59:59';
        $query->whereBetween('cm.created_at', [$from, $to]);
    }
    if ($request->filled('honame')) {
        $query->where('cm.ho_code', $request->input('honame'));
    }
    if ($request->filled('coname')) {
        $query->where('cm.co_code', $request->coname);
    }

    if ($request->filled('doname')) {
        $query->where('cm.do_code', $request->doname);
    }

    if ($request->filled('sdoname')) {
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
    if ($request->filled('type_of_complaint')) {
        $query->where('cm.complain_type_id', $request->type_of_complaint);
    }
    if ($request->filled('complaint_category')) {
        $query->where('cm.category', $request->complaint_category);
    }

    if ($request->filled('complaint_subcategory')) {
        $query->where('cm.subcategory', $request->complaint_subcategory);
    }

    if($request->has('callback'))
    {
        $query->where('cm.callback_required', $request->callback);
    }
    if ($status === 'Assign') {
        $headingName = 'Complaints Assigned ';
        $query->where('complain_status', 2);
    } elseif ($status === 'Pending To Assign') {
        $headingName = 'Complaints Pending To Assign ';
        $query->where('complain_status', 1);
    } elseif ($status === 'Complain Resolved') {
        $headingName = 'Complaints Resolved ';
        $query->where('complain_status', 3);
    }
    else if($status === 'Complain Closed') {
        $headingName = 'Complaints Closed';
        $query->where('complain_status',4);
    }
    else if($status === 'Callback Required') {
        $headingName = 'Callback Required Complaints';
        $query->where('callback_required',1);
    }
    if($rating)
        {
            $query->join('complaint_followup', 'complaint_followup.complaint_master_pid', '=', 'cm.id')
            ->where('complaint_followup.rating', $rating)
            ->select('cm.*', 'complaint_followup.rating', 'complaint_followup.remark');
            $query = $filterService->applyRoleFilters($query, $userRoleId, $userId);
            $complaints = $query->paginate(10);
            $headingName = $rating.' Star Complaints';
            return view('ratings.ratings', compact('complaints', 'rating','headingName'));
    }else{
        $headingName ='Registered Complaints';
    }
    //dd($userRoleId,$userId);
    // dd($query->toSql());
    $query = $filterService->applyRoleFilters($query, $userRoleId, $userId);
    $complaints = $query->orderByDesc('cm.id')->paginate(10);
    //dd($query->toSql());
    return view('dashboardcomplaintlist', compact('complaints','headingName'));
}

public function frtDashboard(Request $request)
{
    $from = $request->input('from_date');
    $to = $request->input('to_date');
    // dd($from,$to);
    $query = DB::table('complaint_master')
                ->leftJoin('complaint_assigned', 'complaint_master.id', '=', 'complaint_assigned.complaint_id')
                ->leftJoin('users', 'complaint_assigned.assigned_user_id', '=', 'users.id')
                ->where('users.role_id', 11); //  role_id 11 is for FRT users

    //Apply date filter if provided
        if ($from) {
        $from = Carbon::createFromFormat('d/m/Y', $from)->format('Y-m-d');
        }

        if ($to) {
            $to = Carbon::createFromFormat('d/m/Y', $to)->format('Y-m-d');
        }

        if ($from && $to) {
            $query->whereBetween('complaint_master.complain_date', [$from.' 00:00:00', $to.' 23:59:59']);
        } elseif ($from) {
            $query->where('complaint_master.complain_date', '>=', $from.' 00:00:00');
        } elseif ($to) {
            $query->where('complaint_master.complain_date', '<=', $to.' 23:59:59');
        }
    $frtComplaintsCount = $query->count();

    $frtComplaintsPending = clone $query;
    $frtComplaintsPendingCount = $frtComplaintsPending->where('complaint_master.complain_status', 2)->count();

    $frtComplaintsResolved = clone $query;
    $frtComplaintsResolvedCount = $frtComplaintsResolved->whereIn('complaint_master.complain_status', [3, 4])->count();

    $frtComplaintsClosed = clone $query;
    $frtComplaintsClosedCount = $frtComplaintsClosed->where('complaint_master.complain_status', 4)->count();    

    $urbanComplaints = clone $query;
    $urbanComplaintsCount = $urbanComplaints->leftJoin('location_master', function ($join) {
                                                        $join->on('complaint_master.co_code', '=', 'location_master.co_code')
                                                             ->on('complaint_master.do_code', '=', 'location_master.do_code')
                                                            ->on('complaint_master.sdo_code', '=', 'location_master.sdo_code')
                                                            ->on('complaint_master.district', '=', 'location_master.district')
                                                            ->on('complaint_master.taluka', '=', 'location_master.taluka')
                                                            ->on('complaint_master.area', '=', 'location_master.area');
                                                    })
                                            ->where('location_master.area_type','urban')
                                            ->distinct('complaint_master.id')
                                            ->count();
    
                                            // dd($urbanComplaintsCount);
                                            // dd($urbanComplaintsCount->toSql());
    $ruralComplaintsCount = $frtComplaintsCount - $urbanComplaintsCount;

    $data = [
        'frtComplaintsCount' => $frtComplaintsCount,
        'frtComplaintsPendingCount' => $frtComplaintsPendingCount,
        'frtComplaintsResolvedCount' => $frtComplaintsResolvedCount,
        'frtComplaintsClosedCount' => $frtComplaintsClosedCount,
        'urbanComplaintsCount' => $urbanComplaintsCount,
        'ruralComplaintsCount' => $ruralComplaintsCount,
        'old_from' => $request->input('from_date'),
        'old_to' => $request->input('to_date'),
    ];

 
    // dd($data);

    // dd($frtComplaintsCount);
    return view('frtdashboard',$data);
}

}
