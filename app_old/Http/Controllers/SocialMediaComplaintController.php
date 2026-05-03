<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Ticket;
use Illuminate\Support\Facades\Validator;

class SocialMediaComplaintController extends Controller
{
    public function index()
    {
        $tickets = Ticket::paginate(10);
        return view('complaint.socialmediacomplaint',['tickets' => $tickets]);
    }

    public function replyFormDetails(Request $request)
    {
        //dd($request->all());
         $messages = [
            'reply_message.required' => 'Please Enter Reply Message before Submit.',
        ];

        $validator = Validator::make($request->all(),[
            'reply_message' =>'required|string',
        ],$messages);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => $validator->errors()->first(),
                'errors' => $validator->errors()
            ], 422);
        }

        try{
            Ticket::where('complain_no', $request->complain_no)
            ->update([
                'reply_message' => $request->reply_message
            ]);

             return response()->json([
                'success' => true,
                'message' =>  'Details Submitted Successfully',
            ], 201);

        }
        catch (\Exception $e) {
                return response()->json([
                    'success' => false,
                    'message' => 'Error sending reply message',
                    'error' => $e->getMessage()
                ], 500);
            }
    }
}
