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
use App\Mail\ComplaintResolvedMail;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log;
use App\Services\Dgvclapi;
use App\Services\SmsService;
use App\Models\Faq;
use Illuminate\Support\Str;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\ComplaintsReportExport;
use App\Exports\ComplaintsExport;
use App\Exports\FrtComplaintsReportExport;
use Rap2hpoutre\FastExcel\FastExcel;
use App\Services\ComplaintFilterService;
use Carbon\Carbon;
use DB;
use Auth;
use DateTime;

class ReportController extends Controller
{
    public function userwisereport(Request $request)
    {
        // Fetch agents for the filter dropdown
        $agents = User::where('role_id', 4)->get();  
        $category = DB::table('categories')->whereNull('parent_id')->get();  
    
        // Pass the filters and agents to the view
        return view('complaint.userwisereport', compact('agents','category'));
    }

    public function exportreportOld(Request $request)
    {
        
        // Apply filters just like in the index method
        $query = ComplaintMaster::query();

        if ($request->has('from_date') && $request->from_date) {
            $from = \Carbon\Carbon::createFromFormat('d/m/Y', $request->from_date)->format('Y-m-d');
            $query->whereDate('complain_date', '>=', $from);
        }

        if ($request->has('to_date') && $request->to_date) {
            $to = \Carbon\Carbon::createFromFormat('d/m/Y', $request->to_date)->format('Y-m-d');
            $query->whereDate('complain_date', '<=', $to);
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
        $this->complaints = $query->get(); 
        $this->locations = DB::table('location_master')->get();

        $locationsByCo = $this->locations->keyBy('co_code');
        $locationsByDo = $this->locations->groupBy('co_code')->map(function ($group) {
                return $group->keyBy('do_code');
            });
        $locationsBySdo = $this->locations->groupBy('co_code')->map(function ($group) {
                return $group->groupBy('do_code')->map(function ($subGroup) {
                    return $subGroup->keyBy('sdo_code');
                });
            });
        $data = $this->complaints->map(function ($complaint) use ($locationsByCo, $locationsByDo, $locationsBySdo) {
            $status = match ($complaint->complain_status) {
                '1' => 'Open',
                '2'=> 'Pending',
                '3' => 'Resolved',
                '4' => 'Closed',
                '5' => 'Cancel',
                default => 'Unknown',
            };

            return [
                'Complain Date' => \Carbon\Carbon::parse($complaint->complain_date)->format('d/m/Y H:i:s'),
                'Complaint No' => $complaint->complain_no,
                'Circle Name' => $locationsByCo[$complaint->co_code]->co_name ?? 'N/A',
                'Division Name' => $locationsByDo[$complaint->co_code][$complaint->do_code]->do_name ?? 'N/A',
                'Sub Division Name' => $locationsBySdo[$complaint->co_code][$complaint->do_code][$complaint->sdo_code]->sdo_name ?? 'N/A',
                'Consumer No' => $complaint->consumer_no,
                'Mobile No' => $complaint->mobile_no,
                'Description' => $complaint->description,
                'Complainant Name' => $complaint->complainant_name,
                'Location' => $complaint->exact_location,
                'Category' => $complaint->category,
                'SubCategory' => $complaint->subcategory,
                'District' => $complaint->district,
                'Taluka' => $complaint->taluka,
                'Area' => $complaint->area,
                'Status' => $status,
                'Agent Name' => optional($complaint->user)->name ?? 'N/A',
            ];
        });
        // dd($complaints);    
        // Export to Excel
        return (new \Rap2hpoutre\FastExcel\FastExcel($data))->download('complaints.xlsx');
        //return Excel::download(new ComplaintsReportExport($this->complaints), 'complaints_report.xlsx');
    }

    public function exportreport(Request $request)
    {
        
        // Apply filters just like in the index method
        $query = ComplaintMaster::query()
            ->select('complaint_master.*','u.name','cf.created_at','ue.co_code as assigned_user_co_code', 'ue.do_code as assigned_user_do_code', 'ue.sdo_code as assigned_user_sdo_code')
            ->leftJoin('complaint_assigned as ca', 'ca.complaint_id', '=', 'complaint_master.id')
            ->leftJoin('users as u', 'u.id', '=', 'ca.assigned_user_id')
            ->leftJoin('complaint_followup as cf','complaint_master.id','=','cf.complaint_master_pid')
            ->leftJoin('user_extended as ue', 'ue.user_id', '=', 'ca.assigned_user_id');

        if ($request->has('from_date') && $request->from_date) {
            $from = \Carbon\Carbon::createFromFormat('d/m/Y', $request->from_date)->format('Y-m-d');
            $query->whereDate('complaint_master.complain_date', '>=', $from);
        }

        if ($request->has('to_date') && $request->to_date) {
            $to = \Carbon\Carbon::createFromFormat('d/m/Y', $request->to_date)->format('Y-m-d');
            $query->whereDate('complaint_master.complain_date', '<=', $to);
        }

        if ($request->has('status') && $request->status) {
            $query->where('complaint_master.complain_status', $request->status);
        }

        if ($request->has('agent_id') && $request->agent_id) {
            $query->where('complaint_master.user_master_id', $request->agent_id);
        }

        if ($request->has('category_id') && $request->category_id) {
            $query->where('complaint_master.category', $request->category_id);
        }

        if($request->has('role_id') && $request->role_id)
        {
            $query->where('u.role_id', $request->role_id);
        }

        // dd($query->toSql(), $query->getBindings());
        // Get the filtered data
        $this->complaints = $query->get(); 
        // dd($this->complaints->toArray());
        // $this->locations = DB::table('location_master')->get();

        $this->locations = DB::table('location_master')->get();
        $locationsByCo = $this->locations->keyBy('co_code');
        $locationsByDo = $this->locations->groupBy('co_code')->map(function ($group) {
                return $group->keyBy('do_code');
            });
        $locationsBySdo = $this->locations->groupBy('co_code')->map(function ($group) {
                return $group->groupBy('do_code')->map(function ($subGroup) {
                    return $subGroup->keyBy('sdo_code');
                });
            });

        $historyStatusCount = DB::table('complaint_history_detail as chd')
        ->select(
            'chd.complain_no',
            DB::raw('SUM(CASE WHEN chd.complain_sts = 1 THEN 1 ELSE 0 END) as assign_count'),
            DB::raw('SUM(CASE WHEN chd.complain_sts = 2 THEN 1 ELSE 0 END) as reassign_count'),
            DB::raw('SUM(CASE WHEN chd.complain_sts = 3 THEN 1 ELSE 0 END) as resolved_count')
        )
        ->groupBy('chd.complain_no')
        ->get();
        // ->get();

        $followUpSDOCount = DB::table('follow_up_SDO as f')
            ->select('f.complain_no', DB::raw('COUNT(*) as count'))
            ->groupBy('f.complain_no')
            ->get();

        $complaintFollowUpCount = DB::table('complaint_followup as cf')
            ->select('cf.complaint_master_pid', DB::raw('COUNT(*) as count'))
            ->groupBy('cf.complaint_master_pid')
            ->get();
        
        $data = $this->complaints->map(function ($complaint) use ($locationsByCo, $locationsByDo, $locationsBySdo, $historyStatusCount, $followUpSDOCount, $complaintFollowUpCount) {
            $status = match ($complaint->complain_status) {
                '1' => 'Open',
                '2'=> 'Pending',
                '3' => 'Resolved',
                '4' => 'Closed',
                '5' => 'Cancel',
                default => 'Unknown',
            };

            $historyCt = $historyStatusCount->where('complain_no', $complaint->complain_no)->first();
            $followUpSDOCt = $followUpSDOCount->where('complain_no', $complaint->complain_no)->first();
            $complaintFollowUpCt = $complaintFollowUpCount->where('complaint_master_pid', $complaint->id)->first();
            return [
                'Complain Date' => \Carbon\Carbon::parse($complaint->complain_date)->format('d/m/Y'),
                'Complain Time' => \Carbon\Carbon::parse($complaint->complain_date)->format('H:i:s'),
                'Complaint No' => $complaint->complain_no,

                'Current Circle Name' =>$locationsByCo[$complaint->assigned_user_co_code]->co_name 
                    ?? ($locationsByCo[$complaint->co_code]->co_name ?? 'N/A'),

                'Current Division Name' => $locationsByDo[$complaint->assigned_user_co_code][$complaint->assigned_user_do_code]->do_name ?? ($locationsByDo[$complaint->co_code][$complaint->do_code]->do_name ?? 'N/A'),

                'Current Sub Division Name' => $locationsBySdo[$complaint->assigned_user_co_code][$complaint->assigned_user_do_code][$complaint->assigned_user_sdo_code]->sdo_name ?? ($locationsBySdo[$complaint->co_code][$complaint->do_code][$complaint->sdo_code]->sdo_name ?? 'N/A'),

                'Consumer No' => $complaint->consumer_no,
                'Mobile No' => $complaint->mobile_no,
                'Description' => $complaint->description,
                'Complainant Name' => $complaint->complainant_name,
                'Location' => $complaint->exact_location,
                'Category' => $complaint->category,
                'SubCategory' => $complaint->subcategory,
                'District' => $complaint->district,
                'Taluka' => $complaint->taluka,
                'Area' => $complaint->area,
                'Status' => $status,
                'Agent Name' => optional($complaint->user)->name ?? 'N/A',
                'Assigned To' =>$complaint->name?? 'N/A',
                'Closing Date' => $complaint->created_at ? Carbon::parse($complaint->created_at)->format('d/m/Y H:i:s') : 'N/A',
                'Reassign Count' => $historyCt->reassign_count ?? 0,
                'Follow Up SDO Count' => $followUpSDOCt->count ?? 0,
                'Complaint Closed Count' => $complaintFollowUpCt->count ?? 0,
                'Complaint Reopened Count' => ($complaintFollowUpCt && $complaintFollowUpCt->count > 0) ? $complaintFollowUpCt->count - 1 : 0,
            ];
        });
        // dd($data->toArray());  
        // Export to Excel
        return (new \Rap2hpoutre\FastExcel\FastExcel($data))->download('complaints.xlsx');
        //return Excel::download(new ComplaintsReportExport($this->complaints), 'complaints_report.xlsx');
    }

    //Brijesh (Filter Report in Excel)
    public function exportComplainOld(Request $request, ComplaintFilterService $filterService)
    {
        $userId = Auth::user()->id;
        $userRoleId = Auth::user()->role_id;
        $query = DB::table('complaint_master as cm')
                        ->leftJoin('users', 'cm.user_master_id', '=', 'users.id')
                        ->leftJoin('type_of_complaint as toc', 'cm.complain_type_id', '=', 'toc.id')
                        ->select([
                            'cm.*',
                            'toc.name_en',
                            'users.name as user_name',
                            DB::raw("DATE_FORMAT(cm.complain_date, '%d/%m/%Y') as complain_date"),
                            DB::raw("DATE_FORMAT(cm.complain_date, '%h:%i %p') as complain_time")
                        ]);
        $mobile = trim($request->commobile);
        $length = Str::length($mobile);
        if ($request->from_date && $request->to_date) {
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
        if ($request->type_of_complaint) {
            $query->where('cm.complain_type_id', $request->type_of_complaint);
        }
        if ($request->complaint_category) {
            $query->where('cm.category', $request->complaint_category);
        }
        if ($request->complaint_subcategory) {
            $query->where('cm.subcategory', $request->complaint_subcategory);
        }
        if ($request->rating) {
            $query->join('complaint_followup as cf', 'cf.complaint_master_pid', '=', 'cm.id')
                    ->where('cf.rating', $request->rating);
        }
        if ($request->cStatus) {
            $query->where('cm.complain_status', $request->cStatus);
        }
        if ($mobile && $length == 10) {
            $query->where('cm.mobile_no', $mobile);
        } elseif ($mobile) {
            $query->where('cm.complain_no', $mobile);
        }
        $query = $filterService->applyRoleFilters($query, $userRoleId, $userId);
        //$query = $query->leftJoin('complaint_history_detail as ch', 'cm.complain_no','=','ch.complain_no')->groupBy('ch.complain_no');
        $this->complaints = $query->get(); 
        //dd($this->complaints);
        $this->locations = DB::table('location_master')->get();

        $locationsByCo = $this->locations->keyBy('co_code');
        $locationsByDo = $this->locations->groupBy('co_code')->map(function ($group) {
                return $group->keyBy('do_code');
            });
        $locationsBySdo = $this->locations->groupBy('co_code')->map(function ($group) {
                return $group->groupBy('do_code')->map(function ($subGroup) {
                    return $subGroup->keyBy('sdo_code');
                });
            });

        $data = $this->complaints->map(function ($complaint) use ($locationsByCo, $locationsByDo, $locationsBySdo) {
            $status = match ($complaint->complain_status) {
                '1' => 'Open',
                '2'=> 'Pending',
                '3' => 'Resolved',
                '4' => 'Closed',
                '5' => 'Cancel',
                default => 'Unknown',
            };

            return [
                'Complain Date' =>$complaint->complain_date,
                'Complain Time' =>$complaint->complain_time,
                'Complaint No' => $complaint->complain_no,
                'Circle Name' => $locationsByCo[$complaint->co_code]->co_name ?? 'N/A',
                'Division Name' => $locationsByDo[$complaint->co_code][$complaint->do_code]->do_name ?? 'N/A',
                'Sub Division Name' => $locationsBySdo[$complaint->co_code][$complaint->do_code][$complaint->sdo_code]->sdo_name ?? 'N/A',
                'Consumer No' => $complaint->consumer_no,
                'Mobile No' => $complaint->mobile_no,
                'Description' => $complaint->description,
                'Complainant Name' => $complaint->complainant_name,
                'Location' => $complaint->exact_location,
                'Type Of Complaint' => $complaint->name_en,
                'Category' => $complaint->category,
                'SubCategory' => $complaint->subcategory,
                'District' => $complaint->district,
                'Taluka' => $complaint->taluka,
                'Area' => $complaint->area,
                'Status' => $status,
                'Agent Name' => $complaint->user_name ?? 'N/A',
            ];
        });
        $date = date('dmY');
        // dd($complaints);    
        // Export to Excel
        return (new \Rap2hpoutre\FastExcel\FastExcel($data))->download('complaints_'.$date.'.xlsx');
        //return Excel::download(new ComplaintsExport($complaints), 'complaints_list.xlsx');
    }
    public function exportComplain(Request $request, ComplaintFilterService $filterService)
    {
        // dd($request->all());    
        $userId = Auth::user()->id;
        $userRoleId = Auth::user()->role_id;
        // Apply filters just like in the index method
        //$query = ComplaintMaster::query();
        $query = DB::table('complaint_master as cm')
        ->leftJoin('users', 'cm.user_master_id', '=', 'users.id')
        ->leftJoin('type_of_complaint as toc','cm.complain_type_id','=','toc.id')
        ->leftJoin('complaint_followup as cf','cm.id','=','cf.complaint_master_pid')
        ->leftJoin('complaint_assigned as ca_export','cm.id','=','ca_export.complaint_id')
        ->leftJoin('users as assigned_user', 'ca_export.assigned_user_id', '=', 'assigned_user.id')
        ->leftJoin('user_extended as uex', 'uex.user_id', '=', 'ca_export.assigned_user_id')
        ->select([
            'cm.*',
            'toc.name_en',
            'users.name as user_name',
            'assigned_user.name as assigned_to',
            'uex.co_code as assigned_user_co_code',
            'uex.do_code as assigned_user_do_code',
            'uex.sdo_code as assigned_user_sdo_code',
            DB::raw("DATE_FORMAT(cm.complain_date, '%d/%m/%Y') as complain_date"),
            DB::raw("DATE_FORMAT(cm.complain_date, '%h:%i %p') as complain_time"),
        ]);
        $mobile = trim($request->commobile);
        $length = Str::length($mobile);
        if ($request->from_date && $request->to_date) {
            $from = DateTime::createFromFormat('d/m/Y', $request->from_date)->format('Y-m-d').' 00:00:00';
            $to   = DateTime::createFromFormat('d/m/Y', $request->to_date)->format('Y-m-d') . ' 23:59:59';
            $query->whereBetween('cm.complain_date', [$from, $to]);
        }
        if ($request->has('honame') && $request->honame) {
            $query->where('cm.ho_code', $request->honame);
        }

        if ($request->has('coname') && $request->coname) {
            $query->where('cm.co_code', $request->coname);
        }

        if ($request->has('doname') && $request->doname) {
            $query->where('cm.do_code', $request->doname);
        }
        if ($request->has('sdoname') && $request->sdoname) {
            $query->where('cm.sdo_code', $request->sdoname);
        }
        if ($request->has('type_of_complaint')) {
            $query->where('cm.complain_type_id', $request->type_of_complaint);
        }
        if ($request->complaint_category) {
            $query->where('cm.category', $request->complaint_category);
        }

        if ($request->complaint_subcategory) {
            $query->where('cm.subcategory', $request->complaint_subcategory);
        }
        if ($request->has('cStatus') && $request->cStatus) {
            $query->where('cm.complain_status', $request->cStatus);
        }
        if($request->has('rating') && $request->rating)
        {
            $query->where('cf.rating',$request->rating);
        }
        if ($mobile && $length == 10) {
            $query->where('cm.mobile_no', $mobile);
        } elseif ($mobile) {
            $query->where('cm.complain_no', $mobile);
        }

        if($request->has('callback'))
        {
            $query->where('cm.callback_required', $request->callback);
        }
        $query = $filterService->applyRoleFilters($query, $userRoleId, $userId);
        $this->complaints = $query->get(); 
        $this->locations = DB::table('location_master')->get();

        $locationsByCo = $this->locations->keyBy('co_code');
        $locationsByDo = $this->locations->groupBy('co_code')->map(function ($group) {
                return $group->keyBy('do_code');
            });
        $locationsBySdo = $this->locations->groupBy('co_code')->map(function ($group) {
                return $group->groupBy('do_code')->map(function ($subGroup) {
                    return $subGroup->keyBy('sdo_code');
                });
            });

        $data = $this->complaints->map(function ($complaint) use ($locationsByCo, $locationsByDo, $locationsBySdo) {
            $status = match ($complaint->complain_status) {
                '1' => 'Open',
                '2'=> 'Pending',
                '3' => 'Resolved',
                '4' => 'Closed',
                '5' => 'Cancel',
                default => 'Unknown',
            };

            return [
                'Complain Date' =>$complaint->complain_date,
                'Complain Time' =>$complaint->complain_time,
                'Complaint No' => $complaint->complain_no,
                // 'Circle Name' => $locationsByCo[$complaint->co_code]->co_name ?? 'N/A',
                // 'Division Name' => $locationsByDo[$complaint->co_code][$complaint->do_code]->do_name ?? 'N/A',
                // 'Sub Division Name' => $locationsBySdo[$complaint->co_code][$complaint->do_code][$complaint->sdo_code]->sdo_name ?? 'N/A',
                'Current Circle Name' =>$locationsByCo[$complaint->assigned_user_co_code]->co_name 
                    ?? ($locationsByCo[$complaint->co_code]->co_name ?? 'N/A'),

                'Current Division Name' => $locationsByDo[$complaint->assigned_user_co_code][$complaint->assigned_user_do_code]->do_name ?? ($locationsByDo[$complaint->co_code][$complaint->do_code]->do_name ?? 'N/A'),

                'Current Sub Division Name' => $locationsBySdo[$complaint->assigned_user_co_code][$complaint->assigned_user_do_code][$complaint->assigned_user_sdo_code]->sdo_name ?? ($locationsBySdo[$complaint->co_code][$complaint->do_code][$complaint->sdo_code]->sdo_name ?? 'N/A'),
                'Consumer No' => $complaint->consumer_no,
                'Mobile No' => $complaint->mobile_no,
                'Description' => $complaint->description,
                'Complainant Name' => $complaint->complainant_name,
                'Location' => $complaint->exact_location,
                'Type of Complaint' => $complaint->name_en,
                'Category' => $complaint->category,
                'SubCategory' => $complaint->subcategory,
                'District' => $complaint->district,
                'Taluka' => $complaint->taluka,
                'Area' => $complaint->area,
                'Status' => $status,
                'Agent Name' => $complaint->user_name ?? 'N/A',
                'Assigned To' =>$complaint->assigned_to ?? 'N/A',
            ];
        });
        
        //dd($query);    
        // Export to Excel
        return (new \Rap2hpoutre\FastExcel\FastExcel($data))->download('complaints.xlsx');
        //return Excel::download(new ComplaintsExport($complaints), 'complaints_list.xlsx');
    }
    public function frtReportBlade()
    {    
        return view('frtreport.frtreport');
    }

    public function exportFrtReportOld(Request $request)
    {

        $query = DB::table('complaint_master')
                    ->join('complaint_assigned', 'complaint_master.id', '=', 'complaint_assigned.complaint_id')
                    ->join('users', 'complaint_assigned.assigned_user_id', '=', 'users.id')
                    ->leftJoin('type_of_complaint', 'complaint_master.complain_type_id', '=', 'type_of_complaint.id')
                    ->where('users.role_id', 11)
                    ->select(
                        'complaint_master.*',
                        'complaint_assigned.assigned_user_id',
                        'users.name as frt_name',
                        'complaint_master.mobile_no',
                        'users.mobile_no as frt_mobile_no',
                        'type_of_complaint.name_en',
                    );


        if ($request->has('from_date') && $request->from_date) {
            $from = \Carbon\Carbon::createFromFormat('d/m/Y', $request->from_date)->format('Y-m-d');
            $query->whereDate('complaint_master.complain_date', '>=', $from);
        }

        if ($request->has('to_date') && $request->to_date) {
            $to = \Carbon\Carbon::createFromFormat('d/m/Y', $request->to_date)->format('Y-m-d');
            $query->whereDate('complaint_master.complain_date', '<=', $to);
        }
        if ($request->has('status') && $request->status) {
            $query->where('complaint_master.complain_status', $request->status);
        }

        $this->complaintsAssignedToFrt = $query->get();
        $this->locations = DB::table('location_master')->get();
        // $sql = $query->toSql();
        // $bindings = $query->getBindings();

        // // Replace placeholders with bindings
        // $fullSql = vsprintf(str_replace('?', "'%s'", $sql), $bindings);

        // dd($fullSql);

        // Export to Excel
        $locationsByCo = $this->locations->keyBy('co_code');
        $locationsByDo = $this->locations->groupBy('co_code')->map(function ($group) {
                return $group->keyBy('do_code');
            });
        $locationsBySdo = $this->locations->groupBy('co_code')->map(function ($group) {
                return $group->groupBy('do_code')->map(function ($subGroup) {
                    return $subGroup->keyBy('sdo_code');
                });
            });

        $data = $this->complaintsAssignedToFrt->map(function ($complaint) use ($locationsByCo, $locationsByDo, $locationsBySdo) {
            $status = match ($complaint->complain_status) {
                '1' => 'Open',
                '2'=> 'Pending',
                '3' => 'Resolved',
                '4' => 'Closed',
                '5' => 'Cancel',
                default => 'Unknown',
            };

            $resolved_date = DB::table('complaint_history_detail')
                        ->select([
                            DB::raw("DATE_FORMAT(original_create_date, '%d/%m/%Y %H:%i:%s') as original_create_date")
                        ])
                        ->where('complain_no', $complaint->complain_no)
                        ->orderBy('id', 'desc')
                        ->first() ?? '';

            $closed_date = DB::table('complaint_followup')
                            ->select([
                                DB::raw("DATE_FORMAT(closed_date, '%d/%m/%Y %H:%i:%s') as closed_date")
                            ])
                            ->where('complaint_master_pid', $complaint->id)
                            ->where('complaint_status', 4)
                            //->orderBy('id', 'desc')
                            ->first() ?? '';

            $resolvedDateTime = $resolved_date->original_create_date ?? null;
            $closedDateTime = $closed_date->closed_date ?? null;

            $resolvedDate = $resolvedTime = $closedDate = $closedTime = 'N/A';

            if ($resolvedDateTime) {
                [$resolvedDate, $resolvedTime] = explode(' ', $resolvedDateTime);
            }

            if ($closedDateTime) {
                [$closedDate, $closedTime] = explode(' ', $closedDateTime);
            }


            return [
                'Complain Date' => \Carbon\Carbon::parse($complaint->complain_date)->format('d/m/Y H:i:s'),
                'Complaint No' => $complaint->complain_no,
                'Circle Name' => $locationsByCo[$complaint->co_code]->co_name ?? 'N/A',
                'Division Name' => $locationsByDo[$complaint->co_code][$complaint->do_code]->do_name ?? 'N/A',
                'Sub Division Name' => $locationsBySdo[$complaint->co_code][$complaint->do_code][$complaint->sdo_code]->sdo_name ?? 'N/A',
                'Consumer No' => $complaint->consumer_no ? $complaint->consumer_no : 'N/A',
                'Mobile No' => $complaint->mobile_no ? $complaint->mobile_no : 'N/A',
                'Description' => $complaint->description,
                'Complainant Name' => $complaint->complainant_name,
                'Location'=>$complaint->exact_location, 
                'Type of Complaint' => $complaint->name_en,
                'Category' =>$complaint->category,
                'SubCategory' =>$complaint->subcategory,
                'Status' =>$status,
                'District' =>$complaint->district,
                'Taluka' =>$complaint->taluka,
                'Area' =>$complaint->area,
                'FRT Name' =>$complaint->frt_name,
                'FRT Mobile No' =>$complaint->frt_mobile_no,
                'Resolved Date' => $resolvedDate,
                'Resolved Time' => $resolvedTime,
                'Closed Date' => $closedDate,
                'Closed Time' => $closedTime,

            ];
        });
        // dd($complaints);    
        // Export to Excel
        return (new \Rap2hpoutre\FastExcel\FastExcel($data))->download('complaints.xlsx');
        //return Excel::download(new FrtComplaintsReportExport($complaintsAssignedToFrt), 'frt_report.xlsx');
    }

    public function exportFrtReport(Request $request)
    {

        $query = DB::table('complaint_master')
                    ->leftJoin('complaint_assigned', 'complaint_master.id', '=', 'complaint_assigned.complaint_id')
                    ->leftJoin('users', 'complaint_assigned.assigned_user_id', '=', 'users.id')
                    ->leftJoin('type_of_complaint', 'complaint_master.complain_type_id', '=', 'type_of_complaint.id')
                    ->leftJoin('user_extended as ue', 'ue.user_id', '=', 'complaint_assigned.assigned_user_id')
                    ->where('users.role_id', 11)
                    ->select(
                        'complaint_master.*',
                        'complaint_assigned.assigned_user_id',
                        'users.name as frt_name',
                        'complaint_master.mobile_no',
                        'users.mobile_no as frt_mobile_no',
                        'type_of_complaint.name_en',
                        'ue.co_code as assigned_user_co_code',
                        'ue.do_code as assigned_user_do_code',
                        'ue.sdo_code as assigned_user_sdo_code',
                    );


        if ($request->has('from_date') && $request->from_date) {
            $from = \Carbon\Carbon::createFromFormat('d/m/Y', $request->from_date)->format('Y-m-d');
            $query->whereDate('complaint_master.complain_date', '>=', $from);
        }

        if ($request->has('to_date') && $request->to_date) {
            $to = \Carbon\Carbon::createFromFormat('d/m/Y', $request->to_date)->format('Y-m-d');
            $query->whereDate('complaint_master.complain_date', '<=', $to);
        }
        if ($request->has('status') && $request->status) {
            $query->where('complaint_master.complain_status', $request->status);
        }

        $this->complaintsAssignedToFrt = $query->get();
        $this->locations = DB::table('location_master')->get();
        // $sql = $query->toSql();
        // $bindings = $query->getBindings();

        // // Replace placeholders with bindings
        // $fullSql = vsprintf(str_replace('?', "'%s'", $sql), $bindings);

        // dd($fullSql);

        // Export to Excel
        $locationsByCo = $this->locations->keyBy('co_code');
        $locationsByDo = $this->locations->groupBy('co_code')->map(function ($group) {
                return $group->keyBy('do_code');
            });
        $locationsBySdo = $this->locations->groupBy('co_code')->map(function ($group) {
                return $group->groupBy('do_code')->map(function ($subGroup) {
                    return $subGroup->keyBy('sdo_code');
                });
            });

        $data = $this->complaintsAssignedToFrt->map(function ($complaint) use ($locationsByCo, $locationsByDo, $locationsBySdo) {
            $status = match ($complaint->complain_status) {
                '1' => 'Open',
                '2'=> 'Pending',
                '3' => 'Resolved',
                '4' => 'Closed',
                '5' => 'Cancel',
                default => 'Unknown',
            };

            $resolved_date = DB::table('complaint_history_detail')
                        ->select([
                            DB::raw("DATE_FORMAT(original_create_date, '%d/%m/%Y %H:%i:%s') as original_create_date")
                        ])
                        ->where('complain_no', $complaint->complain_no)
                        ->orderBy('id', 'desc')
                        ->first() ?? '';

            $closed_date = DB::table('complaint_followup')
                            ->select([
                                DB::raw("DATE_FORMAT(closed_date, '%d/%m/%Y %H:%i:%s') as closed_date")
                            ])
                            ->where('complaint_master_pid', $complaint->id)
                            ->where('complaint_status', 4)
                            //->orderBy('id', 'desc')
                            ->first() ?? '';

            $resolvedDateTime = $resolved_date->original_create_date ?? null;
            $closedDateTime = $closed_date->closed_date ?? null;

            $resolvedDate = $resolvedTime = $closedDate = $closedTime = 'N/A';

            if ($resolvedDateTime) {
                [$resolvedDate, $resolvedTime] = explode(' ', $resolvedDateTime);
            }

            if ($closedDateTime) {
                [$closedDate, $closedTime] = explode(' ', $closedDateTime);
            }


            return [
                'Complain Date' => \Carbon\Carbon::parse($complaint->complain_date)->format('d/m/Y H:i:s'),
                'Complaint No' => $complaint->complain_no,
                // 'Circle Name' => $locationsByCo[$complaint->co_code]->co_name ?? 'N/A',
                // 'Division Name' => $locationsByDo[$complaint->co_code][$complaint->do_code]->do_name ?? 'N/A',
                // 'Sub Division Name' => $locationsBySdo[$complaint->co_code][$complaint->do_code][$complaint->sdo_code]->sdo_name ?? 'N/A',
                'Current Circle Name' =>$locationsByCo[$complaint->assigned_user_co_code]->co_name 
                    ?? ($locationsByCo[$complaint->co_code]->co_name ?? 'N/A'),

                'Current Division Name' => $locationsByDo[$complaint->assigned_user_co_code][$complaint->assigned_user_do_code]->do_name ?? ($locationsByDo[$complaint->co_code][$complaint->do_code]->do_name ?? 'N/A'),

                'Current Sub Division Name' => $locationsBySdo[$complaint->assigned_user_co_code][$complaint->assigned_user_do_code][$complaint->assigned_user_sdo_code]->sdo_name ?? ($locationsBySdo[$complaint->co_code][$complaint->do_code][$complaint->sdo_code]->sdo_name ?? 'N/A'),
                'Consumer No' => $complaint->consumer_no ? $complaint->consumer_no : 'N/A',
                'Mobile No' => $complaint->mobile_no ? $complaint->mobile_no : 'N/A',
                'Description' => $complaint->description,
                'Complainant Name' => $complaint->complainant_name,
                'Location'=>$complaint->exact_location, 
                'Type of Complaint' => $complaint->name_en,
                'Category' =>$complaint->category,
                'SubCategory' =>$complaint->subcategory,
                'Status' =>$status,
                'District' =>$complaint->district,
                'Taluka' =>$complaint->taluka,
                'Area' =>$complaint->area,
                'FRT Name' =>$complaint->frt_name,
                'FRT Mobile No' =>$complaint->frt_mobile_no,
                'Resolved Date' => $resolvedDate,
                'Resolved Time' => $resolvedTime,
                'Closed Date' => $closedDate,
                'Closed Time' => $closedTime,

            ];
        });
        // dd($data);    
        // Export to Excel
        return (new \Rap2hpoutre\FastExcel\FastExcel($data))->download('complaints.xlsx');
        //return Excel::download(new FrtComplaintsReportExport($complaintsAssignedToFrt), 'frt_report.xlsx');
    }
//by Adarsh 
    public function exportTatReportOld(Request $request, ComplaintFilterService $filterService){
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
            $complaintList = $query->orderByDesc('cm.id')->whereIn('cm.complain_status', [4])->get();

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
            //  Prepare plain array for Excel export
            $excelData = [];

            foreach ($datas as $item) 
            {
            $complainDateStr = $item->complaintDetail->complain_date ?? '';
            $historyDateStr  = $item->complaintHistoryList->original_create_date ?? '';

            $complainDate = DateTime::createFromFormat('d/m/Y H:i:s', $complainDateStr);
            $originalDate = DateTime::createFromFormat('d/m/Y H:i:s', $historyDateStr);

            $totalTime = '';

            if ($complainDate && $originalDate) {
                $diff = $complainDate->diff($originalDate);

                // Convert total time to H:M:S → days converted into hours
                $totalHours = ($diff->days * 24) + $diff->h;
                $totalTime = sprintf('%02d:%02d:%02d', $totalHours, $diff->i, $diff->s);
            }

            $excelData[] = [
                'Complaint No'         => $item->complaintDetail->complain_no ?? '',
                'Mobile No'            => $item->complaintDetail->mobile_no ?? '',
                'Complain Date/Time'        => $complainDateStr,
                'Complaint Resolved Time' => $historyDateStr,
                'Complaint Closed Time'          => $item->complaintFollowupList->closed_date ?? '',
                'Total Time'           => $totalTime, // <-- Only H:M:S
            ];
        }


            //  Export using FastExcel
            return (new FastExcel($excelData))->download('TAT-Report.xlsx');
        
    }

    public function exportTatReport(Request $request, ComplaintFilterService $filterService)
    {

        $userId = Auth::user()->id;
        $userRoleId = Auth::user()->role_id;
        $query = DB::table('complaint_master as cm')
                  ->leftJoin('type_of_complaint as toc','cm.complain_type_id','toc.id')
                  ->leftJoin('complaint_assigned as ca','cm.id','=','ca.complaint_id')
                  ->leftJoin('user_extended as uea', 'uea.user_id', '=', 'ca.assigned_user_id')
            ->select([
                'cm.*','toc.name_en','ca.assigned_user_id','uea.co_code as assigned_user_co_code','uea.do_code as assigned_user_do_code','uea.sdo_code as assigned_user_sdo_code',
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
            $complaintList = $query->orderByDesc('cm.id')->whereIn('cm.complain_status', [4])->get();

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
                    ->first() ?: null;

                $newData->complaintFollowupList = DB::table('complaint_followup')
                        ->select([
                            DB::raw("DATE_FORMAT(closed_date, '%d/%m/%Y %H:%i:%s') as closed_date")
                        ])
                        ->where('complaint_master_pid', $complaint->id)
                        ->where('complaint_status', 4)
                        //->orderBy('id', 'desc')
                        ->first() ?: null;

                if($complaint->assigned_user_co_code && $complaint->assigned_user_do_code && $complaint->assigned_user_sdo_code) 
                {
                $newData->getCoDoSdoName = DB::table('location_master')
                                           ->select('location_master.*')
                                           ->where('co_code',$complaint->assigned_user_co_code)
                                           ->where('do_code',$complaint->assigned_user_do_code)
                                           ->where('sdo_code',$complaint->assigned_user_sdo_code)
                                           ->first() ?: null;
                } 
                else 
                {
                $newData->getCoDoSdoName = DB::table('location_master')
                                           ->select('location_master.*')
                                           ->where('co_code',$complaint->co_code)
                                           ->where('do_code',$complaint->do_code)
                                           ->where('sdo_code',$complaint->sdo_code)
                                           ->first() ?: null;

                }

                $datas[] = $newData;
            }

            // dd($datas);
             //  Prepare plain array for Excel export
            $excelData = [];

            foreach ($datas as $item) 
            {
                
            $complainDateStr = $item->complaintDetail->complain_date ?? '';
            $historyDateStr  = $item->complaintHistoryList->original_create_date ?? '';

            $complainDate = DateTime::createFromFormat('d/m/Y H:i:s', $complainDateStr);
            $originalDate = DateTime::createFromFormat('d/m/Y H:i:s', $historyDateStr);

            if (!is_object($item->getCoDoSdoName)) {
                    $item->getCoDoSdoName = (object)[
                        'co_name' => '',
                        'do_name' => '',
                        'sdo_name' => ''
                    ];
                }

            $coName = $item->getCoDoSdoName->co_name;
            $doName = $item->getCoDoSdoName->do_name;
            $sdoName = $item->getCoDoSdoName->sdo_name;

            $totalTime = '';

            if ($complainDate && $originalDate) {
                $diff = $complainDate->diff($originalDate);

                // Convert total time to H:M:S → days converted into hours
                $totalHours = ($diff->days * 24) + $diff->h;
                $totalTime = sprintf('%02d:%02d:%02d', $totalHours, $diff->i, $diff->s);
            }

            $excelData[] = [
                'Complaint No'         => $item->complaintDetail->complain_no ?? '',
                'Description'          => $item->complaintDetail->description ?? '',
                'Type of Complaint'    => $item->complaintDetail->name_en ?? '',
                'Category'             => $item->complaintDetail->category ?? '',
                'Current Circle Name'    => $coName ?? '',
                'Current Division Name'  => $doName ?? '',
                'Current SubDivision Name' => $sdoName ?? '',
                'Mobile No'            => $item->complaintDetail->mobile_no ?? '',
                'Complain Date/Time'        => $complainDateStr,
                'Complaint Resolved Time' => $historyDateStr,
                'Complaint Closed Time'          => $item->complaintFollowupList->closed_date ?? '',
                'Total Time'           => $totalTime, // <-- Only H:M:S
            ];
        }
            //  Export using FastExcel
            return (new FastExcel($excelData))->download('TAT-Report.xlsx');
        
    }
 
    // by Adarsh 30072025
    public function exportFollowUpList(Request $request)
    {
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
        $complaintList = $query->orderByDesc('cm.id')->whereIn('complain_status',[3])->get();

         // Map data for Excel
        $excelData = $complaintList->map(function ($row) {
            $follow_up_attempt = followUpAttempt($row->id);
            return [
                'Complaint No' => $row->complain_no ?? 'N/A',
                'Mobile No' => $row->mobile_no ?? 'N/A',
                'Complaint Date' => $row->complain_date ?? 'N/A',
                'Consumer No' => $row->consumer_no ?? 'N/A',
                'Status' => 'Resolved',
                'Complaint Follow Up Attempt' =>$follow_up_attempt ?? 'N/A',
            ];
        });

        return (new FastExcel($excelData))->download('Follow_Up_List.xlsx');

    }

    public function closedComplaintReport(Request $request, ComplaintFilterService $filterService)
    {
        $userId = Auth::user()->id;
        $userRoleId = Auth::user()->role_id;

        // Base query
        $query = DB::table('complaint_master as cm')
            ->select([
                'cm.mobile_no',
                'cm.complain_no',
                'cm.consumer_no',
            ]);

        $mobile = trim($request->commobile);
        $length = Str::length($mobile);

        // Date filter
        if ($request->from_date && $request->to_date) {
            $from = DateTime::createFromFormat('d/m/Y', $request->from_date)->format('Y-m-d').' 00:00:00';
            $to   = DateTime::createFromFormat('d/m/Y', $request->to_date)->format('Y-m-d').' 23:59:59';
            $query->whereBetween('cm.complain_date', [$from, $to]);
        }

        // HO / CO / DO / SDO filters
        if ($request->honame) $query->where('cm.ho_code', $request->honame);
        if ($request->coname) $query->where('cm.co_code', $request->coname);
        if ($request->doname) $query->where('cm.do_code', $request->doname);
        if ($request->sdoname) $query->where('cm.sdo_code', $request->sdoname);

        // Mobile / Complaint No filter
        if ($mobile && $length == 10) $query->where('cm.mobile_no', $mobile);
        elseif ($mobile) $query->where('cm.complain_no', $mobile);

        // Role-based filters
        $query = $filterService->applyRoleFilters($query, $userRoleId, $userId);

        // Only closed complaints
        $complaints = $query->whereIn('cm.complain_status', [4])->orderByDesc('cm.id')->get();

        // Prepare Excel data
        $excelData = [];
        foreach ($complaints as $c) {
            $excelData[] = [
                'Mobile Number'    => $c->mobile_no,
                'Complaint Number' => $c->complain_no,
                'Consumer Number'  => $c->consumer_no,
                'Resolved By'      => LastResolvedByUser($c->complain_no),
                'Status'           => 'Closed',
            ];
        }

        // Download Excel
        return (new FastExcel($excelData))->download('Closed_Complaints_Report.xlsx');
    }

    public function customerFeedbackReport(Request $request, ComplaintFilterService $filterService)
    {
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
        $complaintList = $query->orderByDesc('cm.id')->whereIn('cm.complain_status',[4])->get();

            // Map data for Excel       
        $excelData = $complaintList->map(function ($row) {
            // print_r($row); 
            // die;
            return [
                'Mobile No' => $row->mobile_no ?? 'N/A', 
                'Complaint No' => $row->complain_no ?? 'N/A',                                                   
                'Consumer No' => $row->consumer_no ?? 'N/A',
                'Resolved By' => LastResolvedByUser($row->complain_no) ?? 'N/A',
                'Follow up Agent' => $row->u_name ?? 'N/A',
                'Remark' => $row->remark ?? 'N/A',
                'Closed Date' => $row->closed_date ?? 'N/A',
                'Rating' => $row->rating ?? 'N/A',
            ];
        });
        return (new FastExcel($excelData))->download('Customer_Feedback_Report.xlsx');
    }

    public function frtDashboardReport(Request $request)
    {
        $from = $request->input('from_date');
        $to = $request->input('to_date');

        // dd($request->all());

    // Convert from dd/mm/yyyy to Y-m-d
    if ($from) {
        $from = Carbon::createFromFormat('d/m/Y', $from)->format('Y-m-d');
    }
    if ($to) {
        $to = Carbon::createFromFormat('d/m/Y', $to)->format('Y-m-d');
    }

    $query = DB::table('complaint_master')
        ->leftJoin('complaint_assigned', 'complaint_master.id', '=', 'complaint_assigned.complaint_id')
        ->leftJoin('users', 'complaint_assigned.assigned_user_id', '=', 'users.id')
        ->leftJoin('location_master', function($join){
            $join->on('complaint_master.co_code', '=', 'location_master.co_code')
                 ->on('complaint_master.do_code', '=', 'location_master.do_code')
                 ->on('complaint_master.sdo_code', '=', 'location_master.sdo_code')
                 ->on('complaint_master.district', '=', 'location_master.district')
                 ->on('complaint_master.taluka', '=', 'location_master.taluka')
                 ->on('complaint_master.area', '=', 'location_master.area');
        })
        ->where('users.role_id', 11)
        ->select(
            'complaint_master.id as complaint_id',
            'complaint_master.complain_no',
            'complaint_master.complain_date',
            'users.name as assigned_to',
            'complaint_master.complain_status',
            'complaint_master.complain_status',
            'location_master.area_type',
            'location_master.sdo_name',
        );

    // Apply date filter
    if (!empty($from) && !empty($to)) {
        $query->whereBetween('complaint_master.complain_date', [$from.' 00:00:00', $to.' 23:59:59']);
    } elseif (!empty($from)) {
        $query->where('complaint_master.complain_date', '>=', $from.' 00:00:00');
    } elseif (!empty($to)) {
        $query->where('complaint_master.complain_date', '<=', $to.' 23:59:59');
    }

    $complaints = $query->get();

    // Prepare data for Excel
    $data = $complaints->map(function($comp) {
        $resolved_time = null;
        $penalty = 0;
        $statusMap = [
        1 => 'Open',
        2 => 'Pending',
        3 => 'Resolved',
        4 => 'Closed',
        ];
        $statusText = $statusMap[$comp->complain_status] ?? 'N/A';

        if(in_array($comp->complain_status, [3,4])) {
        $latest_history = DB::table('complaint_history_detail')
            ->where('complain_no', $comp->complain_no)
            ->orderByDesc('original_create_date')
            ->first();

        if($latest_history) {
            $complainDate = Carbon::parse($comp->complain_date);
            $resolveDate = Carbon::parse($latest_history->original_create_date);
            $resolvedDateFormatted = $resolveDate->format('d-m-Y H:i:s');

            //Exact time difference
            $diff = $complainDate->diff($resolveDate);
            $resolved_time = sprintf(
                '%02d:%02d:%02d',
                ($diff->days * 24) + $diff->h, // total hours including days
                $diff->i,
                $diff->s
            );

            //PENALTY CALCUALTION LOGIC BASED ON URBAN/RURAL AREA TYPE
            $hours = $resolveDate->diffInMinutes($complainDate); // get total minutes
            if ($comp->area_type == 'urban' && $hours > 120) { // 2 hours = 120 minutes
                $penalty = ceil(($hours - 120)/60) * 20; // every extra hour or fraction = 20 Rs
            } elseif ($comp->area_type == 'rural' && $hours > 240) { // 4 hours = 240 minutes
                $penalty = ceil(($hours - 240)/60) * 20; 
            }

            // PENALTY CALCULATION TEMPLATE LOGIC
            // $hours = $resolveDate->diffInMinutes($complainDate); // total minutes
            // $penalty = 0;

            // // Fetch complaint category (you must ensure 'complaint_type' or similar field is available)
            // $complaintType = strtolower(trim($comp->complaint_type ?? 'general'));
            // $areaType = strtolower(trim($comp->area_type ?? 'rural'));

            // // Define penalty configuration
            // $penaltyRules = [
            //     'urban' => [
            //         'default' => ['limit_minutes' => 120, 'rate_per_hour' => 20], // 2 hours
            //         'power'   => ['limit_minutes' => 90,  'rate_per_hour' => 25], // 1.5 hours, 25 rs/hr
            //         'billing' => ['limit_minutes' => 180, 'rate_per_hour' => 15],
            //     ],
            //     'rural' => [
            //         'default' => ['limit_minutes' => 240, 'rate_per_hour' => 20], // 4 hours
            //         'power'   => ['limit_minutes' => 300, 'rate_per_hour' => 25], // 5 hours, 25 rs/hr
            //         'billing' => ['limit_minutes' => 360, 'rate_per_hour' => 15], // 6 hours, 15 rs/hr
            //     ],
            // ];

            // // Get rule for area + type (else fallback to default)
            // $rules = $penaltyRules[$areaType][$complaintType] ?? $penaltyRules[$areaType]['default'];

            // // Calculate penalty
            // if ($hours > $rules['limit_minutes']) {
            //     $extraMinutes = $hours - $rules['limit_minutes'];
            //     $penalty = ceil($extraMinutes / 60) * $rules['rate_per_hour'];
            // }


        }
    }
        return [
            'Complaint No' => $comp->complain_no,
            'Complain Date' => Carbon::parse($comp->complain_date)->format('d-m-Y H:i:s'),
            'Assigned To' => $comp->assigned_to,
            'Sub Division' => $comp->sdo_name,
            'Status' => $statusText, 
            'Resolved Date' => $resolvedDateFormatted ?? 'N/A',
            'Time Taken To Resolve(hh::mm::ss)' => $resolved_time?? 'N/A',
            'Area Type' => $comp->area_type,
            'Penalty(in Rs)' => $penalty
        ];
    });

    // Export Excel
    return (new FastExcel($data))->download('FRT_Dashboard_Report.xlsx');

    }
}
