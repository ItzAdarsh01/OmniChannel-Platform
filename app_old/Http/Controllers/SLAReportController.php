<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Rap2hpoutre\FastExcel\FastExcel;

class SLAReportController extends Controller
{
    public function index()
    {
        return view('slareport.index');
    }

    public function getSLAReportData(Request $request)
    {
            $query = DB::table('complaint_master as cm')
                        ->leftJoin('location_master as lm', function ($join) {
                            $join->on('cm.co_code', '=', 'lm.co_code')
                                ->on('cm.do_code', '=', 'lm.do_code')
                                ->on('cm.sdo_code', '=', 'lm.sdo_code')
                                ->on('cm.district', '=', 'lm.district')
                                ->on('cm.taluka', '=', 'lm.taluka')
                                ->on('cm.area', '=', 'lm.area');
                        })
                        ->select('cm.*', 'lm.area_type')
                        ->distinct();

            // Filter parameters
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

            if($request->area_type){
                $query->where('lm.area_type',$request->area_type);
            }
            // $count = $query->count();
            // dd($count);
            // $sql = $query->toSql();
            // dd($sql, $query->getBindings());
            $areaType = $request->input('area_type');
            // Area data
            if ($areaType) {   // if area_type is provided
                $count = (clone $query)->where('lm.area_type', $areaType)->count();
                $area = [
                    'labels' => [$areaType],
                    'counts' => [$count]
                ];
            } else {  // Default both
                $urban = (clone $query)->where('lm.area_type', 'urban')->distinct('cm.id')->count('cm.id');
                $rural = (clone $query)->where('lm.area_type', 'rural')->distinct('cm.id')->count('cm.id');
                $area = [
                    'labels' => ['Urban', 'Rural'],
                    'counts' => [$urban, $rural]
                ];
            }

            // --- Status Chart Data ---
            $closed = (clone $query)->where('cm.complain_status', '4')->distinct('cm.id')->count('cm.id');
            $pending = (clone $query)->where('cm.complain_status', '!=', '4')->distinct('cm.id')->count('cm.id');
            $status = [
                'labels' => ['Closed', 'Yet to Close'],
                'counts' => [$closed, $pending]
            ];

            $totalResolvedComplaints  = (clone $query)
                ->whereIn('cm.complain_status', [3, 4])
                ->count();
            // --- Complaint Closed within 2 hours ----
            $twoHoursComplaintClosedCount = (clone $query)
                ->join(DB::raw('
                    (
                        SELECT complain_no, MAX(original_create_date) AS latest_date
                        FROM complaint_history_detail
                        GROUP BY complain_no
                    ) as chd
                '), 'cm.complain_no', '=', 'chd.complain_no')
                ->whereIn('cm.complain_status', [3, 4])
                ->whereRaw('TIMESTAMPDIFF(SECOND, cm.complain_date, chd.latest_date) <= 7200')
                ->count();
                // ->select('cm.complain_no','chd.original_create_date',DB::raw('TIMESTAMPDIFF(SECOND, cm.complain_date, chd.original_create_date) as time_diff_seconds'));

            // dd($twoHoursComplaintClosedCount->toSql(), $twoHoursComplaintClosedCount->getBindings());

            // --- Complaint Closed outside 2 hours ----

             $outsideTwoHoursComplaintClosed = $totalResolvedComplaints - $twoHoursComplaintClosedCount; 

            // --- Average Delay Time ----
             $averageDelaySeconds = (clone $query)
                                    ->join(DB::raw('
                                        (
                                            SELECT complain_no, MAX(original_create_date) AS latest_date
                                            FROM complaint_history_detail
                                            GROUP BY complain_no
                                        ) as chd
                                    '), 'cm.complain_no', '=', 'chd.complain_no')
                                    ->whereIn('cm.complain_status', [3, 4])
                                    ->select(DB::raw('AVG(TIMESTAMPDIFF(SECOND, cm.complain_date, chd.latest_date)) as avg_delay'))
                                    ->value('avg_delay');
            // Convert average delay time from seconds to a more readable format (HH:MM:SS)
            
            $hours = floor($averageDelaySeconds / 3600);
            $minutes = floor(($averageDelaySeconds % 3600) / 60);
            $seconds = $averageDelaySeconds % 60;
            $averageDelayTimeFormatted = sprintf('%02d:%02d:%02d', $hours, $minutes, $seconds);


            return response()->json([
                'area' => $area,
                'status' => $status,
                'twoHoursComplaintClosed' => $twoHoursComplaintClosedCount,
                'outsideTwoHoursComplaintClosed' => $outsideTwoHoursComplaintClosed,
                'averageDelayTime' => $averageDelayTimeFormatted,
            ]);
    }

    public function exportSlaReport(Request $request)
{
    // Step 1: Base query (same filters as getSlaReport)
    $query = DB::table('complaint_master as cm')
        ->leftJoin('location_master as lm', function ($join) {
            $join->on('cm.co_code', '=', 'lm.co_code')
                ->on('cm.do_code', '=', 'lm.do_code')
                ->on('cm.sdo_code', '=', 'lm.sdo_code')
                ->on('cm.district', '=', 'lm.district')
                ->on('cm.taluka', '=', 'lm.taluka')
                ->on('cm.area', '=', 'lm.area');
        })
        ->select(
            DB::raw('DATE(cm.complain_date) as date'),
            'lm.area_type',
            'cm.complain_no',
            'cm.complain_status',
            'cm.complain_date'
        )
        ->distinct();

    // Filters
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
    if ($request->area_type) {
        $query->where('lm.area_type', $request->area_type);
    }

    //dd($query->count());

    if (empty($fromDate) || empty($toDate)) {    
        // Default earliest complaint date
       $earliestDate = DB::table('complaint_master')->min(DB::raw('DATE(complain_date)'));
        $fromDate = $earliestDate;
        $toDate   = now()->toDateString();
    }

    // dd($fromDate,$toDate);
    // Data fetch with date filter
    // dd($toDate);
    $complaints = $query
    ->whereBetween(DB::raw('DATE(cm.complain_date)'), [$fromDate, $toDate])
    ->orderBy('cm.complain_date', 'asc')
    ->get()
    ->groupBy('date');

    // dd($complaints);
    // dd($complaints->count());

    // Step 2: Prepare Excel data
    $data = [];
    foreach ($complaints as $date => $items) {
        
        $urban = $items->where('area_type', 'urban');
        $rural = $items->where('area_type', 'rural');
        // echo $date.'<br>';
        // echo $items->pluck('complain_no').'<br>';
        $urbanWithin = $this->countWithinTwoHours($urban->pluck('complain_no'));
        // echo $urbanWithin.'<br>';
        $urbanOutside = $urban->whereIn('complain_status', [3, 4])->count() - $urbanWithin;
        // echo $urbanOutside.'<br>';
        $ruralWithin = $this->countWithinTwoHours($rural->pluck('complain_no'));
        // echo $ruralWithin.'<br>';
        $ruralOutside = $rural->whereIn('complain_status', [3, 4])->count() - $ruralWithin;
        // echo $ruralOutside.'<br>';
        $avgDelaySeconds = $this->getAvgDelaySeconds($items->pluck('complain_no'));
        $hours = floor($avgDelaySeconds / 3600);
        $minutes = floor(($avgDelaySeconds % 3600) / 60);
        $delayedTime = sprintf("%02d:%02d", $hours, $minutes); // 05:45 format
        // echo $delayedHrs.'<br>';
        $data[] = [
            'Date' => $date,
            'Total Urban Complaint' => $urban->count(),
            'Total Rural Complaint' => $rural->count(),
            'Urban Complaint Resolved (Within 02Hrs)' => $urbanWithin,
            'Urban Complaint Resolved (Outside 02Hrs)' => $urbanOutside,
            'Rural Complaint Resolved (Within 02Hrs)' => $ruralWithin,
            'Rural Complaint Resolved (Outside 02Hrs)' => $ruralOutside,
            'Delayed Time(HH::MM)' => $delayedTime
        ];
    }

    // dd($data);

    // Step 3: Export using FastExcel
    return (new FastExcel(collect($data)))->download('sla_report.xlsx');
}

// Helper functions
private function countWithinTwoHours($complainNos)
{
    return DB::table('complaint_master as cm')
        ->join(DB::raw('(
            SELECT complain_no, MAX(original_create_date) AS latest_date
            FROM complaint_history_detail
            GROUP BY complain_no
        ) as chd'), 'cm.complain_no', '=', 'chd.complain_no')
        ->whereIn('cm.complain_no', $complainNos)
        ->whereIn('cm.complain_status', [3, 4])
        ->whereRaw('TIMESTAMPDIFF(SECOND, cm.complain_date, chd.latest_date) <= 7200')
        ->count();
}

private function getAvgDelaySeconds($complainNos)
{
    return DB::table('complaint_master as cm')
        ->join(DB::raw('(
            SELECT complain_no, MAX(original_create_date) as latest_date
            FROM complaint_history_detail
            GROUP BY complain_no
        ) as chd'), 'cm.complain_no', '=', 'chd.complain_no')
        ->whereIn('cm.complain_no', $complainNos)
        ->avg(DB::raw('TIMESTAMPDIFF(SECOND, cm.complain_date, chd.latest_date)'));
}
}
