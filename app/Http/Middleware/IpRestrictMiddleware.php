<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class IpRestrictMiddleware
{
    public function handle(Request $request, Closure $next)
    {
        // Allowed IP addresses from .env
        $allowedIps = array_map('trim', explode(',', env('ALLOWED_IPS', '')));
return response()->json([
        'client_ip'        => $request->ip(),
        'x_forwarded_for'  => $request->header('x-forwarded-for'),
        'x_real_ip'        => $request->header('x-real-ip'),
        'remote_addr'      => $request->server('REMOTE_ADDR'),
        'server_ip'        => getHostByName(getHostName()),
    ]);
        $user = Auth::user();
        // Apply restriction only for user ID 4
        if ($user && (int)$user->role_id === 4) {
            if (!in_array($request->ip(), $allowedIps)) {
                return response()->json([
                    'error' => 'Forbidden: IP not allowed for this user'
                ], 403);
            }
        }

        return $next($request);
    }
    // public function handle(Request $request, Closure $next)
    // {
    //     // Allowed IP addresses from .env
    //     $allowedIps = array_map('trim', explode(',', env('ALLOWED_IPS', '')));
    //     $publicIp = session('client_ip');
    //     //$publicIp = Http::get('https://api.ipify.org')->body();
    //     $ip= $request->ip();
    //     $user = Auth::user();
    //    //dd($clientIpFromCookie);
    //     // Apply restriction only for user ID 4
    //     if ($user && (int)$user->role_id === 4) {
    //         if (!in_array($publicIp, $allowedIps)) {
    //             return response()->json([
    //                 'error' => 'Forbidden: IP not allowed for this user'
    //             ], 403);
    //         }
    //     }

    //     return $next($request);
    // }
}
