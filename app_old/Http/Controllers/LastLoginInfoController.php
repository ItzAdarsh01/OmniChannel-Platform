<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Auth,DB;

class LastLoginInfoController extends Controller
{
    public function index(Request $request){
       
        $query = DB::table('users as us')
            ->leftJoin('user_extended as ue', 'us.id','=','ue.user_id')
           // ->leftJoin('location_master as lm_co', 'ue.co_code', '=', 'lm_co.co_code')
            //->leftJoin('location_master as lm_do', 'ue.do_code', '=', 'lm_do.do_code')
            ->leftJoin('location_master as lm_sdo', 'ue.sdo_code', '=', 'lm_sdo.sdo_code')
            ->whereNotIn('us.role_id', [1,2,4])
            ->distinct('us.id')
            ->select([
                'us.*',
                'ue.*',
                'lm_sdo.sdo_name',
                DB::raw("DATE_FORMAT(us.last_login, '%d/%m/%Y %H:%i:%s') as last_login")
            ]);
        if ($request->coname) {
            $query->where('ue.co_code', $request->coname);
        }
        if ($request->doname) {
            $query->where('ue.do_code', $request->doname);
        }
        if ($request->sdoname) {
            $query->where('ue.sdo_code', $request->sdoname);
        }
        if ($request->filled('roleid')) {
            $query->where('us.role_id', $request->roleid);
        }
        if ($request->filled('login_status')) {
            $query->where('us.login_status', $request->login_status);
        }
        if ($request->commobile) {
            $query->where('us.name', $request->commobile)->orwhere('us.email', $request->commobile);
        }

        $userLastLogin= $query->paginate(10);
        $userRole = DB::table('role')->whereNotIn('role', ['Admin', 'Agent', 'User'])->get();
        return view('last-login-list',compact('userLastLogin','userRole'));
    }

    // Excel Report
    public function exportUser(Request $request)
        {
            // Apply filters just like in the index method
            $query = DB::table('users as us')
                    ->leftJoin('user_extended as ue', 'us.id','=','ue.user_id')
                    ->select([
                        'us.*',
                        'ue.*',
                        DB::raw("DATE_FORMAT(us.last_login, '%d/%m/%Y %H:%i:%s') as last_login")
                    ]);
            if ($request->coname) {
                $query->where('ue.co_code', $request->coname);
            }
            if ($request->doname) {
                $query->where('ue.do_code', $request->doname);
            }
            if ($request->sdoname) {
                $query->where('ue.sdo_code', $request->sdoname);
            }
            if ($request->filled('roleid')) {
                $query->where('us.role_id', $request->roleid);
            }
            if ($request->filled('login_status')) {
                $query->where('us.login_status', $request->login_status);
            }
            if ($request->commobile) {
                $query->where('us.name', $request->commobile)->orwhere('us.email', $request->commobile);
            }

            $this->userLastLogin = $query->get(); 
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
            
            $data = $this->userLastLogin->map(function ($userData) use ($locationsByCo, $locationsByDo, $locationsBySdo) {
                if(!empty($userData->last_login)){
                    $text = 'Offline';
                }else{
                    $text = 'Never Logged In';
                }
                $status = match ((int) $userData->login_status) {
                    1 => 'Online',
                    0 => $text,
                    default => 'Unknown',
                };
                return [
                    'User Name' => $userData->name,
                    'Email ID' => $userData->email ?? 'N/A',
                    'Last Login IP' => $userData->ip ?? 'N/A',
                    'Last Login Time' => $userData->last_login ?? 'N/A',
                    'Circle Name' => $locationsByCo[$userData->co_code]->co_name ?? 'N/A',
                    'Division Name' => $locationsByDo[$userData->co_code][$userData->do_code]->do_name ?? 'N/A',
                    'Sub Division Name' => $locationsBySdo[$userData->co_code][$userData->do_code][$userData->sdo_code]->sdo_name ?? 'N/A',
                    'Status' => $status,
                ];
            });
            
            return (new \Rap2hpoutre\FastExcel\FastExcel($data))->download('user_list.xlsx');
        }
}
