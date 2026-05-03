<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use PhpOffice\PhpSpreadsheet\IOFactory;
use App\Services\Dgvclapi;

class RosterController extends Controller
{
    //  Upload Page
    public function index()
    {
        $processes = DB::table('processes as p')
        ->leftJoin('agents as a', 'a.process_id', '=', 'p.id')
        ->select('p.id', 'p.name', DB::raw('COUNT(a.id) as total'))
        ->groupBy('p.id', 'p.name')
        ->get();

        // dd($processes);
        // $skills = DB::table('skills')->get();
        // $shifts = DB::table('shifts')->get();

        return view('roster.attendanceroster', compact('processes'));
    }

    public function saveAgent(Request $req)
    {
        DB::table('agents')->insert([
            'name' => $req->name,
            'process_id' => $req->process,
            'skills' => $req->skills,
            'gender' => $req->gender,
            'created_at' => now()
        ]);

        return response()->json(['status' => true]);
    }

    public function getAgents()
    {
        $data = DB::table('agents')
            ->join('processes', 'agents.process_id', '=', 'processes.id')
            ->select('agents.*', 'processes.name as process')
            ->get();

        return response()->json($data);
    }

    public function addSingle(Request $req)
    {
        $rosterId = DB::table('rosters')->insertGetId([
            'agent_id' => $req->agent_id,
            'shift' => $req->shift,
            'week_off_count' => $req->week_off,
            'start_date' => $req->start_date,
            'created_at' => now()
        ]);

        // create 7 days
        for ($i = 0; $i < 7; $i++) {
            DB::table('roster_days')->insert([
                'roster_id' => $rosterId,
                'date' => date('Y-m-d', strtotime($req->start_date . " +$i days")),
                'status' => null,
                'created_at' => now()
            ]);
        }

        return response()->json(['status' => true]);
    }

    public function addBulk(Request $req)
    {
        foreach ($req->agent_ids as $agentId) {

            $rosterId = DB::table('rosters')->insertGetId([
                'agent_id' => $agentId,
                'shift' => $req->shift,
                'week_off_count' => $req->week_off,
                'start_date' => $req->start_date,
                'created_at' => now()
            ]);

            for ($i = 0; $i < 7; $i++) {
                DB::table('roster_days')->insert([
                    'roster_id' => $rosterId,
                    'date' => date('Y-m-d', strtotime($req->start_date . " +$i days")),
                    'status' => null,
                    'created_at' => now()
                ]);
            }
        }

        return response()->json(['status' => true]);
    }

    public function getRoster()
    {
        $data = DB::table('rosters')
            ->join('agents', 'rosters.agent_id', '=', 'agents.id')
            ->join('processes', 'agents.process_id', '=', 'processes.id')
            ->select('rosters.*', 'agents.name', 'agents.skills', 'agents.gender', 'processes.name as process')
            ->get();

        foreach ($data as $row) {
            $row->days = DB::table('roster_days')
                ->where('roster_id', $row->id)
                ->get();
        }

        return response()->json($data);
    }

    public function updateCell(Request $req)
    {
        DB::table('roster_days')
            ->where('roster_id', $req->roster_id)
            ->where('date', $req->date)
            ->update([
                'status' => $req->status
            ]);

        return response()->json(['status' => true]);
    }
        public function forecasting()
        {
            $forecastData = DB::table('forecasts')->get();
            // dd($forecastData);
            return view('roster.forecasting', compact('forecastData'));
        }
        public function store(Request $request)
        {
        $request->validate([
            'campaign' => 'required',
            'channel' => 'required',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
            'seasonality_factor' => 'required|numeric',
            'peak_hour' => 'required',
            'total_volume' => 'required|numeric',
            'avg_daily_volume' => 'required|numeric',
            'peak_volume' => 'required|numeric',
        ]);

        $apiData = app()->make(\App\Services\Dgvclapi::class)
                        ->getCallVolume($request->start_date, $request->end_date);
                        // dd($apiData);
        $actual_volume = (!$apiData['error']) ? $apiData['total_calls'] : 0;

        DB::table('forecasts')->insert([
            'campaign' => $request->campaign,
            'channel' => $request->channel,
            'start_date' => $request->start_date,
            'end_date' => $request->end_date,
            'seasonality_factor' => $request->seasonality_factor,
            'peak_hour' => $request->peak_hour,
            'total_volume' => $request->total_volume,
            'avg_daily_volume' => $request->avg_daily_volume,
            'peak_volume' => $request->peak_volume,
            'actual_volume' => $actual_volume ?? 0,
            'created_at' => now()
        ]);
        return redirect()->back()->with('success', 'Forecast saved successfully');
        }
}