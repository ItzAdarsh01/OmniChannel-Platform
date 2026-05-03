<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use DB;

class GpsTrackingController extends Controller
{
    public function index()
    {
        return view('gps.gps_tracking');
    }

    public function getVehicleLocation(Request $request)
    {
        $vehicleRegNo = $request->input('vehicle_reg_no');
        // dd($vehicleRegNo);
        
        if (empty($vehicleRegNo)) {
            return response()->json([
                'success' => false,
                'message' => 'Please enter Vehicle number'
            ]);
        }

        try {
            // Make API call to get vehicle data
            $response = Http::withHeaders([
                'TGToken' => '9645cb74-4725-4826-ae79-21392efbfdf0',
                'Content-Type' => 'application/json'
            ])->get('https://www.gaddi24.com/api/v1/TokenizedReports/Vehicle/LiveData');

            if ($response->successful()) {
                $vehicles = $response->json();
                
                // Search for the vehicle by registration number
                $foundVehicle = null;
                foreach ($vehicles as $vehicle) {
                    if (strtoupper($vehicle['RegNo']) === strtoupper($vehicleRegNo)) {
                        $foundVehicle = $vehicle;
                        break;
                    }
                }

                if ($foundVehicle) {
                    return response()->json([
                        'success' => true,
                        'data' => [
                            'vehicle_id' => $foundVehicle['VehicleId'],
                            'vehicle_name' => $foundVehicle['VehicleName'],
                            'reg_no' => $foundVehicle['RegNo'],
                            'latitude' => $foundVehicle['Latitude'],
                            'longitude' => $foundVehicle['Longitude'],
                            'speed' => $foundVehicle['Speed'],
                            'vehicle_state' => $foundVehicle['VehicleStateName'],
                            'last_update' => $foundVehicle['DateTimeOfLog'],
                            'battery_voltage' => $foundVehicle['BatteryVoltage'],
                            'gps_status' => $foundVehicle['GPSStatus'],
                            'ignition_on' => $foundVehicle['IgnitionOn']
                        ]
                    ]);
                } else {
                    return response()->json([
                        'success' => false,
                        'message' => 'Vehicle not found with registration number: ' . $vehicleRegNo
                    ]);
                }
            } else {
                return response()->json([
                    'success' => false,
                    'message' => 'Failed to fetch vehicle data from API'
                ]);
            }
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error: ' . $e->getMessage()
            ]);
        }
    }

    public function getVehicleByUser(Request $request)
    {
        try {
            $circle_code = $request->get('circle_code');
            $division_code = $request->get('division_code');
            $subdivision_code = $request->get('subdivision_code');           

            // Find user by username
            $user = DB::table('user_extended as ue')
                        ->join('users as u', 'ue.user_id', '=', 'u.id')
                        ->select('u.vehicle_no', 'u.name',)
                        ->where('ue.co_code', $circle_code)
                        ->where('ue.do_code', $division_code)
                        ->where('ue.sdo_code', $subdivision_code)
                        ->where('ue.type',11)  // for FRT
                        ->first();

            if (!$user) {
                return response()->json([
                    'success' => false,
                    'message' => 'No user found for the selected area'
                ]);
            }

            if (!$user->vehicle_no) {
                return response()->json([
                    'success' => false,
                    'message' => 'No vehicle number registered in this area'
                ]);
            }

            return response()->json([
                'success' => true,
                'data' => [
                    'vehicle_no' => $user->vehicle_no,
                    'user_name' => $user->name,
                ]
            ]);

        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to get vehicle number: ' . $e->getMessage()
            ]);
        }
    }
}