<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Support\Facades\Auth;

class CheckPasswordChanged
{
    public function handle($request, Closure $next)
    {
        if (Auth::check() && !Auth::user()->password_changed) {
            // Avoid loop if already on password change page
            if (!$request->is('change-password')) {
                return redirect()->route('change-password.form');
            }
        }

        return $next($request);
    }
}
