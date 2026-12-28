@php
    $site = $page['props']['site'] ?? [];
@endphp
<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">

    <head>
        <meta charset="utf-8" />
        <meta name="viewport" content="width=device-width, initial-scale=1.0" />
        <meta name="robots" content="noindex">
        <link rel="icon" href="{{ !empty($site['favaicon']) ? '/storage/' . $site['favaicon'] : '/favicon.png' }}">

        @routes
        @vite(['resources/css/app.css', 'resources/js/app.js', "resources/js/Pages/{$page['component']}.vue"])
        @inertiaHead
    </head>

    <body>
        @inertia
    </body>

</html>
