<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com"><link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Source+Serif+4:opsz,wght@8..60,500;8..60,700&family=Manrope:wght@400;500;700&display=swap" rel="stylesheet">
    <style>
        :root{--bg:#f5f1eb;--paper:#fcfaf6;--ink:#2b2722;--muted:#70695f;--line:#ded6ca;--accent:#6f7f58}
        *{box-sizing:border-box;margin:0} body{font-family:'Manrope',sans-serif;background:var(--bg);color:var(--ink);line-height:1.75}
        body::before{content:"";position:fixed;inset:0;pointer-events:none;opacity:.18;background-image:radial-gradient(#8a8277 .5px,transparent .5px);background-size:14px 14px}
        a{color:inherit} .wrap{max-width:1100px;margin:0 auto;padding:36px 24px 96px;position:relative}
        .nav{display:flex;justify-content:space-between;align-items:center;padding-bottom:28px;border-bottom:1px solid var(--line);font-size:14px;color:var(--muted)}
        .hero{padding:72px 0 64px;border-bottom:1px solid var(--line)} .eyebrow{font-size:12px;letter-spacing:.18em;text-transform:uppercase;color:var(--accent);font-weight:700;margin-bottom:20px}
        h1,h2,h3{font-family:'Source Serif 4',serif;font-weight:500;line-height:1.08;letter-spacing:-.02em}
        h1{font-size:clamp(46px,7vw,88px);max-width:850px} .lede{margin-top:28px;max-width:640px;font-size:19px;color:var(--muted)}
        .hero-grid{display:grid;grid-template-columns:1fr 320px;gap:48px;align-items:end;margin-top:40px}
        .portrait{background:var(--paper);border:1px solid var(--line);padding:12px} .portrait img{width:100%;display:block;aspect-ratio:4/5;object-fit:cover;filter:saturate(.85)}
        .facts{display:grid;gap:0;border-top:1px solid var(--line)} .fact{padding:14px 0;border-bottom:1px solid var(--line);display:flex;justify-content:space-between;gap:16px;font-size:14px}
        .section{padding:60px 0;border-bottom:1px solid var(--line)} h2{font-size:clamp(34px,4.5vw,56px);margin-bottom:24px}
        .projects{display:grid;gap:24px} .project{background:var(--paper);border:1px solid var(--line);padding:32px}
        .project-head{display:flex;justify-content:space-between;gap:16px;align-items:baseline;flex-wrap:wrap;margin-bottom:12px}
        .project h3{font-size:34px} .project p{color:var(--muted);max-width:760px}
        .project .meta{margin-top:18px;font-size:14px;color:var(--muted)} .project a{display:inline-block;margin-top:18px;color:var(--accent);text-decoration:none;font-weight:700}
        .cols{display:grid;grid-template-columns:1fr 1fr;gap:48px} .row{padding:14px 0;border-bottom:1px solid var(--line);display:flex;justify-content:space-between;gap:16px;font-size:15px}
        .muted{color:var(--muted)} .contact{padding:64px 0 0;display:flex;justify-content:space-between;gap:24px;align-items:end;flex-wrap:wrap}
        .contact a.mail{font-family:'Source Serif 4',serif;font-size:clamp(32px,4.5vw,60px);color:var(--accent);text-decoration:none}
        .switcher{position:fixed;bottom:16px;right:16px;display:flex;gap:6px;background:var(--paper);border:1px solid var(--line);padding:8px;z-index:50}
        .switcher a{color:var(--muted);text-decoration:none;font-size:12px;padding:8px 10px;font-weight:700}.switcher a.active{background:var(--accent);color:#fff}
        @media(max-width:900px){.hero-grid,.cols{grid-template-columns:1fr}}
    </style>
</head>
<body>
<div class="wrap">
    <nav class="nav"><span>Audric Rosier</span><span>V4C / Calme</span><a href="{{ route('versions.index') }}" style="text-decoration:none;color:inherit">Toutes les versions</a></nav>

    <section class="hero">
        <p class="eyebrow">Portfolio — Développeur web & designer graphique</p>
        <h1>Des interfaces calmes, utiles, bien construites.</h1>
        <p class="lede">Je conçois des sites web avec une attention particulière à la clarté, au rythme visuel et à la qualité d’exécution. Un travail discret, mais solide.</p>
        <div class="hero-grid">
            <div class="facts">
                <div class="fact"><span class="muted">Localisation</span><span>Japon</span></div>
                <div class="fact"><span class="muted">Approche</span><span>Design & développement</span></div>
                <div class="fact"><span class="muted">Langues</span><span>FR / EN / JA</span></div>
                <div class="fact"><span class="muted">Contact</span><a href="mailto:audricrosier@gmail.com" style="color:var(--accent);text-decoration:none">audricrosier@gmail.com</a></div>
            </div>
            <div class="portrait"><img src="/images/me.jpg" alt="Portrait d’Audric Rosier" width="775" height="969"></div>
        </div>
    </section>

    <section class="section">
        <p class="eyebrow">Projets sélectionnés</p>
        <h2>Réalisations</h2>
        <div class="projects">
            @foreach($projects as $project)
            <article class="project">
                <div class="project-head"><h3>{{ $project['name'] }}</h3><a href="{{ $project['url'] }}" target="_blank" rel="noopener noreferrer">Visiter →</a></div>
                <p>{{ $project['description'] }}</p>
                <p class="meta">{{ implode(' · ', $project['tech']) }}</p>
            </article>
            @endforeach
        </div>
    </section>

    <section class="section cols">
        <div>
            <p class="eyebrow">Compétences</p>
            @foreach($techStack as $t)<div class="row"><span>{{ $t['name'] }}</span><span class="muted">{{ $t['level'] }}</span></div>@endforeach
        </div>
        <div>
            <p class="eyebrow">Parcours</p>
            @foreach($experiences as $e)<div class="row"><span>{{ $e['role'] }} <span class="muted">— {{ $e['company'] }}</span></span><span class="muted">{{ $e['period'] }}</span></div>@endforeach
        </div>
    </section>

    <section class="contact">
        <div><p class="eyebrow">Contact</p><a class="mail" href="mailto:audricrosier@gmail.com">Parlons de votre projet</a></div>
        <p class="muted">Réponse soignée, sans précipitation.</p>
    </section>
</div>
<div class="switcher">@foreach($v4Group as $v)<a href="{{ route('versions.show',$v) }}" class="{{ $current===$v?'active':'' }}">{{ strtoupper($v) }}</a>@endforeach</div>
</body>
</html>
