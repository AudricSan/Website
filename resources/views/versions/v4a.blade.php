<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com"><link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Newsreader:opsz,wght@6..72,500;6..72,700&family=DM+Sans:wght@400;500;700&display=swap" rel="stylesheet">
    <style>
        :root{--bg:#f8f4ee;--ink:#1f1a17;--muted:#6e645c;--line:#ddd3c8;--accent:#c44f2f;--paper:#fffaf3}
        *{box-sizing:border-box;margin:0} body{font-family:'DM Sans',sans-serif;background:var(--bg);color:var(--ink);line-height:1.65}
        a{color:inherit} .wrap{max-width:1240px;margin:0 auto;padding:28px 24px 90px}
        .nav{display:flex;justify-content:space-between;align-items:center;padding:10px 0 28px;border-bottom:1px solid var(--line);font-size:13px;text-transform:uppercase;letter-spacing:.12em}
        .hero{display:grid;grid-template-columns:1.15fr .85fr;gap:40px;padding:56px 0;border-bottom:1px solid var(--line)}
        .eyebrow{font-size:12px;text-transform:uppercase;letter-spacing:.18em;color:var(--accent);font-weight:700;margin-bottom:18px}
        h1,h2,h3{font-family:'Newsreader',serif;font-weight:500;line-height:.95;letter-spacing:-.03em}
        h1{font-size:clamp(52px,8vw,112px)} h1 i{font-style:italic;color:var(--accent)}
        .lede{margin-top:28px;max-w:620px;max-width:620px;font-size:20px;color:var(--muted)}
        .meta{display:grid;grid-template-columns:repeat(3,1fr);gap:20px;margin-top:40px;padding-top:24px;border-top:1px solid var(--line)}
        .meta strong{display:block;font-size:12px;text-transform:uppercase;letter-spacing:.14em;color:var(--muted);margin-bottom:6px;font-weight:500}
        .photo{background:var(--paper);border:1px solid var(--line);padding:14px} .photo img{width:100%;display:block;aspect-ratio:4/5;object-fit:cover}
        .section{padding:64px 0;border-bottom:1px solid var(--line)} h2{font-size:clamp(36px,5vw,68px);margin-bottom:28px}
        .story{display:grid;grid-template-columns:280px 1fr;gap:32px;padding:32px 0;border-top:1px solid var(--line)}
        .story:first-of-type{border-top:0;padding-top:0} .story-num{font-size:13px;color:var(--muted);text-transform:uppercase;letter-spacing:.14em}
        .story h3{font-size:48px;margin-bottom:14px} .story p{color:var(--muted);max-width:680px;font-size:17px}
        .story .tags{display:flex;gap:14px;flex-wrap:wrap;margin-top:20px;font-size:14px} .story .tags span{border-bottom:1px solid var(--line);padding-bottom:2px}
        .story a{display:inline-block;margin-top:24px;color:var(--accent);font-weight:700;text-decoration:none}
        .cols{display:grid;grid-template-columns:1fr 1fr;gap:56px}
        .row{display:flex;justify-content:space-between;padding:14px 0;border-bottom:1px solid var(--line);gap:16px}
        .muted{color:var(--muted)} .big-cta{padding:72px 0 0;display:flex;justify-content:space-between;gap:24px;align-items:end;flex-wrap:wrap}
        .big-cta a.mail{font-family:'Newsreader',serif;font-size:clamp(34px,5vw,72px);text-decoration:none;color:var(--accent);line-height:1}
        .switcher{position:fixed;bottom:16px;right:16px;display:flex;gap:6px;background:var(--paper);border:1px solid var(--line);padding:8px;z-index:50}
        .switcher a{color:var(--muted);text-decoration:none;font-size:12px;padding:8px 10px;font-weight:700}.switcher a.active{background:var(--ink);color:var(--bg)}
        @media(max-width:900px){.hero,.story,.cols,.meta{grid-template-columns:1fr}}
    </style>
</head>
<body>
<div class="wrap">
    <nav class="nav"><span>Audric Rosier</span><span>V4A / Éditorial</span><a href="{{ route('versions.index') }}" style="text-decoration:none">Toutes les versions</a></nav>
    <section class="hero">
        <div>
            <p class="eyebrow">Développeur web & designer graphique</p>
            <h1>Le code<br>comme <i>matière.</i></h1>
            <p class="lede">Je conçois des sites web avec l’œil d’un designer et la rigueur d’un développeur. Chaque projet est un objet soigné, pensé pour durer.</p>
            <div class="meta">
                <div><strong>Lieu</strong>Japon</div>
                <div><strong>Pratique</strong>Design + Dev</div>
                <div><strong>Langues</strong>FR / EN / JA</div>
            </div>
        </div>
        <div class="photo"><img src="/images/me.jpg" alt="Portrait d’Audric Rosier" width="775" height="969"></div>
    </section>

    <section class="section">
        <p class="eyebrow">Études de cas</p>
        <h2>Projets sélectionnés</h2>
        @foreach($projects as $i => $project)
        <article class="story">
            <div class="story-num">0{{ $i+1 }} / Projet</div>
            <div>
                <h3>{{ $project['name'] }}</h3>
                <p>{{ $project['description'] }} {{ $project['description_en'] }}</p>
                <div class="tags">@foreach($project['tech'] as $t)<span>{{ $t }}</span>@endforeach</div>
                <a href="{{ $project['url'] }}" target="_blank" rel="noopener noreferrer">Voir le projet →</a>
            </div>
        </article>
        @endforeach
    </section>

    <section class="section cols">
        <div>
            <p class="eyebrow">Outils</p>
            @foreach($techStack as $t)<div class="row"><span>{{ $t['name'] }}</span><span class="muted">{{ $t['level'] }}</span></div>@endforeach
        </div>
        <div>
            <p class="eyebrow">Parcours</p>
            @foreach($experiences as $e)<div class="row"><div>{{ $e['role'] }}<div class="muted" style="font-size:14px">{{ $e['company'] }}</div></div><span class="muted">{{ $e['period'] }}</span></div>@endforeach
        </div>
    </section>

    <section class="big-cta">
        <div><p class="eyebrow">Contact</p><a class="mail" href="mailto:audricrosier@gmail.com">audricrosier@gmail.com</a></div>
        <p class="muted">Ouvert aux collaborations</p>
    </section>
</div>
<div class="switcher">@foreach($v4Group as $v)<a href="{{ route('versions.show',$v) }}" class="{{ $current===$v?'active':'' }}">{{ strtoupper($v) }}</a>@endforeach</div>
</body>
</html>
