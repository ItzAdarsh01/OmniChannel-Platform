<?php

namespace App\Exceptions;

use Illuminate\Foundation\Exceptions\Handler as ExceptionHandler;
use Throwable;
use Illuminate\Http\Exceptions\PostTooLargeException;
use Exception;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Validation\ValidationException;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;
use Symfony\Component\HttpKernel\Exception\UnauthorizedHttpException;
use Symfony\Component\HttpKernel\Exception\ForbiddenHttpException;
use Symfony\Component\HttpKernel\Exception\MethodNotAllowedHttpException;
use Illuminate\Auth\AuthenticationException;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Database\QueryException;
use Illuminate\Routing\Exceptions\InvalidSignatureException;
use Symfony\Component\HttpKernel\Exception\BadRequestHttpException;

class Handler extends ExceptionHandler
{
    /**
     * A list of the exception types that are not reported.
     *
     * @var array<int, class-string<Throwable>>
     */
    protected $dontReport = [
        // Define exception classes that should not be reported
    ];

    /**
     * A list of the inputs that are never flashed for validation exceptions.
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
     *
     * @return void
     */
    public function register()
    {
        $this->reportable(function (Throwable $e) {
            //
        });
    }

    /**
     * Customize the exception rendering.
     *
     * @param \Illuminate\Http\Request $request
     * @param \Throwable $exception
     * @return \Illuminate\Http\Response
     */
    public function render($request, Throwable $exception)
    {
        if ($exception instanceof ModelNotFoundException) {
            // Handle model not found errors
            return response()->json(['error' => 'Resource not found'], 404);
        }

        if ($exception instanceof PostTooLargeException) {
            // Handle file upload size exceeded
            return response()->json(['error' => 'File too large. Please upload a smaller file.'], 413);
        }

        if ($exception instanceof ValidationException) {
            if ($request->expectsJson()) {
                return response()->json([
                    'error' => 'Validation failed',
                    'details' => $exception->errors()
                ], 422);
            } else {
                // Let Laravel handle form validation normally
                return redirect()->back()
                    ->withInput($request->input())
                    ->withErrors($exception->errors());
            }
        }

        if ($exception instanceof UnauthorizedHttpException) {
            // Handle unauthorized access (401)
            return response()->json(['error' => 'Unauthorized access'], 401);
        }

        if ($exception instanceof ForbiddenHttpException) {
            // Handle forbidden access (403)
            return response()->json(['error' => 'Forbidden'], 403);
        }

        if ($exception instanceof MethodNotAllowedHttpException) {
            // Handle method not allowed (405)
            return response()->json(['error' => 'Method Not Allowed'], 405);
        }

        if ($exception instanceof AuthenticationException) {
            // Handle authentication errors (e.g., user not logged in)
            return response()->json(['error' => 'Unauthenticated'], 401);
        }

        if ($exception instanceof AuthorizationException) {
            // Handle authorization errors (403)
            return response()->json(['error' => 'Forbidden'], 403);
        }

        if ($exception instanceof QueryException) {
            // Check for specific database errors like "Unknown database" or "Unknown table"
            $errorCode = $exception->getCode();
            $errorMessage = $exception->getMessage();

            if (strpos($errorMessage, 'Unknown database') !== false) {
                return response()->json(['error' => 'Unknown database. Please check your database connection settings.'], 500);
            }

            if (strpos($errorMessage, 'Unknown table') !== false) {
                return response()->json(['error' => 'Unknown table. The table does not exist in the database.'], 500);
            }

            // If it's another query-related error, you can log the error message
            \Log::error("Database Query Error: {$errorMessage}");

            return response()->json(['error' => 'Database query error. Please check the logs for more details.'], 500);
        }
        if ($exception instanceof InvalidSignatureException) {
            \Log::error('Invalid signed URL accessed', [
                'url' => $request->fullUrl(),
                'expected' => $request->hasValidSignature(),
            ]);
        }
        if ($exception instanceof BadRequestHttpException) {
            // Handle bad request errors (400)
            return response()->json(['error' => 'Bad Request'], 400);
        }
       
        // Fallback for any uncaught exceptions
        return parent::render($request, $exception);
    }
}
