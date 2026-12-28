<?php

use App\Http\Middleware\HandleInertiaRequests;
use App\Http\Middleware\PlainQueryStrings;
use App\Http\Middleware\RoleMiddleware;
use App\Http\Middleware\SetLocale;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Symfony\Component\HttpFoundation\Response;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        channels: __DIR__.'/../routes/channels.php',
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->web(append: [
            PlainQueryStrings::class,
            SetLocale::class,
            HandleInertiaRequests::class,
        ]);
        $middleware->alias([
            'role' => RoleMiddleware::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions) {
        $exceptions->respond(function (Response $response, Throwable $exception, Request $request) {
            $status = $response->getStatusCode();

            // Keep Laravel's debug page while developing.
            if (! in_array($status, [401, 403, 404, 419, 429, 500, 503]) || ($status === 500 && config('app.debug'))) {
                return $response;
            }

            if ($request->expectsJson() && ! $request->header('X-Inertia')) {
                return $response;
            }

            if ($status === 419) {
                return back()->with('error', __('The page expired, please try again.'));
            }

            if ($status === 429 && ! $request->isMethod('GET')) {
                return back()->with('error', __('Too many attempts. Please wait a minute and try again.'));
            }

            return Inertia::render('Errors/Error', ['status' => $status])
                ->rootView($request->is('admin', 'admin/*') ? 'app' : 'site')
                ->toResponse($request)
                ->setStatusCode($status);
        });
    })
    ->create();
