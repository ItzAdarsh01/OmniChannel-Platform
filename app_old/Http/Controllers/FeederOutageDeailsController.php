<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\Dgvclapi;

class FeederOutageDeailsController extends Controller
{

    public function feederOutageJson()
    {
        $outageData = (new Dgvclapi)->fetchAllFeederOutage() ?? [];
        return response()->json($outageData);
    }

    public function feederOutageDetails()
    {
        $outageData = (new Dgvclapi)->fetchAllFeederOutage() ?? [];
         //dd($outageData);
        $counts = [
                    'Maintenance' => 0,
                    'Fault' => 0,
                    'Safety_Reason' => 0,
                    'Tree_Cutting' => 0,
                    'Cable_Work' => 0,
                    'Shutdown' => 0,
                    'Other/Unknown' => 0,
                ];
         foreach ($outageData as $item) 
            {
                $ivr = trim($item['IVRReason'] ?? '');
                if ($ivr) {
                    if (stripos($ivr, 'maintenance') !== false) {
                        $counts['Maintenance']++;
                    } elseif (stripos($ivr, 'fault') !== false) {
                        $counts['Fault']++;
                    } elseif (stripos($ivr, 'safety') !== false || stripos($ivr, 'load') !== false) {
                        $counts['Safety_Reason']++;
                    } elseif (stripos($ivr, 'tree') !== false) {
                        $counts['Tree_Cutting']++;
                    } elseif (stripos($ivr, 'cable') !== false) {
                        $counts['Cable_Work']++;
                    } elseif (stripos($ivr, 'shutdown') !== false) {
                        $counts['Shutdown']++;
                    } else {
                        $counts['Other/Unknown']++;
                    }
                } else {
                    $counts['Other/Unknown']++;
                }
            }
        return view('feederoutage.feederoutagedetails', ['outages' => $outageData, 'counts' => $counts]);
    }

    public function feederOutageDetails1()
    {
        // $apiData = (new Dgvclapi)->fetchAllFeederOutage();
        $apiData = [];
        
        if (!is_array($apiData) || empty($apiData))
        {
            $customData = []; // Safe fallback
        } 
        else {
                
                $customData = collect($apiData)->map(function ($item) {
                    return [
                        'feederCode' => $item['FeederCode'] ?? 'N/A',
                        'reason'     => ucfirst($item['IVRReason'] ?? 'Unknown'),
                        'fromTime'   => $item['FromTime'] ?? 'Not Provided',
                        'toTime'     => $item['ToTime'] ?? 'Not Provided',
                    ];
                })->toArray();
            }

        return $customData;                         
    }
}
