<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Carbon\Carbon;

class CheckPasswordChange
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (auth()->check()) {
        $user = auth()->user();

        $lastPasswordChange = $user->password_changed_at 
                                ? Carbon::parse($user->password_changed_at) 
                                : null;

        $sessionLoginTime = session('login_time')
                                ? Carbon::parse(session('login_time'))
                                : null;

        if ($lastPasswordChange && $sessionLoginTime && $lastPasswordChange->greaterThan($sessionLoginTime)) {
            auth()->logout();
            return redirect('/');
        }
    }
    return $next($request);
    }
}
