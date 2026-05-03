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
use ZipArchive;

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

// public function exportreport(Request $request)
//     {
//         // Apply filters just like in the index method
//         $query = ComplaintMaster::query()
//             ->select('complaint_master.*', 'u.name', 'cf.created_at')
//             ->leftJoin('complaint_assigned as ca', 'ca.complaint_id', '=', 'complaint_master.id')
//             ->leftJoin('users as u', 'u.id', '=', 'ca.assigned_user_id')
//             ->leftJoin('complaint_followup as cf', 'complaint_master.id', '=', 'cf.complaint_master_pid');

//         if ($request->has('from_date') && $request->from_date) {
//             $from = Carbon::createFromFormat('d/m/Y', $request->from_date)->format('Y-m-d');
//             $query->whereDate('complaint_master.complain_date', '>=', $from);
//         }

//         if ($request->has('to_date') && $request->to_date) {
//             $to = Carbon::createFromFormat('d/m/Y', $request->to_date)->format('Y-m-d');
//             $query->whereDate('complaint_master.complain_date', '<=', $to);
//         }

//         if ($request->has('status') && $request->status) {
//             $query->where('complaint_master.complain_status', $request->status);
//         }

//         if ($request->has('agent_id') && $request->agent_id) {
//             $query->where('complaint_master.user_master_id', $request->agent_id);
//         }

//         if ($request->has('category_id') && $request->category_id) {
//             $query->where('complaint_master.category', $request->category_id);
//         }

//         if ($request->has('role_id') && $request->role_id) {
//             $query->where('u.role_id', $request->role_id);
//         }

//         // Get the total count of filtered records
//         $totalRecords = $query->count();

//         // Define chunk size
//         $chunkSize = 10000; // You can adjust this based on your server's capacity

//         // Calculate number of files needed
//         $numberOfFiles = ceil($totalRecords / $chunkSize);

//         // Fetch location data once
//         $locations = DB::table('location_master')->get();
//         $locationsByCo = $locations->keyBy('co_code');
//         $locationsByDo = $locations->groupBy('co_code')->map(function ($group) {
//             return $group->keyBy('do_code');
//         });
//         $locationsBySdo = $locations->groupBy('co_code')->map(function ($group) {
//             return $group->groupBy('do_code')->map(function ($subGroup) {
//                 return $subGroup->keyBy('sdo_code');
//             });
//         });

//         $filePaths = []; // To store paths of generated files

//         for ($i = 0; $i < $numberOfFiles; $i++) {
//             $offset = $i * $chunkSize;

//             // Get a chunk of data
//             $complaintsChunk = $query->skip($offset)->take($chunkSize)->get();

//             // Map the chunk data
//             $data = $complaintsChunk->map(function ($complaint) use ($locationsByCo, $locationsByDo, $locationsBySdo) {
//                 $status = match ($complaint->complain_status) {
//                     '1' => 'Open',
//                     '2' => 'Pending',
//                     '3' => 'Resolved',
//                     '4' => 'Closed',
//                     '5' => 'Cancel',
//                     default => 'Unknown',
//                 };

//                 return [
//                     'Complain Date' => Carbon::parse($complaint->complain_date)->format('d/m/Y'),
//                     'Complain Time' => Carbon::parse($complaint->complain_date)->format('H:i:s'),
//                     'Complaint No' => $complaint->complain_no,
//                     'Circle Name' => $locationsByCo[$complaint->co_code]->co_name ?? 'N/A',
//                     'Division Name' => $locationsByDo[$complaint->co_code][$complaint->do_code]->do_name ?? 'N/A',
//                     'Sub Division Name' => $locationsBySdo[$complaint->co_code][$complaint->do_code][$complaint->sdo_code]->sdo_name ?? 'N/A',
//                     'Consumer No' => $complaint->consumer_no,
//                     'Mobile No' => $complaint->mobile_no,
//                     'Description' => $complaint->description,
//                     'Complainant Name' => $complaint->complainant_name,
//                     'Location' => $complaint->exact_location,
//                     'Category' => $complaint->category,
//                     'SubCategory' => $complaint->subcategory,
//                     'District' => $complaint->district,
//                     'Taluka' => $complaint->taluka,
//                     'Area' => $complaint->area,
//                     'Status' => $status,
//                     'Agent Name' => optional($complaint->user)->name ?? 'N/A',
//                     'Assigned To' => $complaint->name ?? 'N/A',
//                     'Closing Date' => $complaint->created_at ? Carbon::parse($complaint->created_at)->format('d/m/Y H:i:s') : 'N/A',
//                 ];
//             });

