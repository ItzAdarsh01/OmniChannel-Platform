<?php

namespace App\Exceptions;

use Illuminate\Foundation\Exceptions\Handler as ExceptionHandler;
use Throwable;

class Handler extends ExceptionHandler
{
    /**
     * The list of the inputs that are never flashed to the session on validation exceptions.
     *
     * @var array<int, string>
     */
    protected $dontFlash = [
        'current_password',
        'password',
        'password_confirmation',
    ];

    /**
     * Register the exception handling callbacks for the application.
     */
    public function register(): void
    {
        $this->reportable(function (Throwable $e) {
            //
        });
    }

    public function render($request, Throwable $exception)
        {
            if ($exception instanceof \Illuminate\Database\QueryException) {
                if (str_contains($exception->getMessage(), 'No route to host')) {
                    // Log the error if needed
                    \Log::error('DB connection error: ' . $exception->getMessage());

                    // Show a friendly message
                    return response()->view('errors.db_connection', [], 500);
                }
            }

            return parent::render($request, $exception);
        }
}
