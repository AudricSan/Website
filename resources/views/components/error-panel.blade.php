@props([
    'code' => '404',
    'title' => 'Page introuvable',
    'message' => '',
    'mascot' => '/images/mascot/errors/http-404.svg',
    'mascotAlt' => 'Mascotte Tanuki',
    'tone' => 'bg-peach-soft',
])

@php
    $digits = str_split($code);
@endphp

<section class="container-site section-site" aria-labelledby="error-title">
    <div class="mx-auto grid max-w-5xl gap-4 md:grid-cols-5">
        <div class="tile reveal flex flex-col justify-center md:col-span-3 {{ $tone }}">
            <p class="eyebrow">{{ __('Erreur') }} {{ $code }}</p>

            <p class="display-font mt-5 flex text-8xl font-extrabold leading-none text-ink sm:text-9xl" aria-hidden="true">
                <span>{{ $digits[0] ?? '' }}</span><span class="text-accent">{{ $digits[1] ?? '' }}</span><span>{{ $digits[2] ?? '' }}</span>
            </p>

            <h1 id="error-title" class="display-font mt-6 text-3xl font-extrabold text-ink sm:text-4xl">{{ $title }}</h1>
            <p class="mt-4 max-w-xl text-lg text-muted" role="alert">{{ $message }}</p>

            <div class="mt-8 flex flex-wrap gap-3">
                <a href="{{ \App\Support\Locale::route('welcome') }}" class="btn-primary">{{ __('Retour à l’accueil') }}</a>
                <a href="{{ \App\Support\Locale::route('contact') }}" class="btn-ghost">{{ __('Me contacter') }}</a>
            </div>
        </div>

        <div class="tile reveal flex items-center justify-center overflow-hidden bg-white md:col-span-2">
            <img src="{{ $mascot }}" alt="{{ $mascotAlt }}" width="1254" height="1254" class="w-52 sm:w-64" loading="eager" decoding="async">
        </div>
    </div>
</section>
