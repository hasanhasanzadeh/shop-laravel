<?php

use App\Helpers\ApiResponse;
use Illuminate\Auth\AuthenticationException;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;
use Symfony\Component\HttpKernel\Exception\HttpExceptionInterface;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        api: __DIR__.'/../routes/api.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        //
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        // Handle API exceptions with a consistent pattern
        $exceptions->renderable(function (HttpExceptionInterface $e, Request $request) {
            if ($request->is('api/*')) {
                $statusCode = $e->getStatusCode();
                $message = match (true) {
                    $e instanceof NotFoundHttpException => 'Page Not Found',
                    $e instanceof AuthenticationException => 'Unauthenticated',
                    default => 'Server Error',
                };

                return ApiResponse::error(
                    message: $message,
                    status: $statusCode ?? 500,
                    errors: [$e->getMessage()]
                );
            }

            return null;
        });

        // Special case for AuthenticationException since it doesn't implement HttpExceptionInterface
        $exceptions->renderable(function (AuthenticationException $e, Request $request) {
            if ($request->is('api/*')) {
                return ApiResponse::error(
                    message: 'Unauthenticated',
                    status: 403,
                    errors: [$e->getMessage()]
                );
            }

            return null;
        });
    })->create();
