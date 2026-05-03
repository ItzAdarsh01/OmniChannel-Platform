<?php

namespace App\Providers;

use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Foundation\Support\Providers\RouteServiceProvider as ServiceProvider;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\Route;

class RouteServiceProvider extends ServiceProvider
{
    /**
     * The path to your application's "home" route.
     *
     * Typically, users are redirected here after authentication.
     *
     * @var string
     */
    public const HOME = '/home';

    /**
     * Define your route model bindings, pattern filters, and other route configuration.
     */
    public function boot(): void
    {
        parent::boot();
        RateLimiter::for('api', function (Request $request) {
            return Limit::perMinutes(1, 1)->by($request->user()?->id ?: $request->ip()); // In 1 minutes,max 1 attempt
        });

         // Custom Login Rate Limiter (Brute-force prevention)
        RateLimiter::for('login', function (Request $request) {
                $username = (string) $request->input('email_or_username');
                $ip = $request->ip();

                $key = $ip . '|' . $username;

                return [
                    Limit::perMinutes(10, 5)
                        ->by($key)
                        ->response(function () {
                            return response()->json([
                                'message' => 'Too many login attempts. Please try again after 10 minutes.'
                            ], 429);
                        }),
                ];
            });


        // Custom Change Password Rate Limiter (Brute-force prevention)
        RateLimiter::for('password_change', function (Request $request) {
            return [
                Limit::perMinutes(10, 5) // In 10 minutes, max 5 attempts
                    ->by($request->ip())
                    ->response(function () {
                        return response()->json([
                            'message' => 'Too many password change attempts. Please try again after 10 minutes.'
                        ], 429);
                    }),
            ];
        });

        // Custom Send OTP Code Rate Limiter (Brute-force prevention)
        RateLimiter::for('code_send', function (Request $request) {
            return [
                Limit::perMinutes(10, 5) // In 10 minutes, max 5 attempts
                    ->by($request->ip())
                    ->response(function () {
                        return response()->json([
                            'message' => 'Too many attempts. Please try again after 10 minutes.'
                        ], 429);
                    }),
            ];
        });



        $this->routes(function () {
            Route::middleware('api')
                ->prefix('api')
                ->group(base_path('routes/api.php'));

            Route::middleware('web')
                ->group(base_path('routes/web.php'));
        });
    }
}
