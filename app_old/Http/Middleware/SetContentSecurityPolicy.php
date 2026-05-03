<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class SetContentSecurityPolicy
{
    public function handle(Request $request, Closure $next)
    {
        $response = $next($request);

        $response->headers->set('Content-Security-Policy', 
            "default-src 'self'; " .
            "script-src 'self' https://code.jquery.com https://cdn.jsdelivr.net https://cdnjs.cloudflare.com 'unsafe-inline'; " .
            "style-src 'self' https://cdn.jsdelivr.net https://cdnjs.cloudflare.com 'unsafe-inline'; " .
            "font-src 'self' https://cdnjs.cloudflare.com https://cdn.jsdelivr.net; " .
            "img-src 'self' data:;"
        );

        return $response;
    }
}

