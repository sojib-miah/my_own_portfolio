{{-- Same markup and classes as ProjectCard.vue. Change them together. --}}
<div class="grid">
@foreach ($projects as $item)
    <article class="card" data-lang="{{ $item['language'] }}">
        <p class="card-spine"><span>{{ $item['language'] }}</span></p>
        <div class="cover"></div>
        <div class="card-text">
            <h3><a href="/work/{{ $item['slug'] }}">{{ $item['title'] }}</a></h3>
            <p class="sum">{{ $item['summary'] }}</p>
            <ul class="chips">
@foreach ($item['stack'] as $tool)
                <li>{{ $tool }}</li>
@endforeach
            </ul>
        </div>
    </article>
@endforeach
</div>
