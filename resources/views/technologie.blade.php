@extends('layouts.app')

@section('content')
    <section class="container-site section-site">
        <div class="reveal flex flex-col gap-6 sm:flex-row sm:items-end sm:justify-between">
            <div class="max-w-3xl">
                <p class="eyebrow">Technologie</p>
                <h1 class="display-font mt-4 text-5xl font-extrabold text-ink sm:text-7xl">Outils & <span class="text-mint">maîtrise.</span></h1>
                <p class="mt-6 max-w-2xl text-lg text-muted">Les technologies que j’utilise au quotidien pour concevoir des expériences web soignées, du prototype à la mise en ligne.</p>
            </div>
            <img src="/images/mascot/tanuki-outils.svg" alt="" aria-hidden="true" class="w-28 shrink-0 sm:w-36" loading="lazy" decoding="async">
        </div>

        <div class="mt-12 grid gap-4 sm:grid-cols-2 xl:grid-cols-3">
            @php $colors = ['bg-peach-soft','bg-mint-soft','bg-sun-soft','bg-sky-soft','bg-white','bg-peach-soft','bg-mint-soft']; @endphp
            @foreach ($technologies as $i => $tech)
                <article class="tile reveal {{ $colors[$i % count($colors)] }}">
                    <div class="flex items-start justify-between gap-4">
                        <h2 class="display-font text-2xl font-extrabold text-ink">{{ $tech['name'] }}</h2>
                        <span class="tag shrink-0">{{ $tech['level'] }}</span>
                    </div>
                    <p class="mt-4 text-sm leading-relaxed text-muted">{{ $tech['description'] }}</p>
                </article>
            @endforeach
        </div>
    </section>
@endsection
