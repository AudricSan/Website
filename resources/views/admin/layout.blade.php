<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>{{ $title ?? 'Administration' }} — Audric Rosier</title>
        <meta name="robots" content="noindex, nofollow">
        <link rel="icon" type="image/svg+xml" href="/favicon.svg">
        @vite(['resources/css/app.css'])
    </head>
    <body class="min-h-screen bg-bg">
        <header class="border-b border-line bg-white">
            <div class="container-site flex h-16 items-center justify-between gap-4">
                <a href="{{ route('admin.index') }}" class="display-font text-lg font-extrabold text-ink">Administration<span class="text-accent">.</span></a>
                @if (session('admin_authenticated'))
                    <div class="flex items-center gap-3 text-sm font-bold">
                        <a href="{{ route('welcome') }}" target="_blank" rel="noopener" class="text-muted hover:text-ink">Voir le site</a>
                        <a href="{{ route('admin.settings') }}" class="text-muted hover:text-ink">Paramètres</a>
                        <form method="POST" action="{{ route('admin.logout') }}">
                            @csrf
                            <button type="submit" class="rounded-full border border-line px-4 py-2 text-ink hover:bg-bg">Déconnexion</button>
                        </form>
                    </div>
                @endif
            </div>
        </header>
        <main class="container-site py-10">
            @yield('content')
        </main>
    </body>
</html>
