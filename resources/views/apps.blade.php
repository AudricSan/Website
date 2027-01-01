@extends('layouts.app')

@section('content')
    <section class="container-site section-site">
        <div class="reveal max-w-3xl">
            <p class="eyebrow">{{ __('Applications') }}</p>
            <h1 class="display-font mt-4 text-5xl font-extrabold text-ink sm:text-7xl">{!! __('Mes <span class="text-accent">applications.</span>') !!}</h1>
            <p class="mt-6 max-w-2xl text-lg text-muted">{{ __('Des applications que je conçois, développe et maintiens seul. La version de base est gratuite ; des options payantes s’y ajoutent.') }}</p>
        </div>

        <div class="mt-12 grid gap-4 md:grid-cols-2">
            @foreach ($apps as $i => $app)
                <article class="tile reveal flex flex-col {{ ['bg-peach-soft', 'bg-mint-soft'][$i % 2] }}">
                    <h2 class="display-font text-3xl font-extrabold text-ink sm:text-4xl">{{ $app['name'] }}</h2>
                    <p class="mt-4 max-w-prose text-base text-muted">{{ $app['description'] }}</p>
                    <dl class="mt-6 grid gap-2 text-sm">
                        @foreach (['base_price' => __('Version de base'), 'option_price' => __('Options payantes')] as $field => $label)
                            @if (filled($app[$field] ?? null))
                                <div class="flex justify-between gap-4 rounded-2xl bg-white/70 px-4 py-3">
                                    <dt class="font-bold text-ink">{{ $label }}</dt>
                                    <dd class="text-muted">{{ $app[$field] }}</dd>
                                </div>
                            @endif
                        @endforeach
                    </dl>
                    <a href="{{ $app['url'] }}" target="_blank" rel="noopener noreferrer" class="mt-8 inline-flex items-center gap-2 text-sm font-bold text-ink transition hover:text-accent">
                        {{ str_contains($app['url'], 'github.com') ? __('Voir le code') : __('Visiter le site') }}
                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M7 17 17 7M9 7h8v8"/></svg>
                        <span class="sr-only">{{ __('(nouvel onglet)') }}</span>
                    </a>
                </article>
            @endforeach

            <article class="tile reveal flex flex-col bg-sun-soft">
                <h2 class="display-font text-3xl font-extrabold text-ink sm:text-4xl">{{ __('Développement sur mesure') }}</h2>
                <p class="mt-4 max-w-prose text-base text-muted">{{ __('Un site ou une application pour votre activité. Le prix est fixé sur devis avant le début du travail, puis payé par un lien de paiement Stripe.') }}</p>
                <a href="{{ \App\Support\Locale::route('contact') }}" class="btn-primary mt-8 self-start">{{ __('Demander un devis') }}</a>
            </article>
        </div>

        <div class="tile reveal mt-4">
            <h2 class="display-font text-2xl font-extrabold text-ink">{{ __('Paiement') }}</h2>
            <p class="mt-4 max-w-prose text-sm leading-relaxed text-muted">{{ __('Les paiements se font par carte bancaire via Stripe. Je ne vois ni ne conserve vos numéros de carte. Pour toute question : :email.', ['email' => config('site.contact_email')]) }}</p>
            <div class="mt-6 flex flex-wrap gap-x-6 gap-y-3 text-sm font-bold text-ink">
                <a href="{{ \App\Support\Locale::route('conditions') }}" class="underline decoration-line underline-offset-4 hover:text-accent">{{ __('Conditions de vente') }}</a>
                <a href="{{ \App\Support\Locale::route('conditions') }}#remboursement" class="underline decoration-line underline-offset-4 hover:text-accent">{{ __('Remboursement') }}</a>
                <a href="{{ \App\Support\Locale::route('confidentialite') }}" class="underline decoration-line underline-offset-4 hover:text-accent">{{ __('Confidentialité') }}</a>
                <a href="{{ \App\Support\Locale::route('tokushoho') }}" class="underline decoration-line underline-offset-4 hover:text-accent">{{ __('Mentions commerciales (特定商取引法)') }}</a>
            </div>
        </div>
    </section>
@endsection
