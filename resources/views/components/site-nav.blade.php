<header class="fixed inset-x-0 top-0 z-50 border-b border-line/70 bg-bg/90 backdrop-blur">
    @php
        $currentRoute = request()->route()?->getName();
        $items = [
            ['label' => 'Accueil', 'route' => 'welcome'],
            ['label' => 'Projets', 'route' => 'projets'],
            ['label' => 'Technologie', 'route' => 'technologie'],
            ['label' => 'Expérience', 'route' => 'experience'],
            ['label' => 'Contact', 'route' => 'contact'],
        ];
    @endphp
    <div class="container-site">
        <nav class="flex h-20 items-center justify-between gap-4" aria-label="Navigation principale">
            <a href="{{ route('welcome') }}" class="display-font text-xl font-extrabold text-ink" aria-label="Audric Rosier — Accueil">
                Audric<span class="text-accent">.</span>
            </a>

            <div class="hidden items-center gap-2 md:flex">
                @foreach ($items as $item)
                    <a href="{{ route($item['route']) }}"
                       class="rounded-full px-4 py-2 text-sm font-bold transition {{ $currentRoute === $item['route'] ? 'bg-ink text-white' : 'text-muted hover:bg-white hover:text-ink' }}"
                       @if ($currentRoute === $item['route']) aria-current="page" @endif>
                        {{ $item['label'] }}
                    </a>
                @endforeach
                <a href="{{ route('contact') }}" class="btn-primary ml-2 !px-5 !py-2.5">Discuter</a>
            </div>

            <button id="nav-toggle" type="button" class="inline-flex h-11 w-11 items-center justify-center rounded-full border border-line bg-white text-ink md:hidden" aria-expanded="false" aria-controls="nav-mobile" aria-label="Ouvrir le menu">
                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M4 7h16M4 12h16M4 17h16"/></svg>
            </button>
        </nav>
    </div>
    <div id="nav-mobile" class="hidden border-t border-line bg-bg md:hidden">
        <div class="container-site flex flex-col gap-2 py-4">
            @foreach ($items as $item)
                <a href="{{ route($item['route']) }}"
                   class="rounded-2xl px-4 py-3 text-sm font-bold {{ $currentRoute === $item['route'] ? 'bg-ink text-white' : 'bg-white text-ink' }}"
                   @if ($currentRoute === $item['route']) aria-current="page" @endif>
                    {{ $item['label'] }}
                </a>
            @endforeach
        </div>
    </div>
</header>
