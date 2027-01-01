@extends('layouts.app')

@section('content')
    <section class="container-site section-site">
        <div class="reveal flex flex-col gap-6 sm:flex-row sm:items-end sm:justify-between">
            <div class="max-w-3xl">
                <p class="eyebrow">{{ __('Projets') }}</p>
                <h1 class="display-font mt-4 text-5xl font-extrabold text-ink sm:text-7xl">{!! __('Travaux <span class="text-accent">sélectionnés.</span>') !!}</h1>
                <p class="mt-6 max-w-2xl text-lg text-muted">{{ __('Des applications en production, des extensions open source et des sites. Le code de la plupart est public sur GitHub.') }}</p>
            </div>
            <img src="/images/mascot/kitsune-heureux.svg" alt="" aria-hidden="true" class="w-28 shrink-0 sm:w-36" loading="lazy" decoding="async">
        </div>

        <div class="mt-12 grid gap-4 md:grid-cols-2">
            @foreach ($projects as $i => $project)
                <x-project-card :project="$project" :color="['bg-peach-soft','bg-mint-soft','bg-sun-soft','bg-sky-soft'][$i % 4]" />
            @endforeach
        </div>
    </section>
@endsection
