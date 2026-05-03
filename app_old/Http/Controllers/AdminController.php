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
        if($role_id == 2 || $role_id == 12 || $role_id == 13){
            $totalComplaint = DB::table('complaint_master')->count();
            $totalTodayComplaint = DB::table('complaint_master')->whereDate('created_at', Carbon::today())->count();
            $totalAssignedComplaint='';
            $voltageRelatedComplaint = DB::table('complaint_master')->where('category', 'Voltage related')->count();
            $supplyFailureRelatedComplaint = DB::table('complaint_master')->where('category', 'Supply Failure related')->count();
            $transformerRelatedComplaint = DB::table('complaint_master')->where('category', 'Transformer related')->count();
            $ctptRelatedComplaint = DB::table('complaint_master')->where('category', 'CTPT related')->count();
            $lineRelatedComplaint = DB::table('complaint_master')->where('category', 'Line related')->count();
            $poleRelatedComplaint = DB::table('complaint_master')->where('category', 'Pole related')->count();
            $serviceConnectionRelatedComplaint = DB::table('complaint_master')->where('category', 'Service connection related')->count();
            $billingRelatedComplaint = DB::table('complaint_master')->where('category', 'Billing related')->count();
            $meterRelatedComplaint = DB::table('complaint_master')->where('category', 'Meter related')->count();
            $newConnectionRelatedComplaint = DB::table('complaint_master')->where('category', 'New connection')->count();
            $disconnectionRelatedComplaint = DB::table('complaint_master')->where('category', 'Disconnection or not in use')->count();
            $attributeChangeRelatedComplaint = DB::table('complaint_master')->where('category', 'Attribute change')->count();
            $singleClickComplaint = DB::table('complaint_master')->where('category', 'Single Click Complaint')->count();
            $otherComplaint = DB::table('complaint_master')->where('category', 'Others')->count();
        }
        elseif($role_id==4)
        {
            $totalComplaint = DB::table('complaint_master')->where('user_master_id',$userId)->count();
            $totalTodayComplaint = DB::table('complaint_master')->where('user_master_id',$userId)->whereDate('created_at', Carbon::today())->count();
            $totalAssignedComplaint = ''; 
            $voltageRelatedComplaint = DB::table('complaint_master')
            ->where('user_master_id',$userId)->where('category', 'Voltage related')->count();
            $supplyFailureRelatedComplaint = DB::table('complaint_master')->where('user_master_id',$userId)
            ->where('category', 'Supply Failure related')->count();
            $transformerRelatedComplaint = DB::table('complaint_master')
            ->where('user_master_id',$userId)->where('category', 'Transformer related')->count();
            $ctptRelatedComplaint = DB::table('complaint_master')
            ->where('user_master_id',$userId)->where('category', 'CTPT related')->count();
            $lineRelatedComplaint = DB::table('complaint_master')
            ->where('user_master_id',$userId)->where('category', 'Line related')->count();
            $poleRelatedComplaint = DB::table('complaint_master')
            ->where('user_master_id',$userId)->where('category', 'Pole related')->count();
            $serviceConnectionRelatedComplaint = DB::table('complaint_master')
            ->where('user_master_id',$userId)->where('category', 'Service connection related')->count();
            $billingRelatedComplaint = DB::table('complaint_master')
            ->where('user_master_id',$userId)->where('category', 'Billing related')->count();
            $meterRelatedComplaint = DB::table('complaint_master')
            ->where('user_master_id',$userId)->where('category', 'Meter related')->count();
            $newConnectionRelatedComplaint = DB::table('complaint_master')
            ->where('user_master_id',$userId)->where('category', 'New connection')->count();
            $disconnectionRelatedComplaint = DB::table('complaint_master')
            ->where('user_master_id',$userId)->where('category', 'Disconnection or not in use')->count();
            $attributeChangeRelatedComplaint = DB::table('complaint_master')
            ->where('user_master_id',$userId)->where('category', 'Attribute change')->count();
            $singleClickComplaint = DB::table('complaint_master')
            ->where('user_master_id',$userId)->where('category', 'Single Click Complaint')->count();
            $otherComplaint = DB::table('complaint_master')
            ->where('user_master_id',$userId)->where('category', 'Others')->count();                 
        }
        
        
        else{
            $totalComplaint = DB::table('complaint_master as cm')
            ->join('complaint_assigned as ca','cm.id','=','ca.complaint_id')
            ->where('ca.assigned_user_id', $userId)
            ->count();
            $totalTodayComplaint = DB::table('complaint_master as cm')
            ->join('complaint_assigned as ca','cm.id','=','ca.complaint_id')
            ->where('ca.assigned_user_id', $userId)->whereDate('cm.created_at',today())->count();
            $totalAssignedComplaint = ''; 
            $voltageRelatedComplaint = DB::table('complaint_master as cm')
            ->join('complaint_assigned as ca','cm.id','=','ca.complaint_id')
            ->where('ca.assigned_user_id', $userId)->where('cm.category', 'Voltage related')->count();
            $supplyFailureRelatedComplaint = DB::table('complaint_master as cm')->join('complaint_assigned as ca','cm.id','=','ca.complaint_id')->where('ca.assigned_user_id',$userId)->where('category', 'Supply Failure related')->count();
            $transformerRelatedComplaint = DB::table('complaint_master as cm')
            ->join('complaint_assigned as ca','cm.id','=','ca.complaint_id')
            ->where('ca.assigned_user_id', $userId)->where('category', 'Transformer related')->count();
            $ctptRelatedComplaint = DB::table('complaint_master as cm')
            ->join('complaint_assigned as ca','cm.id','=','ca.complaint_id')
            ->where('ca.assigned_user_id', $userId)->where('category', 'CTPT related')->count();
            $lineRelatedComplaint = DB::table('complaint_master as cm')
            ->join('complaint_assigned as ca','cm.id','=','ca.complaint_id')
            ->where('ca.assigned_user_id', $userId)->where('category', 'Line related')->count();
            $poleRelatedComplaint = DB::table('complaint_master as cm')
            ->join('complaint_assigned as ca','cm.id','=','ca.complaint_id')
            ->where('ca.assigned_user_id', $userId)->where('category', 'Pole related')->count();
            $serviceConnectionRelatedComplaint = DB::table('complaint_master as cm')
            ->join('complaint_assigned as ca','cm.id','=','ca.complaint_id')
            ->where('ca.assigned_user_id', $userId)->where('category', 'Service connection related')->count();
            $billingRelatedComplaint = DB::table('complaint_master as cm')
            ->join('complaint_assigned as ca','cm.id','=','ca.complaint_id')
            ->where('ca.assigned_user_id', $userId)->where('category', 'Billing related')->count();
            $meterRelatedComplaint = DB::table('complaint_master as cm')
            ->join('complaint_assigned as ca','cm.id','=','ca.complaint_id')
            ->where('ca.assigned_user_id', $userId)->where('category', 'Meter related')->count();
            $newConnectionRelatedComplaint = DB::table('complaint_master as cm')
            ->join('complaint_assigned as ca','cm.id','=','ca.complaint_id')
            ->where('ca.assigned_user_id', $userId)->where('category', 'New connection')->count();
            $disconnectionRelatedComplaint = DB::table('complaint_master as cm')
            ->join('complaint_assigned as ca','cm.id','=','ca.complaint_id')
            ->where('ca.assigned_user_id', $userId)->where('category', 'Disconnection or not in use')->count();
            $attributeChangeRelatedComplaint = DB::table('complaint_master as cm')
            ->join('complaint_assigned as ca','cm.id','=','ca.complaint_id')
            ->where('ca.assigned_user_id', $userId)->where('category', 'Attribute change')->count();
            $singleClickComplaint = DB::table('complaint_master as cm')
            ->join('complaint_assigned as ca','cm.id','=','ca.complaint_id')
            ->where('ca.assigned_user_id', $userId)->where('category', 'Single Click Complaint')->count();
            $otherComplaint = DB::table('complaint_master as cm')
            ->join('complaint_assigned as ca','cm.id','=','ca.complaint_id')
            ->where('ca.assigned_user_id', $userId)->where('category', 'Others')->count();                       
             
        }
        $totalPendingComplaint = DB::table('complaint_master')->where('complain_status', 2)->count();
        $totalAttendedComplaint = DB::table('complaint_master')->where('complain_status', 3)->count();
        $totalClosedComplaint = DB::table('complaint_master')->where('complain_status', 4)->count();
        $totalEnquiriesComplaint = DB::table('complaint_master')->where('is_grievance', 2)->count();
        
        return view('welcome', compact('totalComplaint','totalPendingComplaint',
                'totalAttendedComplaint','totalClosedComplaint','totalTodayComplaint','totalAssignedComplaint','voltageRelatedComplaint',
                'supplyFailureRelatedComplaint','transformerRelatedComplaint','ctptRelatedComplaint','lineRelatedComplaint',
                'poleRelatedComplaint','serviceConnectionRelatedComplaint','billingRelatedComplaint',
                'meterRelatedComplaint','newConnectionRelatedComplaint','disconnectionRelatedComplaint',
                'attributeChangeRelatedComplaint','singleClickComplaint','otherComplaint','totalEnquiriesComplaint'));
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

    public function getTotalCategoryWiseSDOTotal(Request $request){
        $totalCategoryComplaint = DB::table('complaint_master')->where('category', $request->query('cat'))->get();
        $groupedBySDO = $totalCategoryComplaint->groupBy('sdo_code');
        
        //dd($groupedBySDO);
        return view('cattegory-wise-sdo-detail', compact('groupedBySDO'));
    }

    public function logout()
    {
        Auth::logout();
        return redirect()->route('login');
    }
}
