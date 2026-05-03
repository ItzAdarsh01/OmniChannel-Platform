<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class BlockMaliciousReferer
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure(\Illuminate\Http\Request): (\Illuminate\Http\Response|\Illuminate\Http\RedirectResponse)  $next
     * @return \Illuminate\Http\Response|\Illuminate\Http\RedirectResponse
     */
    public function handle(Request $request, Closure $next)
    {
        $referer = $request->headers->get('referer');

        if ($referer && str_contains($referer, 'evil.com')) {
            return response()->json(['message' => 'Access denied'], 403);
        }

        return $next($request);
    }
}
