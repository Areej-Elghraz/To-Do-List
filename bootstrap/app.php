<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__ . '/../routes/web.php',
        commands: __DIR__ . '/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware) {
        $middleware->alias([
            //
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions) {
        // Validation Errors
        $exceptions->render(function (
            \Illuminate\Validation\ValidationException $e,
            $request
        ) {
            return redirect()->back()
                ->withErrors($e->validator)
                ->withInput();
        });

        // Model not found
        $exceptions->render(function (
            \Illuminate\Database\Eloquent\ModelNotFoundException $e,
            $request
        ) {
            return response()->view('errors.404', [], 404);
        });

        // 404 Not Found
        $exceptions->render(function (
            \Symfony\Component\HttpKernel\Exception\NotFoundHttpException $e,
            $request
        ) {
            return response()->view('errors.404', [], 404);
        });

        // Database errors
        $exceptions->render(function (
            \Illuminate\Database\QueryException $e,
            $request
        ) {
            return response()->view('errors.general', [
                'message' => 'Database error, Please try again later.'
            ], 500);
        });

        // Unauthorized
        $exceptions->render(function (
            \Illuminate\Auth\AuthenticationException $e,
            $request
        ) {
            return redirect()->route('login')
                ->with('error', 'Please login first 🔐');
        });

        // Forbidden
        $exceptions->render(function (
            \Symfony\Component\HttpKernel\Exception\AccessDeniedHttpException $e,
            $request
        ) {
            return response()->view('errors.403', [], 403);
        });

        // CSRF
        $exceptions->render(function (
            \Illuminate\Session\TokenMismatchException $e,
            $request
        ) {
            return redirect()->back()
                ->with('error', 'Session expired, please refresh the page 🔄');
        });

        // Server error (LAST)
        // Any other exception (General)
        // $exceptions->render(function (
        //     \Throwable $e,
        //     $request
        // ) {
        //     return response()->view('errors.general', [
        //         'message' => 'Something went wrong, Please try again.'
        //     ], 500);
        // });
    })->create();
