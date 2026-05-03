<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Location_master; 
use App\Models\FrtAreaDetail;
use App\Models\Module;
use App\Models\Userpermission;
use Illuminate\Support\Facades\Validator;
use Auth, DB;

class AreaController extends Controller
{
    public function addarea()
    {
        $userid=Auth::user()->id;
        $moduleid = Module::where('module_name', 'add area')->first()->id ?? null;
        $userPermissions = UserPermission::where('user_id', $userid)->where('module_id', $moduleid)->first();

    $canAddArea = false;
    if ($userPermissions && $userPermissions->add == 1) {
        $canAddArea = true;
    }

        return view('area.addarea',compact('canAddArea'));
    }
    public function areaupdate()
    {
        $userid=Auth::user()->id;
        $moduleid = Module::where('module_name', 'update area')->first()->id ?? null;
        $userPermissions = UserPermission::where('user_id', $userid)->where('module_id', $moduleid)->first();

    $canUpdateArea = false;
    if ($userPermissions && $userPermissions->edit == 1) {
        $canUpdateArea = true;
    }
        return view('area.areaupdate',compact('canUpdateArea'));
    }
    
    public function getHoNames()
    {
        $hoNames = Location_master::distinct()->pluck('ho_name','ho_code');
        // $hoNames = Location_master::select('ho_name','ho_code')->distinct()->get();
        return response()->json($hoNames);
    }

    public function getCoNames($ho_code=null)
{
    // Query to get distinct co_code and co_name based on ho_code
    $coNames = Location_master::select('co_code', 'co_name')
                              ->distinct()
                              ->pluck('co_name', 'co_code');  // Pluck co_name with co_code as key

                            //   dd($coNames);
    // Return the response as JSON
    return response()->json($coNames);
}


public function getDoNames($co_code)
{
    // Query to get distinct do_code and do_name based on co_code
    $doNames = Location_master::where('co_code', $co_code)
                              ->select('do_code', 'do_name')
                              ->distinct()
                              ->pluck('do_name', 'do_code');  // Pluck do_name with do_code as key

    // Return the response as JSON
    return response()->json($doNames);
}


public function getSdoNames($co_code,$do_code)
    {
        //     $query = Location_master::where('do_code', $do_code)
        //     ->select('sdo_code', 'sdo_name')
        //     ->distinct();

        // // SQL with binding value
        // $sql = $query->toSql();
        // $bindings = $query->getBindings();

        // // Replace `?` with actual values
        // foreach ($bindings as $binding) {
        //     $binding = is_numeric($binding) ? $binding : "'$binding'";
        //     $sql = preg_replace('/\?/', $binding, $sql, 1);
        // }

        // echo $sql;
            
        $sdoNames = Location_master::where('co_code', $co_code)
        ->where('do_code', $do_code)
        ->select('sdo_code', 'sdo_name')
        ->distinct()
        ->pluck('sdo_name', 'sdo_code');

        return response()->json($sdoNames);
    }
    public function getSdoNamesForListFilter($do_code)
    {
        
        $sdoNames = Location_master::where('do_code', $do_code)->select('sdo_code','sdo_name')->distinct()->pluck('sdo_name','sdo_code');
        return response()->json($sdoNames);
    }
    public function getDistricts($sdo_code)
    {
        $districts = Location_master::where('sdo_code', $sdo_code)->select('district')->distinct()->pluck('district');
        return response()->json($districts);
    }

    public function getTalukas($district)
    {
        $talukas = Location_master::where('district', $district)->select('taluka')->distinct()->pluck('taluka');
        return response()->json($talukas);
    }

    public function getAreas($taluka)
    {
        $areas = Location_master::where('taluka', $taluka) ->select('id', 'area')->distinct()->get();
        return response()->json($areas);
    }

    public function getAreaDetails($area_id)
    {
    $details = FrtAreaDetail::where('area_id', $area_id)->get();
    //dd($details);
    return response()->json($details);
    }

    public function insertAreaDetails(Request $request) {
        $validator = Validator::make($request->all(), [
            // 'area_id' => 'required',
            'frt_mobile' => ['required', 'regex:/^[0-9]{10}$/'],
            'je_mobile' => ['required', 'regex:/^[0-9]{10}$/'],
            'ae_mobile' => ['required', 'regex:/^[0-9]{10}$/'],
            'ee_mobile' => ['required', 'regex:/^[0-9]{10}$/'],
            'see_mobile' => ['required', 'regex:/^[0-9]{10}$/'],
            'sdo_number' => ['required', 'regex:/^[0-9]{10}$/'],
            'chief_engineer_number' => ['required', 'regex:/^[0-9]{10}$/'],
            // 'area_name' => 'required',
        ], [
            'frt_mobile.regex' => 'The Frt Mobile must be 10 digits.',
            'je_mobile.regex' => 'The JE Mobile must be 10 digits.',
            'ae_mobile.regex' => 'The AE Mobile must be 10 digits.',
            'ee_mobile.regex' => 'The EE Mobile must be 10 digits.',
            'see_mobile.regex' => 'The SEE Mobile must be 10 digits.',
            'sdo_number.regex' => 'The SDO Mobile must be 10 digits.',
            'chief_engineer_number.regex' => 'The Chief Engineer Mobile must be 10 digits.',
            // 'area_name.required' => 'Please provide area name.',
        ]);
    

        if ($validator->fails()) {
            return response()->json([
                'errors' => $validator->errors()
            ], 422);
        }

        // Loop through the array of area IDs and create an entry for each
    foreach ($request->areas_id as $area_id) {
        FrtAreaDetail::create([
            'area_id' => $area_id,  // Insert each selected area ID
            'frt_number' => $request->frt_mobile,
            'je_number' => $request->je_mobile,
            'ae_number' => $request->ae_mobile,
            'ee_number' => $request->ee_mobile,
            'se_number' => $request->see_mobile,
            'sdo_no' => $request->sdo_number,
            'chief_engineer_no' => $request->chief_engineer_number,
        ]);
    }
  
        return response()->json(['message' => 'Area details inserted successfully']);
    }
    public function updateFrtAreaDetail(Request $request, $id)
{

    $area = FrtAreaDetail::where('area_id', $id)->firstOrFail(); // Find the record by Area ID
    $area->frt_number = $request->frt_number;
    $area->je_number = $request->je_number;
    $area->ae_number = $request->ae_number;
    $area->ee_number = $request->ee_number;
    $area->se_number = $request->se_number;
    $area->save();

    return response()->json(['success' => true, 'message' => 'Area updated successfully']);
}

public function getHO()
{
    $hos = Location_master::distinct()->get();

}
public function getSdoListByArea($area)
{
    $sdoNames = DB::table('location_master')
        ->where('area', $area)
        ->select('sdo_code', 'sdo_name') 
        ->get();

        // dd($sdoNames);

    return response()->json($sdoNames);
}

}
