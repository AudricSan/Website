<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com"><link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Syne:wght@500;700;800&family=Manrope:wght@400;500;700&display=swap" rel="stylesheet">
    <style>
        :root{--bg:#0b0d10;--bg2:#151922;--text:#f5f2eb;--muted:#a7afbe;--line:rgba(245,242,235,.14);--accent:#c8ff5a}
        *{box-sizing:border-box;margin:0} body{font-family:'Manrope',sans-serif;background:radial-gradient(ellipse at top,#18202b 0%,var(--bg) 55%);color:var(--text);line-height:1.6}
        a{color:inherit} .wrap{max-width:1200px;margin:0 auto;padding:0 24px}
        .nav{display:flex;justify-content:space-between;padding:28px 0;border-bottom:1px solid var(--line);font-size:14px;color:var(--muted)}
        .hero{padding:96px 0 72px;display:grid;grid-template-columns:1fr 420px;gap:48px;align-items:center}
        h1,h2,h3{font-family:'Syne',sans-serif;line-height:.95;letter-spacing:-.03em} h1{font-size:clamp(52px,8vw,112px)}
        h1 em{font-style:normal;color:var(--accent)} .lede{margin-top:28px;max-width:620px;font-size:19px;color:var(--muted)}
        .cta{display:flex;gap:16px;margin-top:36px;flex-wrap:wrap}
        .btn{padding:14px 22px;text-decoration:none;font-weight:700;font-size:14px;border:1px solid var(--line)}
        .btn.primary{background:var(--accent);color:#0b0d10;border-color:var(--accent)} .btn.ghost{color:var(--text)}
        .photo{border:1px solid var(--line);padding:10px;background:rgba(255,255,255,.02)} .photo img{width:100%;display:block;aspect-ratio:4/5;object-fit:cover;filter:grayscale(100%) contrast(1.05)}
        .section{padding:72px 0;border-top:1px solid var(--line)} .eyebrow{font-size:12px;text-transform:uppercase;letter-spacing:.22em;color:var(--accent);margin-bottom:18px}
        h2{font-size:clamp(34px,5vw,64px);margin-bottom:28px}
        .projects{display:grid;grid-template-columns:1fr 1fr;gap:24px}
        .card{padding:32px;border:1px solid var(--line);background:linear-gradient(180deg,rgba(255,255,255,.03),transparent)}
        .card h3{font-size:34px;margin-bottom:12px} .card p{color:var(--muted)} .meta{margin-top:20px;font-size:13px;color:var(--muted)}
        .card a{display:inline-block;margin-top:20px;color:var(--accent);text-decoration:none;font-weight:700}
        .cols{display:grid;grid-template-columns:1fr 1fr;gap:48px} .row{display:flex;justify-content:space-between;padding:14px 0;border-bottom:1px solid var(--line)}
        .muted{color:var(--muted)} .contact{display:flex;justify-content:space-between;gap:24px;align-items:end;flex-wrap:wrap}
        .contact .mail{font-family:'Syne',sans-serif;font-size:clamp(28px,4vw,56px);text-decoration:none}
        .switcher{position:fixed;bottom:16px;right:16px;display:flex;gap:6px;background:#0b0d10;border:1px solid var(--line);padding:8px;z-index:50}
        .switcher a{color:var(--muted);text-decoration:none;font-size:12px;padding:8px 10px}.switcher a.active{color:var(--accent)}
        @media(max-width:900px){.hero,.projects,.cols{grid-template-columns:1fr}}
    </style>
</head>
<body>
<div class="wrap">
    <nav class="nav"><span>Audric Rosier</span><span>Portfolio / 2026</span></nav>
    <section class="hero">
        <div>
            <p class="eyebrow">Design & développement web</p>
            <h1>Créer des expériences <em>nettes.</em></h1>
            <p class="lede">Développeur web et designer graphique basé au Japon. Je construis des sites sobres, précis et prêts pour le réel.</p>
            <div class="cta"><a class="btn primary" href="#projets">Voir les projets</a><a class="btn ghost" href="mailto:audricrosier@gmail.com">Me contacter</a></div>
        </div>
        <div class="photo"><img src="/images/me.jpg" alt="Portrait d’Audric Rosier" width="775" height="969"></div>
    </section>
    <section class="section" id="projets">
        <p class="eyebrow">Projets sélectionnés</p><h2>Réalisations</h2>
        <div class="projects">
            @foreach($projects as $project)
            <article class="card">
                <h3>{{ $project['name'] }}</h3>
                <p>{{ $project['description'] }}</p>
                <p class="meta">{{ implode(' / ', $project['tech']) }}</p>
                <a href="{{ $project['url'] }}" target="_blank" rel="noopener noreferrer">Voir le projet</a>
            </article>
            @endforeach
        </div>
    </section>
    <section class="section cols">
        <div>
            <p class="eyebrow">Technologies</p>
            @foreach($techStack as $t)<div class="row"><span>{{ $t['name'] }}</span><span class="muted">{{ $t['level'] }}</span></div>@endforeach
        </div>
        <div>
            <p class="eyebrow">Parcours</p>
            @foreach($experiences as $e)<div class="row"><span>{{ $e['role'] }}<div class="muted" style="font-size:14px">{{ $e['company'] }}</div></span><span class="muted">{{ $e['period'] }}</span></div>@endforeach
        </div>
    </section>
    <section class="section contact">
        <div><p class="eyebrow">Un projet ?</p><a class="mail" href="mailto:audricrosier@gmail.com">audricrosier@gmail.com</a></div>
        <a href="{{ route('versions.index') }}" class="muted" style="text-decoration:none">Toutes les versions</a>
    </section>
</div>
<div class="switcher">@foreach($versions as $v)<a href="{{ route('versions.show',$v) }}" class="{{ $current===$v?'active':'' }}">{{ strtoupper($v) }}</a>@endforeach</div>
</body>
</html>
