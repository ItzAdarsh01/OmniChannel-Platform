<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class ReferrerPolicy
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next): Response
    {
        $allowedDomains = [
            config('app.url'), // your own app domain from .env (APP_URL)
            'https://dgvclcrm.cyfuture.cloud/', // add more if needed
        ];

        $referer = $request->headers->get('referer');

        if ($referer) {
            $isAllowed = false;

            foreach ($allowedDomains as $domain) {
                if (str_starts_with($referer, $domain)) {
                    $isAllowed = true;
                    break;
                }
            }

            if (!$isAllowed) {
                return response()->json(['error' => 'Invalid Referrer'], 403);
            }
        } 
        // else {
        //     // Optional: Block requests without a referer
        //     return response()->json(['error' => 'Missing Referrer'], 403);
        // }

        // return $next($request);
          return $next($request);
    }
}