//             // Generate a unique filename for each chunk
//             $fileName = 'complaints_part_' . ($i + 1) . '_of_' . $numberOfFiles . '.xlsx';
//             $filePath = 'temp_exports/' . $fileName; // Store in a temporary directory

//             // Save the Excel file to storage
//             (new FastExcel($data))->export(Storage::path($filePath));
//             $filePaths[] = $filePath;
//         }

//         // --- How to handle the multiple files after generation ---
//         // Option 1: Provide links to each file (best for many files)
//         // You would return a view with links to these files, and the user can download them one by one.
//         // This requires making these files publicly accessible or using a signed URL.

//         // Option 2: Zip all files and download as one (good for a few files)
//         // This is often the preferred approach for user convenience.
//         if (count($filePaths) > 1) {
//             $zipFileName = 'complaints_report_' . Carbon::now()->format('Ymd_His') . '.zip';
//             $zip = new \ZipArchive();
//             $zipFilePath = Storage::path('temp_exports/' . $zipFileName);

//             if ($zip->open($zipFilePath, \ZipArchive::CREATE | \ZipArchive::OVERWRITE) === TRUE) {
//                 foreach ($filePaths as $filePath) {
//                     $zip->addFile(Storage::path($filePath), basename($filePath));
//                 }
//                 $zip->close();

//                 // Clean up individual Excel files after zipping
//                 foreach ($filePaths as $filePath) {
//                     Storage::delete($filePath);
//                 }

