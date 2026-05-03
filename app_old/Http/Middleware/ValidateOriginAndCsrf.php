<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class ValidateOriginAndCsrf
{
    /**
     * Handle an incoming request.
     */
    // public function handle(Request $request, Closure $next): Response
    // {
    //     //  Allowed domain
    //     $allowedOrigin = 'https://dgvclcrm.cyfuture.cloud';

    //     //  Get Origin & Referer headers
    //     $origin = $request->headers->get('Origin');
    //     $referer = $request->headers->get('Referer');

    //     //  At least one header must be present
    //     if (!$origin && !$referer) {
    //         return response()->json(['error' => 'Missing Origin/Referer'], 403);
    //     }

    //     //  Origin check
    //     if ($origin && $origin !== $allowedOrigin) {
    //         return response()->json(['error' => 'Unauthorized Origin'], 403);
    //     }

    //     //  Referer check
    //     if ($referer && strpos($referer, $allowedOrigin) !== 0) {
    //         return response()->json(['error' => 'Unauthorized Referer'], 403);
    //     }

    //     //  CSRF Token check for unsafe methods
    //     if (in_array($request->method(), ['POST', 'PUT', 'PATCH', 'DELETE'])) {
    //         if ($request->session()->token() !== $request->_token) {
    //             return response()->json(['error' => 'Invalid CSRF token'], 419);
    //         }
    //     }

    //     return $next($request);
    // }
    public function handle($request, Closure $next)
    {
        if ($request->isMethod('GET')) {
            $origin = $request->headers->get('origin');
            $referer = $request->headers->get('referer');

            if ($referer && !str_contains($referer, config('app.url'))) {
                abort(403, 'Invalid referer');
            }
        }
        return $next($request);
    }

}
