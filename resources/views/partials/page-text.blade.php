{{-- The text of every page but the home page, with the classes the Vue pages use. --}}
@php
    ['component' => $component, 'props' => $props] = $page;
    $project = $props['project'] ?? null;
    $post = $props['post'] ?? null;
@endphp
@include('partials.header')
<main id="main">
    <div class="page wrap">
@switch($component)
@case('Site/Projects')
        <h1>{{ __('Projects') }}</h1>
        <p class="lead">{{ __('From full Laravel systems to the first pages I ever put online.') }}</p>
        <h2 class="skip">{{ __('All projects') }}</h2>
        @include('partials.project-list', ['projects' => $props['projects']])
@break
@case('Site/Work')
        <a class="back" href="/projects">{{ __('All projects') }}</a>
        <h1>{{ $project['title'] }}</h1>
        <p class="lead">{{ $project['summary'] }}</p>
        <div class="actions">
@if ($project['live_url'])
            <a class="button" href="{{ $project['live_url'] }}" rel="noopener">{{ __('Open live site') }}</a>
@endif
@if ($project['repo_url'])
            <a class="button{{ $project['live_url'] ? ' plain' : '' }}" href="{{ $project['repo_url'] }}" rel="noopener">{{ __('View code on GitHub') }}</a>
@endif
        </div>
@if ($project['image'])
        <p><img src="{{ $project['image'] }}" width="1280" height="860" alt="{{ __('Screenshot of :title', ['title' => $project['title']]) }}"></p>
@endif
        <p>{{ implode(', ', $project['stack']) }}</p>
        <ul class="what">
@foreach ($project['highlights'] as $point)
            <li>{{ $point }}</li>
@endforeach
        </ul>
        <div class="prose">{!! $project['body'] !!}</div>
        <h2>{{ __('Built with similar tools') }}</h2>
        @include('partials.project-list', ['projects' => $props['related']])
@break
@case('Site/About')
        <h1>{{ __('About me') }}</h1>
        <p class="about">{{ $props['profile']['about'] }}</p>
@foreach ($props['experiences'] as $item)
        <h2>{{ $item['title'] }}</h2>
        <p>{{ $item['organisation'] }}, {{ $item['period'] }}</p>
        <ul>
@foreach ($item['points'] as $point)
            <li>{{ $point }}</li>
@endforeach
        </ul>
@endforeach
        <h2>{{ __('What I work with') }}</h2>
@foreach ($props['skills'] as $group)
        <p>{{ $group['category'] }}: {{ implode(', ', array_column($group['skills'], 'label')) }}</p>
@endforeach
@break
@case('Site/Blog')
        <h1>{{ __('Writing') }}</h1>
@foreach ($props['posts'] as $item)
        <h2><a href="/blog/{{ $item['slug'] }}">{{ $item['title'] }}</a></h2>
        <p>{{ $item['excerpt'] }}</p>
@endforeach
@break
@case('Site/Post')
        <h1>{{ $post['title'] }}</h1>
        <p class="lead">{{ $post['excerpt'] }}</p>
        <div class="prose">{!! $post['body'] !!}</div>
@break
@endswitch
    </div>
</main>
