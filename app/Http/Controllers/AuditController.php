<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use DataTables;
use Illuminate\Support\Facades\Log;
use App\Exports\CrmLogsReportExport;
use Maatwebsite\Excel\Facades\Excel;
use DateTime;

class AuditController extends Controller
{
    public function emailsmslogs(Request $request)
    {

        $query =DB::table('email_sms_logs');
        if ($request->from_date && $request->to_date) {
            // $from = date('Y-m-d', strtotime($request->from_date)) . ' 00:00:00';
            // $to = date('Y-m-d',strtotime($request->to_date)) . ' 23:59:59';
            $from = DateTime::createFromFormat('d/m/Y', $request->from_date)->format('Y-m-d').' 00:00:00';
            $to   = DateTime::createFromFormat('d/m/Y', $request->to_date)->format('Y-m-d') . ' 23:59:59';
            $query->whereBetween('created_at', [$from, $to]);
        }
        $emailsmslogs = $query->orderBy('id','desc')->paginate(10);
        return view('logs.emailsmslogs',compact('emailsmslogs'));
    }

    public function crmlogs()
    {
        $crmlogs = DB::table('crm_logs')
            ->leftJoin('users', 'crm_logs.user_id', '=', 'users.id')
            ->select('crm_logs.*', 'users.name as username')
            ->get();
        return view('logs.crmlogs',compact('crmlogs'));
    }
    public function crmLogsAjax(Request $request){

        Log::info('CRM Logs Get Start:');
        if ($request->ajax()) {
            $data =DB::table('crm_logs')
                    ->leftJoin('users', 'crm_logs.user_id', '=', 'users.id')
                    ->select('crm_logs.*', 'users.name as username')
                    ->get();
            return Datatables::of($data)
                ->addIndexColumn()
                ->make(true);
        Log::info('CRM Logs Get Inside the if condition:');
        }
        Log::info('CRM Logs Get End:');
        
        return view('logs.crmlogs');
    }
    public function exportCrmLogs(Request $request)
    {
        $query = DB::table('crm_logs')
        ->leftJoin('users', 'crm_logs.user_id', '=', 'users.id')
        ->select('crm_logs.*', 'users.name as username');

        if ($request->has('from_date') && $request->from_date) {
            $from = \Carbon\Carbon::createFromFormat('d/m/Y', $request->from_date)->format('Y-m-d');
            $query->whereDate('crm_logs.created_at', '>=', $from);
        }
    
        if ($request->has('to_date') && $request->to_date) {
            $to = \Carbon\Carbon::createFromFormat('d/m/Y', $request->to_date)->format('Y-m-d');
            $query->whereDate('crm_logs.created_at', '<=', $to);
        }

        $crmlogs = $query->get();
        return Excel::download(new CrmLogsReportExport($crmlogs), 'crm_logs_report.xlsx');


    }
    //7 july- adarsh
    public function dgvclApiLogs(Request $request)
    {
        $query =DB::table('crm_thirdparty_api_logs');
            if ($request->from_date && $request->to_date) {
                $from = DateTime::createFromFormat('d/m/Y', $request->from_date)->format('Y-m-d').' 00:00:00';
                $to   = DateTime::createFromFormat('d/m/Y', $request->to_date)->format('Y-m-d') . ' 23:59:59';
                $query->whereBetween('created_at', [$from, $to]);
            }
            $apilogs = $query->orderBy('id','desc')->paginate(10);
            $baseUrl = config('app.url');
            return view('logs.dgvcl_api_logs',compact('apilogs','baseUrl'));
        
    }
}
