<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use DB;

class MobileAppVersionController extends Controller
{
    public function mobileAppVersion()
    {
        $version = DB::table('mobile_app_version')
        ->value('mobile_app_version');

    return response()->json([
        'success' => true,
        'status code' =>200,
        'version' => $version,
    ]);
    }
}
