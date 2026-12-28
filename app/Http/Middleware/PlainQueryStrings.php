<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/** No page here takes lists in its address, so ?search[]=x is dropped instead of breaking a query. */
class PlainQueryStrings
{
    public function handle(Request $request, Closure $next): Response
    {
        foreach ($request->query->all() as $name => $value) {
            if (is_array($value)) {
                $request->query->remove($name);
            }
        }

        return $next($request);
    }
}
