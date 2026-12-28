{{-- Same markup and classes as SiteLayout.vue, Home.vue and Shelf.vue. Change them together. --}}
<header class="top">
    <div class="bar wrap">
        <a class="brand" href="/">{{ $profile['name'] }}</a>
        <nav class="bar-links" aria-label="Main">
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
<main id="main">
    <div class="room">
        <section class="hero wrap">
            <div class="hero-text">
                <h1>{{ $profile['name'] }}</h1>
                <p class="headline">{{ $profile['headline'] }}</p>
                <p class="intro">{{ $profile['intro'] }}</p>
                <div class="actions">
                    <a class="button" href="/projects">{{ __('See the projects') }}</a>
                    <a class="button plain" href="{{ $profile['resume'] }}" download>{{ __('Download CV') }}</a>
                </div>
            </div>
            <img class="portrait" src="{{ $profile['photo'] }}" width="431" height="487" alt="{{ __('Portrait of :name', ['name' => $profile['name']]) }}">
        </section>
        <div class="shelf-area wrap"><div class="shelf-scroll"><ol class="shelf">
@php
    $year = null;
    $digits = fn ($text) => app()->getLocale() === 'bn' ? strtr($text, array_combine(range(0, 9), mb_str_split('০১২৩৪৫৬৭৮৯'))) : $text;
@endphp
@foreach ($page['props']['shelf'] as $book)
<li class="spine{{ $book['is_featured'] ? ' big' : '' }}" data-lang="{{ $book['language'] }}" @if ($book['year'] !== $year) data-year="{{ $digits($year = $book['year']) }}" @endif style="--w:{{ $book['width'] }};--h:{{ $book['height'] }}%"><a href="/work/{{ $book['slug'] }}"><span>{{ $book['title'] }}</span></a></li>
@endforeach
        </ol></div></div>
    </div>
</main>
