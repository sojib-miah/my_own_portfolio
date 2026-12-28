{{-- Same markup as the header in SiteLayout.vue. --}}
<header class="top">
    <div class="bar wrap">
        <a class="brand" href="/">{{ $page['props']['profile']['name'] }}</a>
        <nav class="bar-links" aria-label="{{ __('Main') }}">
            <a href="/projects">{{ __('Projects') }}</a>
            <a href="/about">{{ __('About') }}</a>
@if ($page['props']['hasPosts'] ?? false)
            <a href="/blog">{{ __('Writing') }}</a>
@endif
            <a href="#contact">{{ __('Contact') }}</a>
        </nav>
        <div class="bar-tools">
            <a class="tool language" href="/lang/{{ $other = app()->getLocale() === 'bn' ? 'en' : 'bn' }}" lang="{{ $other }}" rel="nofollow">{{ $other === 'bn' ? 'বাংলা' : 'English' }}</a>
        </div>
    </div>
</header>
