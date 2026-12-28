<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cookie;
use Symfony\Component\HttpFoundation\Response;

/** The language in the address (?lang=bn), or else the one the visitor chose before, kept in a cookie. */
class SetLocale
{
    public const LOCALES = ['en', 'bn'];

    public function handle(Request $request, Closure $next): Response
    {
        $asked = $request->query('lang');

        if (in_array($asked, self::LOCALES, true)) {
            Cookie::queue(Cookie::forever('locale', $asked));
        }

        $locale = in_array($asked, self::LOCALES, true) ? $asked : $request->cookie('locale');

        app()->setLocale(in_array($locale, self::LOCALES, true) ? $locale : self::LOCALES[0]);

        return $next($request);
    }
}
