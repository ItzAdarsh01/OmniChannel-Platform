<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Support\Facades\Auth;

class PreventConcurrentLogins
{
    public function handle($request, Closure $next)
    {

        if (Auth::check()) {
            $user = Auth::user();
            // dd($user->session_id,  session()->getId());
            if ($user->session_id !== session()->getId()) {
                Auth::logout();
                return response()->json([
                    'message' => 'Your session has been terminated due to login from another device.'
                ], 401);
            }
        }

        return $next($request);
    }

}
