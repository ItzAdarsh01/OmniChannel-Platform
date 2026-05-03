<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\ComplaintMaster;
use Illuminate\Support\Facades\Validator;
class ComplaintsController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        try {
            $complaints = ComplaintMaster::all();
            return response()->json([
                'success' => true,
                'status_code' => 200,
                'message' => 'Complaints fetched successfully',
                'data' => $complaints
            ], 200);
        } catch (\Exception $e) {
            // dd($e);
            return response()->json([
                'status_code' => 500,
                'success' => false,
                'message' => 'Error fetching complaints',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Show the form for creating a new resource.
     */
    // public function create()
    // {
    //     //
    // }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'complain_type_id' => 'required|integer',
            'complain_no' => 'required|string|unique:complaint_master,complain_no',
            'complainant_name' => 'required|string',
            'complain_date' => 'required|date',
            'complain_status' => 'required|string',
            'mobile_no' => 'required|string|max:10',
            'complain_type' => 'required|string',
        ]);

        // If validation fails, return errors
        if ($validator->fails()) {
            return response()->json([
                'status_code' => 422,
                'success' => false,
                'message' => 'Validation error',
                'errors' => $validator->errors()
            ], 422);
        }
 
       // Insert complaint into database
        try {
            $complaint = ComplaintMaster::create([
                
                'complain_type_id' => $request->complain_type_id,
                'description' => $request->description,
                'complain_no' => $request->complain_no,
                'consumer_no' => $request->consumer_no,
                'ho_code' => $request->ho_code,
                'co_code' => $request->co_code,
                'do_code' => $request->do_code,
                'sdo_code' => $request->sdo_code,
                'complainant_name' => $request->complainant_name,
                'complain_date' => $request->complain_date,
                'complain_status' => $request->complain_status,
                'complain_close_date' => $request->complain_close_date,
                'closing_comment' => $request->closing_comment,
                'closed_by' => $request->closed_by,
                'exact_location' => $request->exact_location,
                'mobile_no' => $request->mobile_no,
                'sender_device_id' => $request->sender_device_id,
                'closed_by_type' => $request->closed_by_type,
                'photo_filename_one' => $request->photo_filename_one,
                'latitude' => $request->latitude,
                'longitude' => $request->longitude,
                'is_at_location' => $request->is_at_location ?? false,
                'complain_type' => $request->complain_type,
                'closing_photo_filename_one' => $request->closing_photo_filename_one,
                'user_master_id' => $request->user_master_id,
            ]);

            return response()->json([
                'status_code' => 201,
                'success' => true,
                'message' => 'Complaint registered successfully',
                'data' => $complaint
            ], 201);
        } catch (\Exception $e) {
            return response()->json([
                'status_code' => 500,
                'success' => false,
                'message' => 'Error registering complaint',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
{
    try {

        // Find the complaint by ID or return a 404 response
        $complaint = ComplaintMaster::find($id);

      
        if (!$complaint) {
            return response()->json([
                'status_code' => 404,
                'success' => false,
                'message' => 'Complaint not found',
            ], 404);
        }

        return response()->json([
            'status_code' => 200,
            'success' => true,
            'message' => 'Complaint fetched successfully',
            'data' => $complaint
        ], 200);
    } catch (\Exception $e) {
        return response()->json([
            'status_code' => 500,
            'success' => false,
            'message' => 'Error fetching complaint',
            'error' => $e->getMessage()
        ], 500);
    }
}


    /**
     * Show the form for editing the specified resource.
     */
    // public function edit(string $id)
    // {
    //     //
    // }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
{
    try {
        // Find complaint by ID
        $complaint = ComplaintMaster::find($id);

        if (!$complaint) {
            return response()->json([
                'status_code' => 404,
                'success' => false,
                'message' => 'Complaint not found'
            ], 404);
        }
        // Validate input
        $validator = Validator::make($request->all(), [
            'complain_type_id' => 'sometimes|integer',
            'complain_no' => 'string|unique:complaint_master,complain_no,' . $id,
            'complainant_name' => 'sometimes|string',
            'complain_date' => 'sometimes|date',
            'complain_status' => 'sometimes|string',
            'mobile_no' => 'sometimes|string|max:10',
            'complain_type' => 'sometimes|string',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status_code' => 422,
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $validator->errors()
            ], 422);
        }

        // Update complaint details
        $complaint->update($request->all());

        return response()->json([
            'status_code' => 200,
            'success' => true,
            'message' => 'Complaint updated successfully',
            'data' => $complaint
        ], 200);
    } catch (\Exception $e) {
        return response()->json([
            'status_code' => 500,
            'success' => false,
            'message' => 'Error updating complaint',
            'error' => $e->getMessage()
        ], 500);
    }
}

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
{
    try {
        // Find complaint by ID
        $complaint = ComplaintMaster::find($id);

        if (!$complaint) {
            return response()->json([
                'status_code' => 404,
                'success' => false,
                'message' => 'Complaint not found'
            ], 404);
        }

        // Delete the complaint
        $complaint->delete();

        return response()->json([
            'status_code' => 200,
            'success' => true,
            'message' => 'Complaint deleted successfully'
        ], 200);
    } catch (\Exception $e) {
        return response()->json([
            'status_code' => 500,
            'success' => false,
            'message' => 'Error deleting complaint',
            'error' => $e->getMessage()
        ], 500);
    }
}

}
