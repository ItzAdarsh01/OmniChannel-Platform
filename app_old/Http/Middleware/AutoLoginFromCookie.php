<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cookie;
use App\Models\User;

class AutoLoginFromCookie
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle($request, Closure $next)
    {
        // If user is not logged in but cookies are set
        if (!Auth::check() && Cookie::has('auto_login_user_id')) {
            \Log::info('No user logged in, trying auto login from cookie...');  
            // dd('Middleware is running!');
            try {
                $userId = decrypt(Cookie::get('auto_login_user_id'));
                $user = User::find($userId);

                if ($user) {
                    \Log::info('User auto logged in: ' . $user->id);
                    Auth::login($user); // Log the user in
                }
                else
                {
                    \Log::info('Auto login failed');
                }
            } catch (\Exception $e) {
                // Cookie may be invalid or tampered — ignore login
            }
        }

        return $next($request);
    }
}
