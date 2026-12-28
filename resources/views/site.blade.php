@php
    $seo = App\Support\Seo::for($page);
    $isHome = $page['component'] === 'Site/Home' && isset($page['props']['profile']);
    $entry = ['resources/js/site.js', "resources/js/Pages/{$page['component']}.vue"];
@endphp
<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">

    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title data-inertia="">{{ $seo['title'] }}</title>
        <meta name="description" content="{{ $seo['description'] }}">
        @if ($seo['index'])
            <meta name="robots" content="index, follow, max-image-preview:large">
            <link rel="canonical" href="{{ $seo['url'] }}">
            @foreach (App\Support\Seo::alternates(url()->current()) as $code => $address)
                <link rel="alternate" hreflang="{{ $code }}" href="{{ $address }}">
            @endforeach
        @else
            <meta name="robots" content="noindex">
        @endif
        <meta name="author" content="{{ $seo['name'] }}">
        <meta property="og:type" content="{{ $seo['type'] }}">
        <meta property="og:site_name" content="{{ $seo['name'] }}">
        <meta property="og:locale" content="{{ app()->getLocale() === 'bn' ? 'bn_BD' : 'en_US' }}">
        <meta property="og:title" content="{{ $seo['title'] }}">
        <meta property="og:description" content="{{ $seo['description'] }}">
        <meta property="og:url" content="{{ $seo['url'] }}">
        <meta property="og:image" content="{{ $seo['image'] }}">
        <meta property="og:image:alt" content="{{ $seo['title'] }}">
        <meta name="twitter:card" content="summary_large_image">
        <meta name="theme-color" content="#17382f">
        <link rel="icon" href="/favicon.ico" sizes="48x48">
        <link rel="icon" href="/favicon.png" type="image/png" sizes="any">
        <link rel="apple-touch-icon" href="/apple-touch-icon.png">
        <script>
            try {
                var t = localStorage.getItem("theme");
                if (t) document.documentElement.dataset.theme = t
            } catch (e) {}
        </script>
        <link rel="preload" as="font" type="font/woff2" crossorigin
            href="{{ Vite::asset('resources/fonts/anek-latin.woff2') }}">
        @if (app()->getLocale() === 'bn')
            <link rel="preload" as="font" type="font/woff2" crossorigin
                href="{{ Vite::asset('resources/fonts/anek-bangla.woff2') }}">
        @endif
        @if ($isHome)
            <link rel="preload" as="image" href="{{ $page['props']['profile']['photo'] }}" fetchpriority="high">
        @endif
        @if ($seo['schema'])
            <script type="application/ld+json">{!! $seo['schema'] !!}</script>
        @endif
        @if (Vite::isRunningHot())
            @vite('resources/css/site.css')
        @else
            <style>
                {!! Vite::content('resources/css/site.css') !!}
            </style>
        @endif
        @vite($entry)
    </head>

    <body>
        <script data-page="app" type="application/json">{!! json_encode($page, JSON_HEX_TAG) !!}</script>
        {{-- Real HTML for the first paint and for crawlers that run no scripts. Vue then takes over. --}}
        <div id="app">
            @if ($isHome)
                @include('partials.first-screen')
            @elseif (isset($page['props']['profile']) && $seo['index'])
                @include('partials.page-text')
            @endif
        </div>
    </body>

</html>