//                 return response()->download($zipFilePath)->deleteFileAfterSend(true);
//             } else {
//                 return back()->with('error', 'Could not create zip archive.');
//             }
//         } elseif (count($filePaths) === 1) {
//             // If only one file, just download it directly
//             return response()->download(Storage::path($filePaths[0]))->deleteFileAfterSend(true);
//         } else {
//             return back()->with('message', 'No complaints found for the selected filters.');
//         }
//     }
/// Brijesh (Filter Report in Excel)
public function exportComplain(Request $request, ComplaintFilterService $filterService)
{
    $userId = Auth::user()->id;
    $userRoleId = Auth::user()->role_id;
    // Apply filters just like in the index method
    //$query = ComplaintMaster::query();
    $query = DB::table('complaint_master as cm')
    ->leftJoin('users', 'cm.user_master_id', '=', 'users.id')
    ->leftJoin('type_of_complaint as toc','cm.complain_type_id','=','toc.id')
    ->leftJoin('complaint_followup as cf','cm.id','=','cf.complaint_master_pid')
    ->leftJoin('complaint_assigned as ca','cm.id','=','ca.complaint_id')
    ->leftJoin('users as assigned_user', 'ca.assigned_user_id', '=', 'assigned_user.id')
    ->leftJoin('user_extended as ue', 'ue.user_id', '=', 'ca.assigned_user_id')
    ->select([
        'cm.*',
        'toc.name_en',
        'users.name as user_name',
        'assigned_user.name as assigned_to',
        'ue.co_code as assigned_user_co_code',
        'ue.do_code as assigned_user_do_code',
        'ue.sdo_code as assigned_user_sdo_code',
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

public function exportFrtReport(Request $request)
{

    $query = DB::table('complaint_master')
                ->leftJoin('complaint_assigned', 'complaint_master.id', '=', 'complaint_assigned.complaint_id')
                ->leftJoin('users', 'complaint_assigned.assigned_user_id', '=', 'users.id')
                ->leftJoin('type_of_complaint', 'complaint_master.complain_type_id', '=', 'type_of_complaint.id')
                ->leftJoin('user_extended as ue', 'ue.id', '=', 'complaint_assigned.assigned_user_id')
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
    // dd($complaints);    
    // Export to Excel
    return (new \Rap2hpoutre\FastExcel\FastExcel($data))->download('complaints.xlsx');
    //return Excel::download(new FrtComplaintsReportExport($complaintsAssignedToFrt), 'frt_report.xlsx');
}

public function exportTatReport(Request $request, ComplaintFilterService $filterService)
{

        $userId = Auth::user()->id;
        $userRoleId = Auth::user()->role_id;
        $query = DB::table('complaint_master as cm')
                  ->leftJoin('type_of_complaint as toc','cm.complain_type_id','toc.id')
                  ->leftJoin('complaint_assigned as ca','cm.id','=','ca.complaint_id')
                  ->leftJoin('user_extended as ue', 'ue.user_id', '=', 'ca.assigned_user_id')
            ->select([
                'cm.*','toc.name_en','ca.assigned_user_id','ue.co_code as assigned_user_co_code','ue.do_code as assigned_user_do_code','ue.sdo_code as assigned_user_sdo_code',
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

                if($complaint->assigned_user_co_code && $complaint->assigned_user_do_code && $complaint->assigned_user_sdo_code) 
                {
                $newData->getCoDoSdoName = DB::table('location_master')
                                           ->select('location_master.*')
                                           ->where('co_code',$complaint->assigned_user_co_code)
                                           ->where('do_code',$complaint->assigned_user_do_code)
                                           ->where('sdo_code',$complaint->assigned_user_sdo_code)
                                           ->first() ?? '';
                } 
                else 
                {
                $newData->getCoDoSdoName = DB::table('location_master')
                                           ->select('location_master.*')
                                           ->where('co_code',$complaint->co_code)
                                           ->where('do_code',$complaint->do_code)
                                           ->where('sdo_code',$complaint->sdo_code)
                                           ->first() ?? '';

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

    public function exportTatReport2(Request $request, ComplaintFilterService $filterService)
{

        $userId = Auth::user()->id;
        $userRoleId = Auth::user()->role_id;
        $query = DB::table('complaint_master as cm')
                  ->leftJoin('type_of_complaint as toc','cm.complain_type_id','toc.id')
                  ->leftJoin('complaint_assigned as ca','cm.id','=','ca.complaint_id')
                  ->leftJoin('user_extended as ue', 'ue.user_id', '=', 'ca.assigned_user_id')
            ->select([
                'cm.*','toc.name_en','ca.assigned_user_id','ue.co_code as assigned_user_co_code','ue.do_code as assigned_user_do_code','ue.sdo_code as assigned_user_sdo_code',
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

                if($complaint->assigned_user_co_code && $complaint->assigned_user_do_code && $complaint->assigned_user_sdo_code) 
                {
                $newData->getCoDoSdoName = DB::table('location_master')
                                           ->select('location_master.*')
                                           ->where('co_code',$complaint->assigned_user_co_code)
                                           ->where('do_code',$complaint->assigned_user_do_code)
                                           ->where('sdo_code',$complaint->assigned_user_sdo_code)
                                           ->first() ?? '';
                } 
                else 
                {
                $newData->getCoDoSdoName = DB::table('location_master')
                                           ->select('location_master.*')
                                           ->where('co_code',$complaint->co_code)
                                           ->where('do_code',$complaint->do_code)
                                           ->where('sdo_code',$complaint->sdo_code)
                                           ->first() ?? '';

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
        
        // CHUNK and EXPORT logic
        $chunkSize = 1;
        $chunks = array_chunk($excelData, $chunkSize);
        $files = [];

        $folderPath = storage_path('app/public/tat_exports');
        if (!file_exists($folderPath)) {
            mkdir($folderPath, 0777, true);
        }

        foreach ($chunks as $index => $chunk) {
            $filename = "tat_report_part_" . ($index + 1) . ".xlsx";
            $filePath = $folderPath . '/' . $filename;

            (new FastExcel(collect($chunk)))->export($filePath);
            $files[] = $filePath;
        }

        // Create ZIP archive
        $zipFileName = 'tat_report_all_parts.zip';
        $zipFilePath = storage_path("app/public/{$zipFileName}");
        $zip = new ZipArchive;

        if ($zip->open($zipFilePath, ZipArchive::CREATE | ZipArchive::OVERWRITE) === TRUE) {
            foreach ($files as $file) {
                $zip->addFile($file, basename($file));
            }
            $zip->close();
        }

        // OPTIONAL: Clean up individual Excel files
        foreach ($files as $file) {
            unlink($file);
        }

        // Download ZIP file
        return response()->download($zipFilePath)->deleteFileAfterSend(true);

        
    }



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

    
}
