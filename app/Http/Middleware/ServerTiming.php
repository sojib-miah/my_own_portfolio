<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Symfony\Component\HttpFoundation\Response;

/** Reports how long the page took and how many queries it ran; the site footer prints the query count. */
class ServerTiming
{
    public function handle(Request $request, Closure $next): Response
    {
        $queries = 0;
        DB::listen(function () use (&$queries) {
            $queries++;
        });

        $response = $next($request);
        $ms = (microtime(true) - $request->server('REQUEST_TIME_FLOAT')) * 1000;
        $response->headers->set('Server-Timing', sprintf('app;dur=%.1f, db;desc="%d"', $ms, $queries));

        return $response;
    }
}
