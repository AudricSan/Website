@props(['project', 'color' => 'bg-white'])

<article class="tile {{ $color }} flex h-full flex-col reveal">
    <h3 class="display-font text-3xl font-extrabold text-ink sm:text-4xl">{{ $project['name'] }}</h3>
    <p class="mt-4 max-w-prose text-base text-muted">{{ $project['description'] }}</p>
    <div class="mt-6 flex flex-wrap gap-2">
        @foreach (($project['tech'] ?? []) as $tech)
            @php $name = is_array($tech) ? ($tech['name'] ?? '') : $tech; @endphp
            @if ($name)
                <span class="tag">{{ $name }}</span>
            @endif
        @endforeach
    </div>
    <a href="{{ $project['url'] }}" target="_blank" rel="noopener noreferrer" class="mt-8 inline-flex items-center gap-2 text-sm font-bold text-ink transition hover:text-accent">
        {{ str_contains($project['url'], 'github.com') ? __('Voir le code') : __('Visiter le site') }}
        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M7 17 17 7M9 7h8v8"/></svg>
        <span class="sr-only">{{ __('(nouvel onglet)') }}</span>
    </a>
</article>
