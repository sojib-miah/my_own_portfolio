@php
    $profile = $page['props']['profile'] ?? null;
    $meta = $page['props']['meta'] ?? [];
    $name = $profile['name'] ?? config('app.name');
    $title = isset($meta['title']) ? "{$meta['title']} | {$name}" : ($profile ? "{$name}, {$profile['job_title']}" : $name);
    $description = $meta['description'] ?? $profile['intro'] ?? '';
    $isHome = $page['component'] === 'Site/Home';
    $entry = ['resources/js/site.js', "resources/js/Pages/{$page['component']}.vue"];
@endphp
<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title data-inertia="">{{ $title }}</title>
    <meta name="description" content="{{ $description }}">
    <link rel="canonical" href="{{ url()->current() }}">
    <meta property="og:type" content="website">
    <meta property="og:title" content="{{ $title }}">
    <meta property="og:description" content="{{ $description }}">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta property="og:image" content="{{ url($meta['image'] ?? '/images/share.jpg') }}">
    <meta name="twitter:card" content="summary_large_image">
    <meta name="theme-color" content="#1b2a6d">
    <link rel="icon" href="/favicon.svg" type="image/svg+xml">
    <script>try{var t=localStorage.getItem("theme");if(t)document.documentElement.dataset.theme=t}catch(e){}</script>
    <link rel="preload" as="font" type="font/woff2" crossorigin href="{{ Vite::asset('resources/fonts/anek-latin.woff2') }}">
@if ($isHome && $profile)
    <link rel="preload" as="image" href="{{ $profile['photo'] }}" fetchpriority="high">
    <script type="application/ld+json">{!! json_encode(array_filter([
        '@context' => 'https://schema.org',
        '@type' => 'Person',
        'name' => $profile['name'],
        'jobTitle' => $profile['job_title'],
        'description' => $profile['intro'],
        'url' => url('/'),
        'image' => url($profile['photo']),
        'address' => $profile['location'],
        'sameAs' => array_values(array_filter([$profile['github'], $profile['linkedin'], $profile['facebook']])),
    ]), JSON_HEX_TAG | JSON_UNESCAPED_SLASHES) !!}</script>
@endif
@if (Vite::isRunningHot())
    @vite('resources/css/site.css')
@else
    <style>{!! Vite::content('resources/css/site.css') !!}</style>
@endif
    @vite($entry)
</head>
<body>
    <script data-page="app" type="application/json">{!! json_encode($page, JSON_HEX_TAG) !!}</script>
    {{-- The first screen is real HTML, so it paints before any script runs. Vue then takes over. --}}
    <div id="app">
@if ($isHome && $profile)
        @include('partials.first-screen')
@endif
    </div>
</body>
</html>
