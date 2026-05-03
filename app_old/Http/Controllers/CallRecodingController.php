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
    public function index($mobile){
        $funcall = new Dgvclapi();
        $data = $funcall->getConsumerRecodingCall($mobile);
        if($data){
            return response()->json([
                'status' => 'success',
                'recoding' => $data,
                'message' => 'Data recieved.',
            ], 200);
        }else{
            return response()->json([
                'status' => 'error',
                'message' => 'Invalid OTP.',
            ], 401);
        }
        return $data;
    }
}