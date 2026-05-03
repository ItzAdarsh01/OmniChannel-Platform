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
use Illuminate\Support\Str;
use Auth,DB;
use DataTables;
use DateTime;

class AllComplaintBinController extends Controller
{
    public function index(Request $request){
        $id=Auth::user()->id;
        $user_role_id = Auth::user()->role_id;
        //$complaintList = DB::table('complaint_master')->select('*')->orderBy('id','desc')->paginate(10);
        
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
        if ($request->cStatus) {
            $query->where('cm.complain_status', $request->cStatus);
        }
        if ($mobile && $length == 10) {
            $query->where('cm.mobile_no', $mobile);
        } elseif ($mobile) {
            //dd($mobile);
            $query->where('cm.complain_no', $mobile);
        }
        $complaintList = $query->orderByDesc('cm.id')->paginate(10);
        
        $moduleid = Module::where('module_name', 'vip/notorious consumer')->first()->id ?? null;
        $userPermission = Userpermission::where('user_id', $id)->where('module_id', $moduleid)->first();

        return view('complaint.allcomplaintbin',
                    compact('complaintList','user_role_id'));
    }
    public function allComplaintList(Request $request){
        $id = Auth::user()->id;
        $user_role_id = Auth::user()->role_id;
        $complaintList = DB::table('complaint_master')
                    ->select([
                        'complaint_master.*',
                        'users.name as user_name',
                        DB::raw("DATE_FORMAT(complaint_master.complain_date, '%d/%m/%Y %h:%i %p') as complain_date")
                    ])
                    ->join('users', 'complaint_master.user_master_id', '=', 'users.id')
                    ->orderBy('complaint_master.id', 'desc')
                    ->get();

        if ($request->ajax()) {
            return DataTables::of($complaintList)
            ->addColumn('complain_no', function ($row) {
               return '<a href="#" id="sentMessage" onClick="openModelData('.$row->id.')" data-toggle="modal" data-target="#largeModal" alt="Click and View Complaint">'.$row->complain_no??"N/A".'</a>';
            })
            ->addColumn('priority', function ($row) {
                switch ($row->complaint_priority) {
                    case 1:
                        return '<span class="btn btn-outline-danger btn-sm">High</span>';
                    case 2:
                        return '<span class="btn btn-outline-info btn-sm">Moderate</span>';
                    default:
                        return '<span class="btn btn-outline-warning btn-sm">Low</span>';
                }
            })
            ->addColumn('status', function ($row) {
                switch ($row->assigned_reassigned_resolved) {
                    case 1:
                        return '<span class="badge" style="background-color:#F0E68C;color: black;padding: 8px 16px; font-size: 14px; border-radius: 6px;">Pending</span>';
                    case 2:
                        return '<span class="badge" style="background-color:#563d7c; color: white;padding: 8px 16px; font-size: 14px; border-radius: 6px;">Reassigned</span>';
                    case 3:
                        return '<span class="badge" style="background-color:#90EE90; color: black;padding: 8px 16px; font-size: 14px; border-radius: 6px;">Resolved</span>';
                    case 4:
                        return '<span class="badge" style="background-color:#d01469; color: white;padding: 8px 16px; font-size: 14px; border-radius: 6px;">Cancelled</span>';
                    default:
                        return '<span class="badge badge-secondary">Pending</span>';
                }
            })
            ->addColumn('action', function ($row) use ($user_role_id) {
                $select = '';
                $checkAssigned = DB::table('complaint_history_detail')->where('complain_no', $row->complain_no)->count();
            
                if ($user_role_id != 12) {
                    $selected1 = $row->assigned_reassigned_resolved == 1 ? 'selected' : '';
                    $selected2 = $row->assigned_reassigned_resolved == 2 ? 'selected' : '';
                    $selected3 = $row->assigned_reassigned_resolved == 3 ? 'selected' : '';
                    $selected4 = $row->assigned_reassigned_resolved == 4 ? 'selected' : '';
            
                    $select .= '<select class="form-control" onchange="complaintProcessModel(\'' . $row->complain_no . ',' . $row->ho_code . ',' . $row->co_code . ',' . $row->do_code . ',' . $row->sdo_code . '\', \'' . $row->id . '\', this.value)">
                                    <option value="">Select Action</option>';
            
                    if ($checkAssigned == 0) {
                        $select .= '<option value="assign" ' . $selected1 . ' style="color:#F08080;">Assign</option>';
                    }
            
                    $select .= '<option value="reassign" ' . $selected2 . ' style="color:#563d7c;">Reassign</option>
                                <option value="resolved" ' . $selected3 . ' style="color:#90EE90;">Resolved</option>
                                <option value="cancel" ' . $selected4 . ' style="color:#d01469;">Cancel</option>
                            </select>';
                }
            
                return $select;
            })
        
            ->rawColumns(['action', 'complain_no', 'priority', 'status']) 
            ->make(true);
        
        }
        return view('allcomplaintlist.allcomplaint-list');
    }

}
