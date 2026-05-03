<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Carbon\Carbon;
use Auth, DB;

class ChartController extends Controller
{

    public function showGraph()
    {
        $complaints = DB::table('complaint_master')
        ->select(
            DB::raw("DATE_FORMAT(complain_date, '%M') as month"),
            DB::raw('COUNT(*) as count')
        )
        ->groupBy(DB::raw("DATE_FORMAT(complain_date, '%M')"))
        ->orderBy(DB::raw("STR_TO_DATE(DATE_FORMAT(complain_date, '%M'), '%M')"))
        ->get();

        $labels = $complaints->pluck('month');
        $values = $complaints->pluck('count');


        
    
        return view('charts.graph', compact('labels', 'values'));
    }

}
