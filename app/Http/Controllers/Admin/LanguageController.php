<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Middleware\SetLocale;

class LanguageController extends Controller
{
    public function switch(string $locale)
    {
        abort_unless(in_array($locale, SetLocale::LOCALES, true), 404);

        // Without ?lang=, which would win over the cookie.
        $back = preg_replace(['/([?&])lang=[^&#]*&?/', '/[?&]+(?=#|$)/'], ['$1', ''], url()->previous());

        return redirect($back)->withCookie(cookie()->forever('locale', $locale));
    }
}
