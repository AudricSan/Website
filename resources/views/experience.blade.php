@extends('layouts.app')

@section('content')
    <section class="container-site section-site">
        <div class="reveal flex flex-col gap-6 sm:flex-row sm:items-end sm:justify-between">
            <div class="max-w-3xl">
                <p class="eyebrow">Parcours</p>
                <h1 class="display-font mt-4 text-5xl font-extrabold text-ink sm:text-7xl">Expérience & <span class="text-sun">formation.</span></h1>
                <p class="mt-6 max-w-2xl text-lg text-muted">Un parcours hybride, entre design, développement et terrain — qui nourrit ma façon de construire des produits web utiles.</p>
            </div>
            <img src="/images/mascot/kitsune-livre.svg" alt="" aria-hidden="true" class="w-28 shrink-0 sm:w-36" loading="lazy" decoding="async">
        </div>

        <div class="mt-12 grid gap-4 lg:grid-cols-12">
            <div class="lg:col-span-7 space-y-4">
                <p class="eyebrow reveal px-1">Expériences</p>
                @foreach ($experiences as $i => $exp)
                    <article class="tile reveal {{ ['bg-white','bg-peach-soft','bg-mint-soft','bg-sky-soft'][$i % 4] }}">
                        <div class="flex flex-col gap-2 sm:flex-row sm:items-start sm:justify-between">
                            <div>
                                <h2 class="display-font text-2xl font-extrabold text-ink">{{ $exp['role'] }}</h2>
                                <p class="text-sm font-bold text-muted">{{ $exp['company'] }} · {{ $exp['city'] }}</p>
                            </div>
                            <span class="tag w-fit shrink-0">{{ $exp['period'] }}</span>
                        </div>
                        <p class="mt-4 text-sm text-muted">{{ $exp['description'] }}</p>
                    </article>
                @endforeach
            </div>

            <div class="lg:col-span-5 space-y-4">
                <p class="eyebrow reveal px-1">Formation</p>
                @foreach ($educations as $i => $edu)
                    <article class="tile reveal {{ $i === 0 ? 'bg-sun-soft' : 'bg-white' }}">
                        <span class="tag">{{ $edu['period'] }}</span>
                        <h2 class="display-font mt-4 text-2xl font-extrabold text-ink">{{ $edu['name'] }}</h2>
                        <p class="mt-2 text-sm text-muted">{{ $edu['school'] }} · {{ $edu['city'] }}</p>
                    </article>
                @endforeach

                <div class="tile reveal bg-ink text-white">
                    <p class="eyebrow !text-sun">En bref</p>
                    <p class="display-font mt-4 text-2xl font-extrabold">Le design m’a appris à voir. Le code m’a appris à construire.</p>
                </div>
            </div>
        </div>
    </section>
@endsection
