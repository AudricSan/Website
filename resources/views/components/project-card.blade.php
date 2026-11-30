@props(['project', 'color' => 'bg-white'])

<article class="tile {{ $color }} flex h-full flex-col reveal">
    <p class="eyebrow">Projet sélectionné</p>
    <h3 class="display-font mt-3 text-3xl font-extrabold text-ink sm:text-4xl">{{ $project['name'] }}</h3>
    <p class="mt-4 max-w-prose text-base text-muted">{{ $project['description'] }}</p>
    @if (!empty($project['description_en']))
        <p class="mt-2 max-w-prose text-sm text-muted/80">{{ $project['description_en'] }}</p>
    @endif
    <div class="mt-6 flex flex-wrap gap-2">
        @foreach (($project['tech'] ?? []) as $tech)
            @php $name = is_array($tech) ? ($tech['name'] ?? '') : $tech; @endphp
            @if ($name)
                <span class="tag">{{ $name }}</span>
            @endif
        @endforeach
    </div>
    <a href="{{ $project['url'] }}" target="_blank" rel="noopener noreferrer" class="mt-8 inline-flex items-center gap-2 text-sm font-bold text-ink transition hover:text-accent">
        Visiter le site
        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M7 17 17 7M9 7h8v8"/></svg>
        <span class="sr-only">(nouvel onglet)</span>
    </a>
</article>
