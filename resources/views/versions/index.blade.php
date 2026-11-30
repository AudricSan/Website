<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:wght@600;700&family=DM+Sans:wght@400;500&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-ink text-paper font-sans">
    <main class="container-site py-20">
        <p class="eyebrow">Explorations design</p>
        <h1 class="display-font mt-6 text-5xl font-semibold tracking-tight sm:text-6xl">5 versions</h1>
        <p class="mt-6 max-w-2xl text-muted">Cinq directions visuelles distinctes pour le même contenu. Ouvre-les et choisis celle qui te ressemble.</p>
        <div class="mt-14 grid gap-px bg-line border border-line md:grid-cols-2">
            @foreach ($versions as $v)
                <a href="{{ route('versions.show', $v['slug']) }}" class="group bg-ink p-8 transition-colors hover:bg-[#171410]">
                    <p class="text-[11px] uppercase tracking-[0.22em] text-muted">{{ strtoupper($v['slug']) }}</p>
                    <h2 class="display-font mt-4 text-3xl font-semibold group-hover:text-accent">{{ $v['name'] }}</h2>
                    <p class="mt-4 text-muted">{{ $v['tone'] }}</p>
                </a>
            @endforeach
        </div>

        <section class="mt-24">
            <p class="eyebrow">Approfondissement</p>
            <h2 class="display-font mt-6 text-4xl font-semibold tracking-tight sm:text-5xl">Variations V4 — Carnet</h2>
            <p class="mt-6 max-w-2xl text-muted">Quatre déclinaisons autour de la direction carnet : plus éditoriale, plus bento, ou plus calme.</p>
            <div class="mt-10 grid gap-px bg-line border border-line md:grid-cols-2">
                @foreach ($v4Explorations as $v)
                    <a href="{{ route('versions.show', $v['slug']) }}" class="group bg-ink p-8 transition-colors hover:bg-[#171410]">
                        <p class="text-[11px] uppercase tracking-[0.22em] text-muted">{{ strtoupper($v['slug']) }}</p>
                        <h3 class="display-font mt-4 text-2xl font-semibold group-hover:text-accent">{{ $v['name'] }}</h3>
                        <p class="mt-4 text-muted">{{ $v['tone'] }}</p>
                    </a>
                @endforeach
            </div>
        </section>
    </main>
</body>
</html>
