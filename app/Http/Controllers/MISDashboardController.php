<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\SlaMaster;
use DB;
use Carbon\Carbon;

class MISDashboardController extends Controller
{
    public function index(Request $request)
    {
        $slaFilter = $request->sla;

        /*
        |--------------------------------------------------------------------------
        | BASE QUERY
        |--------------------------------------------------------------------------
        */
        $baseQuery = DB::table('complaint_master as cm')
                            ->leftjoin('complaint_history_detail as ch', 'cm.complain_no', '=', 'ch.complain_no')
                            ->whereIn('cm.complain_status', [1,2,3,4])
                            ->select(
                                'cm.id',
                                'cm.complain_status',
                                'cm.complain_date', //  ADD THIS
                                DB::raw('TIMESTAMPDIFF(HOUR, cm.complain_date, MIN(ch.original_create_date)) as sla_hours')
                            )
                            ->groupBy('cm.id', 'cm.complain_status', 'cm.complain_date'); //  ADD HERE

                            // dd($baseQuery->toSql(), $baseQuery->getBindings());
        /*
        |--------------------------------------------------------------------------
        | APPLY SLA FILTER (FROM MASTER)
        |--------------------------------------------------------------------------
        */
        if ($slaFilter) {
            $sla = SlaMaster::find($slaFilter);
            // dd($sla->sla_time);

            if ($sla) {
                $baseQuery->havingRaw('sla_hours <= ?', [$sla->sla_time]);
            }
        }

        // dd($baseQuery->toSql(), $baseQuery->getBindings());

        $data = (clone $baseQuery)->get();

        /*
        |--------------------------------------------------------------------------
        | KPI
        |--------------------------------------------------------------------------
        */
        $totalComplaints = $data->count();
        $complaintsResolved = $data->where('complain_status', 3)->count();
        $complaintsClosed = $data->where('complain_status', 4)->count();
        $complaintsPendingToAssign = 0;

        /*
        |--------------------------------------------------------------------------
        | BAR CHART (SLA BUCKETS)
        |--------------------------------------------------------------------------
        */
        $barData = DB::table(DB::raw("({$baseQuery->toSql()}) as sub"))
            ->mergeBindings($baseQuery)
            ->selectRaw("
                CASE 
                    WHEN sla_hours <= 2 THEN '0-2 hrs'
                    WHEN sla_hours <= 4 THEN '2-4 hrs'
                    ELSE '4+ hrs'
                END as bucket,
                SUM(CASE WHEN complain_status = 3 THEN 1 ELSE 0 END) as resolved,
                SUM(CASE WHEN complain_status = 4 THEN 1 ELSE 0 END) as closed
            ")
            ->groupBy('bucket')
            ->get();

        $barLabels = $barData->pluck('bucket');
        $barResolved = $barData->pluck('resolved');
        $barClosed = $barData->pluck('closed');

        /*
        |--------------------------------------------------------------------------
        | PIE CHART
        |--------------------------------------------------------------------------
        */
        $pieLabels = ['Resolved', 'Closed'];
        $pieData = [$complaintsResolved, $complaintsClosed];

        /*
        |--------------------------------------------------------------------------
        | SLA LIST
        |--------------------------------------------------------------------------
        */
        $slas = SlaMaster::where('status',1)->get();
        return view('misdashboard.dasboard', compact(
            'totalComplaints',
            'complaintsPendingToAssign',
            'complaintsResolved',
            'complaintsClosed',
            'barLabels',
            'barResolved',
            'barClosed',
            'pieLabels',
            'pieData',
            'slas'
        ));
    }
}