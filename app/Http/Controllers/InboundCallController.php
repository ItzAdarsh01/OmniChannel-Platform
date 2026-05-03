<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Str;
use DB, Session;
use Auth;
use Carbon;

class InboundCallController extends Controller
{
    public function getIncomingCall()
    {
        $url = "http://49.50.73.170/cyserve/vicidial_live_agents_api.php";

        try {
            $ch = curl_init($url);
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
            curl_setopt($ch, CURLOPT_TIMEOUT, 5);

            $response = curl_exec($ch);

            if (curl_errno($ch)) {
                return response()->json([
                    'has_call' => false,
                    'error' => curl_error($ch)
                ]);
            }

            curl_close($ch);

            $data = json_decode($response, true);

            return response()->json($data);

        } catch (\Exception $e) {
            return response()->json([
                'has_call' => false,
                'error' => $e->getMessage()
            ]);
        }
    }
}