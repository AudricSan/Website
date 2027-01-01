@extends('layouts.app')

@section('content')
    <section class="container-site pb-10 sm:pb-16">
        <div class="grid gap-4 md:grid-cols-12">
            <div class="tile md:col-span-8 flex flex-col justify-between min-h-[360px]">
                <div>
                    <span class="inline-flex rounded-full border border-line bg-bg px-4 py-2 text-xs font-bold uppercase tracking-[0.14em] text-muted">{{ __('Développeur web & designer graphique · Japon') }}</span>
                    <h1 class="display-font mt-6 max-w-4xl text-5xl font-extrabold leading-[0.95] text-ink sm:text-7xl">
                        {!! __('Je conçois et je code des <span class="text-accent">sites</span> et des <span class="text-mint-strong">outils web.</span>') !!}
                    </h1>
                    <p class="mt-6 max-w-2xl text-lg text-muted">{{ __('Graphiste de formation, développeur depuis 2020. Je construis des applications qui servent au travail, comme Kintai, qui gère les plannings de plusieurs magasins, et des sites simples à tenir à jour.') }}</p>
                </div>
                <div class="mt-8 flex flex-wrap gap-3">
                    <a href="{{ \App\Support\Locale::route('projets') }}" class="btn-primary">{{ __('Voir les projets') }}</a>
                    <a href="{{ \App\Support\Locale::route('contact') }}" class="btn-ghost">{{ __('Me contacter') }}</a>
                </div>
            </div>

            <div class="tile md:col-span-4 !p-3 relative overflow-hidden">
                <img src="/images/me.jpg" alt="{{ __('Portrait d’Audric Rosier') }}" width="775" height="969" fetchpriority="high" decoding="async" class="h-full min-h-[320px] w-full rounded-[20px] object-cover">
                <img src="/images/mascot/kitsune-salut.svg" alt="" aria-hidden="true" class="absolute bottom-2 right-2 w-20 drop-shadow-md sm:w-24" loading="eager" decoding="async">
            </div>

            <div class="tile reveal bg-peach-soft md:col-span-3">
                <p class="display-font text-3xl font-extrabold">{{ __('Design + Code') }}</p>
                <p class="mt-2 text-sm text-muted">{{ __('Une seule main pour l’identité visuelle et l’implémentation.') }}</p>
            </div>
            <div class="tile reveal bg-mint-soft md:col-span-3">
                <p class="display-font text-3xl font-extrabold">{{ __('Japon') }}</p>
                <p class="mt-2 text-sm text-muted">{{ __('Installé près de Tokyo depuis 2024. Je travaille à distance ou sur place.') }}</p>
            </div>
            <div class="tile reveal bg-sun-soft md:col-span-3">
                <p class="display-font text-3xl font-extrabold">{{ __('FR / EN / JA') }}</p>
                <p class="mt-2 text-sm text-muted">{{ __('Français natif, anglais professionnel (B2), japonais JLPT N4 parlé chaque jour.') }}</p>
            </div>
            <div class="tile reveal bg-sky-soft md:col-span-3">
                <p class="display-font text-3xl font-extrabold">{{ __('Open source') }}</p>
                <p class="mt-2 text-sm text-muted">{{ __('Le code de la plupart de mes projets est public sur GitHub.') }}</p>
            </div>
        </div>
    </section>

    <section class="container-site section-site !pt-8">
        <div class="mb-8 flex items-end justify-between gap-4 reveal">
            <div>
                <p class="eyebrow">{{ __('Projets sélectionnés') }}</p>
                <h2 class="display-font mt-3 text-4xl font-extrabold sm:text-5xl">{{ __('Réalisations') }}</h2>
            </div>
            <a href="{{ \App\Support\Locale::route('projets') }}" class="text-sm font-bold text-muted hover:text-accent transition">{{ __('Tous les projets') }}</a>
        </div>
        <div class="grid gap-4 md:grid-cols-2">
            @foreach ($featuredProjects as $i => $project)
                <x-project-card :project="$project" :color="['bg-peach-soft','bg-mint-soft','bg-sun-soft','bg-sky-soft'][$i % 4]" />
            @endforeach
        </div>
    </section>

    <section class="container-site section-site !pt-0">
        <div class="mb-8 reveal">
            <p class="eyebrow">{{ __('Services') }}</p>
            <h2 class="display-font mt-3 text-4xl font-extrabold sm:text-5xl">{{ __('Ce que je peux faire pour vous') }}</h2>
        </div>
        <div class="grid gap-4 md:grid-cols-3">
            <article class="tile reveal">
                <h3 class="display-font text-2xl font-extrabold">{{ __('Sites vitrines et WordPress') }}</h3>
                <p class="mt-3 text-sm text-muted">{{ __('Un site clair et rapide, que vous pouvez modifier vous-même. Création, refonte ou reprise d’un site existant.') }}</p>
            </article>
            <article class="tile reveal">
                <h3 class="display-font text-2xl font-extrabold">{{ __('Applications sur mesure') }}</h3>
                <p class="mt-3 text-sm text-muted">{{ __('Un outil interne qui remplace un tableur : plannings, réservations, suivi de stock. En PHP et Laravel, testé et documenté.') }}</p>
            </article>
            <article class="tile reveal">
                <h3 class="display-font text-2xl font-extrabold">{{ __('Identité visuelle') }}</h3>
                <p class="mt-3 text-sm text-muted">{{ __('Logo, couleurs et visuels pour le web et l’imprimé, pensés avec le site dès le départ.') }}</p>
            </article>
        </div>
    </section>

    <section class="container-site section-site !pt-0">
        <div class="grid gap-4 md:grid-cols-12">
            <div class="tile reveal md:col-span-5">
                <p class="eyebrow">{{ __('Stack') }}</p>
                <h2 class="display-font mt-3 text-3xl font-extrabold">{{ __('Outils de travail') }}</h2>
                <ul class="mt-6 space-y-0">
                    @foreach ($techStack as $tech)
                        <li class="flex items-center justify-between border-b border-line py-3 text-sm last:border-0 last:pb-0">
                            <span class="font-bold">{{ $tech['name'] }}</span>
                            <span class="text-muted">{{ $tech['level'] }}</span>
                        </li>
                    @endforeach
                </ul>
            </div>
            <div class="tile reveal bg-ink text-white md:col-span-4">
                <p class="eyebrow !text-sun">{{ __('Méthode') }}</p>
                <h2 class="display-font mt-3 text-3xl font-extrabold">{{ __('Comment se passe un projet') }}</h2>
                <ol class="mt-4 list-decimal space-y-2 pl-5 text-sm text-white/75">
                    <li>{{ __('Un échange pour comprendre votre besoin.') }}</li>
                    <li>{{ __('Une maquette à valider avant d’écrire le code.') }}</li>
                    <li>{{ __('Le développement, avec des points réguliers.') }}</li>
                    <li>{{ __('La mise en ligne, puis la prise en main avec vous.') }}</li>
                </ol>
            </div>
            <div class="tile reveal bg-sun-soft md:col-span-3 flex flex-col justify-between overflow-hidden">
                <div>
                    <p class="eyebrow">{{ __('Recruteurs') }}</p>
                    <h2 class="display-font mt-3 text-3xl font-extrabold">{{ __('Un poste ?') }}</h2>
                    <p class="mt-3 text-sm text-muted">{{ __('Je cherche un poste en développement web, test ou support IT, au Japon ou en télétravail.') }}</p>
                    <a href="{{ \App\Support\Locale::route('experience') }}" class="btn-ghost mt-4 w-fit">{{ __('Voir mon parcours') }}</a>
                    <a href="{{ \App\Support\Locale::route('contact') }}" class="btn-primary mt-6 w-fit">{{ __('Écrire') }}</a>
                </div>
                <img src="/images/mascot/tanuki-salut.svg" alt="" aria-hidden="true" class="mt-4 -mb-4 -mr-4 ml-auto w-28 sm:w-32" loading="lazy" decoding="async">
            </div>
        </div>
    </section>
@endsection
