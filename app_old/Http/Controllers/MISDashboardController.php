<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\ComplaintMaster;
use DB;
use Carbon\Carbon;

class MISDashboardController extends Controller
{
   public function index(){

        $startOfWeek = Carbon::now()->startOfWeek(); 
        $endOfWeek = Carbon::now()->endOfWeek(); 

        $query = ComplaintMaster::query();
        $filteredComplaints = $query->get();
        $totalComplaints = $filteredComplaints->count();
        $complaintsAssigned = $filteredComplaints->where('complain_status', 2)->count();
        $complaintsPendingToAssign = $filteredComplaints->where('complain_status', 1)->count();
        $complaintsResolved = $filteredComplaints->where('complain_status', 3)->count();
        $complaintsClosed = $filteredComplaints->where('complain_status', 4)->count();

        $weeklyData = ComplaintMaster::selectRaw('DAYNAME(complain_date) as day, complain_status, COUNT(*) as total')
        ->whereBetween('complain_date', [$startOfWeek, $endOfWeek])
        ->groupBy('day', 'complain_status')
        ->get();

        $days = ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday'];
        $statuses = [
            1 => 'Open',
            3 => 'Resolved',
            // Add more statuses as needed
        ];

        $chartData = [];
        foreach ($statuses as $statusCode => $label) {
            $chartData[$label] = array_fill_keys($days, 0);
        }

        foreach ($weeklyData as $item) {
            $statusName = $statuses[$item->complain_status] ?? null;
            if ($statusName && in_array($item->day, $days)) {
                $chartData[$statusName][$item->day] = $item->total;
            }
        }

        $monthlyData = DB::table('complaint_master')
            ->select(
                DB::raw("DATE_FORMAT(complain_date, '%b') as month"),
                DB::raw("COUNT(*) as total")
            )
            ->whereYear('complain_date', \Carbon\Carbon::now()->year)
            ->groupBy(DB::raw("DATE_FORMAT(complain_date, '%b')")) // 👈 match SELECT
            ->orderBy(DB::raw("MONTH(complain_date)"))
            ->get();
        $labels = $monthlyData->pluck('month');
        $datas = $monthlyData->pluck('total');
        
        $complaintStatusCounts = DB::table('complaint_master')
                ->select('complain_status', DB::raw('COUNT(*) as total'))
                ->whereIn('complain_status', [1, 2, 4]) // 1: Open, 2: Pending, 4: Closed
                ->groupBy('complain_status')
                ->pluck('total', 'complain_status');
        $statusLabels = ['Open', 'Pending', 'Closed'];
        $statusColors = ['#fd7e14', '#ffc107', '#198754'];
        $statusCounts = [
            $complaintStatusCounts[1] ?? 0, // Open
            $complaintStatusCounts[2] ?? 0, // Pending
            $complaintStatusCounts[4] ?? 0  // Closed
        ];

        
        $data = compact(
            'totalComplaints',
            'complaintsPendingToAssign',
            'complaintsResolved',
            'complaintsClosed'
        );
        
        $data['chartData'] = $chartData;
        $data['labels'] = $labels;
        $data['data'] = $datas;
        $data['statusLabels'] = $statusLabels;
        $data['statusCounts'] = $statusCounts;
        $data['statusColors'] = $statusColors;

        return view('misdashboard.dasboard', $data);
   }

}