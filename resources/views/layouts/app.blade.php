<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>{{ $title ?? 'Audric Rosier' }}</title>
        <meta name="description" content="{{ $description ?? __('Portfolio d’Audric Rosier, développeur web et designer graphique basé au Japon.') }}">
        <meta name="theme-color" content="#fffaf2">
        <meta name="color-scheme" content="light">
        <meta name="robots" content="index, follow">
        <meta property="og:type" content="website">
        <meta property="og:site_name" content="Audric Rosier">
        @php
            $ogLocales = ['fr' => 'fr_BE', 'en' => 'en_US', 'ja' => 'ja_JP'];
            $alternates = \App\Support\Locale::alternates();
        @endphp
        <meta property="og:locale" content="{{ $ogLocales[app()->getLocale()] ?? 'fr_BE' }}">
        @foreach ($ogLocales as $code => $ogLocale)
            @if ($code !== app()->getLocale())
                <meta property="og:locale:alternate" content="{{ $ogLocale }}">
            @endif
        @endforeach
        <meta property="og:title" content="{{ $title ?? 'Audric Rosier' }}">
        <meta property="og:description" content="{{ $description ?? __('Portfolio d’Audric Rosier, développeur web et designer graphique basé au Japon.') }}">
        <meta property="og:url" content="{{ url()->current() }}">
        <meta property="og:image" content="{{ url('/images/og-image.jpg') }}">
        <meta property="og:image:width" content="1200">
        <meta property="og:image:height" content="630">
        <meta property="og:image:alt" content="{{ __('Audric Rosier, développeur web et designer graphique au Japon') }}">
        <meta name="twitter:card" content="summary_large_image">
        <meta name="twitter:title" content="{{ $title ?? 'Audric Rosier' }}">
        <meta name="twitter:description" content="{{ $description ?? __('Portfolio d’Audric Rosier, développeur web et designer graphique basé au Japon.') }}">
        <meta name="twitter:image" content="{{ url('/images/og-image.jpg') }}">
        <link rel="canonical" href="{{ url()->current() }}">
        @foreach ($alternates as $code => $href)
            <link rel="alternate" hreflang="{{ $code }}" href="{{ $href }}">
        @endforeach
        @if ($alternates)
            <link rel="alternate" hreflang="x-default" href="{{ $alternates['fr'] }}">
        @endif
        <link rel="sitemap" type="application/xml" href="/sitemap.xml">
        <script>document.documentElement.classList.add('js')</script>
        <script type="application/ld+json">
            {!! json_encode([
                '@context' => 'https://schema.org',
                '@type' => 'Person',
                'name' => 'Audric Rosier',
                'jobTitle' => __('Développeur web & designer graphique'),
                'url' => url('/'),
                'image' => url('/images/me.jpg'),
                'email' => 'mailto:'.config('site.contact_email'),
                'address' => ['@type' => 'PostalAddress', 'addressCountry' => 'JP'],
                'knowsLanguage' => ['fr', 'en', 'ja'],
                'sameAs' => array_values(config('site.profiles')),
            ], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG) !!}
        </script>
        <link rel="icon" type="image/svg+xml" href="/favicon.svg">
        <link rel="icon" type="image/x-icon" href="/favicon.ico" sizes="16x16 32x32 48x48">
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:wght@500;700;800&family=DM+Sans:wght@400;500;700&display=swap" rel="stylesheet">
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="min-h-screen">
        <a href="#main" class="sr-only focus:not-sr-only focus:fixed focus:left-4 focus:top-4 focus:z-[60] focus:rounded-full focus:bg-ink focus:px-4 focus:py-2 focus:text-white">{{ __('Aller au contenu') }}</a>
        <x-site-nav />
        <main id="main" class="pt-24 sm:pt-28">
            @yield('content')
        </main>
        <x-site-footer />
    </body>
</html>
