<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com"><link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:wght@500;700;800&family=DM+Sans:wght@400;500;700&display=swap" rel="stylesheet">
    <style>
        :root{--bg:#fffaf2;--ink:#1f1a17;--muted:#6b6058;--card:#fff;--line:#eadfce;--peach:#ff8a65;--mint:#7bc8a4;--sun:#ffd166;--sky:#84b6f4;--lav:#c9b1ff}
        *{box-sizing:border-box;margin:0} body{font-family:'DM Sans',sans-serif;background:var(--bg);color:var(--ink);line-height:1.6}
        a{color:inherit} .wrap{max-width:1220px;margin:0 auto;padding:24px 20px 90px}
        .nav{display:flex;justify-content:space-between;align-items:center;padding:8px 4px 24px;font-weight:700}
        .pill{display:inline-flex;padding:8px 14px;border-radius:999px;background:#fff;border:1px solid var(--line);font-size:12px}
        .bento{display:grid;grid-template-columns:repeat(12,1fr);gap:16px}
        .tile{background:var(--card);border:1px solid var(--line);border-radius:28px;padding:28px;overflow:hidden}
        .hero{grid-column:span 8;min-height:360px;display:flex;flex-direction:column;justify-content:space-between}
        .portrait{grid-column:span 4;padding:14px} .portrait img{width:100%;height:100%;min-height:330px;object-fit:cover;border-radius:20px;display:block}
        h1,h2,h3{font-family:'Bricolage Grotesque',sans-serif;letter-spacing:-.03em;line-height:.98}
        h1{font-size:clamp(44px,7vw,92px);max-width:760px} h1 .c1{color:#e06245} h1 .c2{color:#2e8b75}
        .lede{max-width:580px;color:var(--muted);font-size:18px;margin-top:20px}
        .actions{display:flex;gap:12px;flex-wrap:wrap;margin-top:24px}
        .btn{padding:13px 18px;border-radius:999px;text-decoration:none;font-weight:700;font-size:14px;border:1px solid var(--line)} .btn.p{background:var(--ink);color:#fff;border-color:var(--ink)}
        .stat{grid-column:span 3} .stat .big{font-family:'Bricolage Grotesque',sans-serif;font-size:34px;line-height:1;margin-bottom:8px}
        .stat p{color:var(--muted);font-size:14px}
        .peach{background:#fff1ec}.mint{background:#eef8f3}.sun{background:#fff8e3}.sky{background:#eef5ff}
        .section-title{grid-column:span 12;padding:10px 4px 0;font-size:12px;text-transform:uppercase;letter-spacing:.18em;color:var(--muted);font-weight:700}
        .project{grid-column:span 6;display:flex;flex-direction:column}
        .project h3{font-size:38px;margin:8px 0 12px} .project p{color:var(--muted)} .tags{display:flex;flex-wrap:wrap;gap:8px;margin-top:18px}
        .tag{font-size:12px;font-weight:700;padding:6px 10px;border-radius:999px;background:rgba(255,255,255,.7);border:1px solid rgba(0,0,0,.06)}
        .project a{margin-top:24px;font-weight:700;text-decoration:none;display:inline-flex;gap:8px}
        .stack{grid-column:span 5} .exp{grid-column:span 4} .about{grid-column:span 3;background:#1f1a17;color:#fff}
        .about p{color:#d6ccc2} .list{list-style:none;padding:0;margin-top:8px}
        .list li{display:flex;justify-content:space-between;gap:12px;padding:12px 0;border-bottom:1px solid var(--line);font-size:14px}
        .exp .list li{border-color:var(--line)} .about .label{color:#ffd166}
        .label{font-size:12px;font-weight:700;text-transform:uppercase;letter-spacing:.16em;color:var(--muted);margin-bottom:12px}
        .contact{grid-column:span 12;background:var(--ink);color:#fff;display:flex;justify-content:space-between;gap:24px;align-items:center;flex-wrap:wrap}
        .contact p{color:#d6ccc2} .contact .mail{font-family:'Bricolage Grotesque',sans-serif;font-size:clamp(28px,4vw,52px);color:var(--sun);text-decoration:none}
        .switcher{position:fixed;bottom:16px;right:16px;display:flex;gap:6px;background:#fff;border:1px solid var(--line);padding:8px;border-radius:999px;z-index:50}
        .switcher a{color:var(--muted);text-decoration:none;font-size:12px;padding:8px 10px;border-radius:999px;font-weight:700}.switcher a.active{background:var(--ink);color:#fff}
        @media(max-width:980px){.hero,.portrait,.project,.stack,.exp,.about,.stat{grid-column:span 12}.portrait img{min-height:280px}}
    </style>
</head>
<body>
<div class="wrap">
    <nav class="nav"><span>Audric Rosier</span><span class="pill">V4B / Bento</span></nav>
    <div class="bento">
        <section class="tile hero">
            <div>
                <span class="pill">Développeur web & designer graphique</span>
                <h1 style="margin-top:24px">Je fabrique des sites <span class="c1">vivants</span> et <span class="c2">précis.</span></h1>
                <p class="lede">Une approche carnet : un peu de couleur, beaucoup de soin, et du code propre pour faire exister de vraies idées sur le web.</p>
            </div>
            <div class="actions"><a class="btn p" href="#projets">Voir les projets</a><a class="btn" href="mailto:audricrosier@gmail.com">Me contacter</a></div>
        </section>
        <div class="tile portrait"><img src="/images/me.jpg" alt="Portrait d’Audric Rosier" width="775" height="969"></div>

        <div class="tile stat peach"><div class="big">Design + Code</div><p>Une seule main pour l’identité visuelle et l’implémentation.</p></div>
        <div class="tile stat mint"><div class="big">Japon</div><p>Basé au Japon, disponible pour collaborations à distance.</p></div>
        <div class="tile stat sun"><div class="big">FR/EN/JA</div><p>Une pratique à l’aise dans plusieurs langues et contextes.</p></div>
        <div class="tile stat sky"><div class="big">Sur mesure</div><p>Des sites pensés pour le projet, pas des gabarits vides.</p></div>

        <div class="section-title" id="projets">Projets sélectionnés</div>
        @foreach($projects as $i => $project)
        <article class="tile project {{ $i === 0 ? 'peach' : 'mint' }}">
            <p class="label">Projet</p>
            <h3>{{ $project['name'] }}</h3>
            <p>{{ $project['description'] }}</p>
            <div class="tags">@foreach($project['tech'] as $t)<span class="tag">{{ $t }}</span>@endforeach</div>
            <a href="{{ $project['url'] }}" target="_blank" rel="noopener noreferrer">Visiter le site →</a>
        </article>
        @endforeach

        <section class="tile stack">
            <p class="label">Stack</p>
            <ul class="list">@foreach($techStack as $t)<li><span>{{ $t['name'] }}</span><span class="muted">{{ $t['level'] }}</span></li>@endforeach</ul>
        </section>
        <section class="tile exp">
            <p class="label">Parcours</p>
            <ul class="list">@foreach($experiences as $e)<li><span>{{ $e['role'] }}</span><span class="muted">{{ $e['period'] }}</span></li>@endforeach</ul>
        </section>
        <section class="tile about">
            <p class="label">Méthode</p>
            <p>Écouter, dessiner, coder, affiner. Je garde les interfaces simples, expressives et utiles.</p>
        </section>

        <section class="tile contact">
            <div><p class="label" style="color:#ffd166">Contact</p><p>Tu as un projet en tête ?</p><a class="mail" href="mailto:audricrosier@gmail.com">audricrosier@gmail.com</a></div>
            <a href="{{ route('versions.index') }}" class="btn" style="color:#fff;border-color:rgba(255,255,255,.25)">Toutes les versions</a>
        </section>
    </div>
</div>
<div class="switcher">@foreach($v4Group as $v)<a href="{{ route('versions.show',$v) }}" class="{{ $current===$v?'active':'' }}">{{ strtoupper($v) }}</a>@endforeach</div>
</body>
</html>
