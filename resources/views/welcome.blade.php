@extends('layouts.app')

@section('content')
    <section class="container-site pb-10 sm:pb-16">
        <div class="grid gap-4 md:grid-cols-12">
            <div class="tile reveal md:col-span-8 flex flex-col justify-between min-h-[360px]">
                <div>
                    <span class="inline-flex rounded-full border border-line bg-bg px-4 py-2 text-xs font-bold uppercase tracking-[0.14em] text-muted">Développeur web & designer graphique</span>
                    <h1 class="display-font mt-6 max-w-4xl text-5xl font-extrabold leading-[0.95] text-ink sm:text-7xl">
                        Je fabrique des sites <span class="text-accent">vivants</span> et <span class="text-mint">précis.</span>
                    </h1>
                    <p class="mt-6 max-w-2xl text-lg text-muted">Une approche carnet : un peu de couleur, beaucoup de soin, et du code propre pour faire exister de vraies idées sur le web.</p>
                </div>
                <div class="mt-8 flex flex-wrap gap-3">
                    <a href="{{ route('projets') }}" class="btn-primary">Voir les projets</a>
                    <a href="{{ route('contact') }}" class="btn-ghost">Me contacter</a>
                </div>
            </div>

            <div class="tile reveal md:col-span-4 !p-3 relative overflow-hidden">
                <img src="/images/me.jpg" alt="Portrait d’Audric Rosier" width="775" height="969" fetchpriority="high" decoding="async" class="h-full min-h-[320px] w-full rounded-[20px] object-cover">
                <img src="/images/mascot/kitsune-salut.svg" alt="" aria-hidden="true" class="absolute bottom-2 right-2 w-20 drop-shadow-md sm:w-24" loading="eager" decoding="async">
            </div>

            <div class="tile reveal bg-peach-soft md:col-span-3">
                <p class="display-font text-3xl font-extrabold">Design + Code</p>
                <p class="mt-2 text-sm text-muted">Une seule main pour l’identité visuelle et l’implémentation.</p>
            </div>
            <div class="tile reveal bg-mint-soft md:col-span-3">
                <p class="display-font text-3xl font-extrabold">Japon</p>
                <p class="mt-2 text-sm text-muted">Basé au Japon, disponible pour collaborations à distance.</p>
            </div>
            <div class="tile reveal bg-sun-soft md:col-span-3">
                <p class="display-font text-3xl font-extrabold">FR / EN / JA</p>
                <p class="mt-2 text-sm text-muted">Une pratique à l’aise dans plusieurs langues et contextes.</p>
            </div>
            <div class="tile reveal bg-sky-soft md:col-span-3">
                <p class="display-font text-3xl font-extrabold">Sur mesure</p>
                <p class="mt-2 text-sm text-muted">Des sites pensés pour le projet, pas des gabarits vides.</p>
            </div>
        </div>
    </section>

    <section class="container-site section-site !pt-8">
        <div class="mb-8 flex items-end justify-between gap-4 reveal">
            <div>
                <p class="eyebrow">Projets sélectionnés</p>
                <h2 class="display-font mt-3 text-4xl font-extrabold sm:text-5xl">Réalisations</h2>
            </div>
            <a href="{{ route('projets') }}" class="text-sm font-bold text-muted hover:text-accent transition">Tous les projets</a>
        </div>
        <div class="grid gap-4 md:grid-cols-2">
            @foreach ($featuredProjects as $i => $project)
                <x-project-card :project="$project" :color="$i === 0 ? 'bg-peach-soft' : 'bg-mint-soft'" />
            @endforeach
        </div>
    </section>

    <section class="container-site section-site !pt-0">
        <div class="grid gap-4 md:grid-cols-12">
            <div class="tile reveal md:col-span-5">
                <p class="eyebrow">Stack</p>
                <h2 class="display-font mt-3 text-3xl font-extrabold">Outils de travail</h2>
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
                <p class="eyebrow !text-sun">Méthode</p>
                <h2 class="display-font mt-3 text-3xl font-extrabold">Écouter, dessiner, coder, affiner.</h2>
                <p class="mt-4 text-sm text-white/75">Je garde les interfaces simples, expressives et utiles. Le design et le développement avancent ensemble, pas l’un après l’autre.</p>
            </div>
            <div class="tile reveal bg-sun-soft md:col-span-3 flex flex-col justify-between overflow-hidden">
                <div>
                    <p class="eyebrow">Contact</p>
                    <h2 class="display-font mt-3 text-3xl font-extrabold">Un projet ?</h2>
                    <p class="mt-3 text-sm text-muted">Parlons-en simplement.</p>
                    <a href="{{ route('contact') }}" class="btn-primary mt-6 w-fit">Écrire</a>
                </div>
                <img src="/images/mascot/tanuki-salut.svg" alt="" aria-hidden="true" class="mt-4 -mb-4 -mr-4 ml-auto w-28 sm:w-32" loading="lazy" decoding="async">
            </div>
        </div>
    </section>
@endsection
