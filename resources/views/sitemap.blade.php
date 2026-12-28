{!! '<'.'?xml version="1.0" encoding="UTF-8"?'.'>' !!}
<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9" xmlns:xhtml="http://www.w3.org/1999/xhtml">
@foreach ($pages as [$address, $changed])
@php($alternates = App\Support\Seo::alternates($address))
@foreach (App\Http\Middleware\SetLocale::LOCALES as $locale)
    <url>
        <loc>{{ $alternates[$locale] }}</loc>
@if ($changed)
        <lastmod>{{ $changed }}</lastmod>
@endif
@foreach ($alternates as $code => $url)
        <xhtml:link rel="alternate" hreflang="{{ $code }}" href="{{ $url }}"/>
@endforeach
    </url>
@endforeach
@endforeach
</urlset>
