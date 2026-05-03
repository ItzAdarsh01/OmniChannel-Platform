<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use DB;

class RatingController extends Controller
{
    public function getByRating($rating)
    {
        // Get complaints with this rating
        $complaints = DB::table('complaint_followup')
            ->join('complaint_master', 'complaint_followup.complaint_master_pid', '=', 'complaint_master.id')
            ->where('complaint_followup.rating', $rating)
            ->select('complaint_master.*', 'complaint_followup.rating', 'complaint_followup.remark')
            ->get();

        return view('ratings.ratings', compact('complaints', 'rating'));
    }

}
