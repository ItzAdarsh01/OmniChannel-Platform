<?php 

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AppVersionController extends Controller
{
    public function checkVersion(Request $request)
    {
        $platform = $request->query('platform'); 
        // Example version data (this can be stored in DB or config file)
        $versions = [
            'android' => [
                'latest_version' => '1.0.0',
                'minimum_supported_version' => '1.0.0',
                'force_update' => true,
                'store_url' => 'https://play.google.com/store/apps/details?id=com.app.dgvcl'
            ],
            'ios' => [
                'latest_version' => '1.0.0',
                'minimum_supported_version' => '1.0.0',
                'force_update' => false,
                'store_url' => 'https://apps.apple.com/in/app/dgvcl/id6745589464'
            ]
        ];

        if (!isset($versions[$platform])) {
            return response()->json([
                'status' => false,
                'message' => 'Invalid platform'
            ], 400);
        }

        return response()->json([
            'status' => true,
            'data' => array_merge(
                ['platform' => $platform],
                $versions[$platform],
                ['update_message' => 'Please update the app to continue.']
            )
        ]);
    }
}
