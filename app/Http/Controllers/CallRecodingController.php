<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\Dgvclapi;
use Illuminate\Support\Str;
use DB, Session;
use Auth;
use Carbon;

class CallRecodingController extends Controller
{
    public function index($mobile)
    {
        try {
            $funcall = new Dgvclapi();
            $recordings = $funcall->getConsumerRecodingCall($mobile);

            if (!empty($recordings)) {

                return response()->json([
                    'status'   => 'success',
                    'recoding' => [
                        'data' => $recordings
                    ],
                    'message'  => 'Recording data fetched successfully'
                ], 200);
            }

            return response()->json([
                'status'  => 'error',
                'message' => 'No recordings found'
            ], 200);

        } catch (\Exception $e) {

            return response()->json([
                'status'  => 'error',
                'message' => 'Something went wrong',
                'error'   => $e->getMessage() // optional debug
            ], 500);
        }
    }
}