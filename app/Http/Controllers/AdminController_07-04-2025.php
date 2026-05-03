<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;
use DB;

class AdminController extends Controller
{
    public function login()
    {
       return view('login');
    }
    public function dashboard()
    {
        $userId = Auth::user()->id;
        $role_id = Auth::user()->role_id;
        if($role_id == 2){
            $totalComplaint = DB::table('complaint_master')->count();
            $totalTodayComplaint = DB::table('complaint_master')->whereDate('created_at', Carbon::today())->count();
            $totalAssignedComplaint='';
        }else{
            $totalComplaint = DB::table('complaint_master')->where('user_master_id',$userId)->count();
            $totalTodayComplaint = DB::table('complaint_master')->where('user_master_id',$userId)->whereDate('created_at', Carbon::today())->count();
            $totalAssignedComplaint = DB::table('complaint_master as cm')
                                                ->join('complaint_assigned as ca','cm.id','=','ca.complaint_id')
                                                ->where('ca.assigned_user_id', $userId)
                                                ->count();  
        }
        $totalPendingComplaint = DB::table('complaint_master')->where('complain_status', 2)->count();
        $totalAttendedComplaint = DB::table('complaint_master')->where('complain_status', 3)->count();
        $totalClosedComplaint = DB::table('complaint_master')->where('complain_status', 4)->count();
        
        return view('welcome', compact('totalComplaint','totalPendingComplaint',
                'totalAttendedComplaint','totalClosedComplaint','totalTodayComplaint','totalAssignedComplaint'));
    }
    // public function loginmatch(Request $request)
    // {
    //     $credentials=$request->validate([
    //         'email'=>'required|email',
    //         'password'=>'required'
    //     ]);

    //     // print_r($credentials);
    //     // die;

    //     if(Auth::attempt($credentials)){
    //         return redirect()->route('home');
    //     }
    //     else
    //     {
    //         return redirect()->route('login');
    //     }
    // }

    public function logout()
    {
        Auth::logout();
        return redirect()->route('login');
    }
}
