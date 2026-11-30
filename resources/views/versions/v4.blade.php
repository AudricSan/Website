<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com"><link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Fraunces:opsz,wght@9..144,600;9..144,800&family=Nunito:wght@400;600;700&display=swap" rel="stylesheet">
    <style>
        :root{--bg:#fbf7f1;--card:#fff;--ink:#2b2118;--muted:#74675b;--line:#e7ddd0;--a:#e56b4d;--b:#2f7a72;--c:#f0c46b}
        *{box-sizing:border-box;margin:0} body{font-family:'Nunito',sans-serif;background:var(--bg);color:var(--ink);line-height:1.65}
        a{color:inherit} .wrap{max-width:1180px;margin:0 auto;padding:28px 24px 90px}
        .nav{display:flex;justify-content:space-between;align-items:center;padding:8px 0 28px;font-weight:700}
        .badge{display:inline-block;padding:8px 14px;border-radius:999px;background:#efe4d6;font-size:12px;letter-spacing:.08em;text-transform:uppercase;color:#5d4d40}
        .grid{display:grid;grid-template-columns:1.2fr .8fr;gap:20px}
        .box{background:var(--card);border:1px solid var(--line);border-radius:28px;padding:32px}
        h1,h2,h3{font-family:'Fraunces',serif;line-height:1.05} h1{font-size:clamp(42px,7vw,84px);letter-spacing:-.03em;margin:20px 0}
        h1 span{color:var(--a)} .lede{font-size:18px;color:var(--muted);max-width:560px}
        .hero-img{padding:16px;display:flex;align-items:end;background:linear-gradient(180deg,#fff,#f4eadf)} .hero-img img{width:100%;border-radius:20px;aspect-ratio:4/5;object-fit:cover}
        .actions{display:flex;gap:12px;flex-wrap:wrap;margin-top:28px}
        .btn{padding:14px 20px;border-radius:999px;text-decoration:none;font-weight:700;font-size:14px}.btn.primary{background:var(--ink);color:#fff}.btn.ghost{border:1px solid var(--line);background:#fff}
        .section{margin-top:20px} .label{font-size:12px;font-weight:700;letter-spacing:.14em;text-transform:uppercase;color:var(--muted);margin-bottom:14px}
        h2{font-size:40px;margin-bottom:16px} .projects{display:grid;grid-template-columns:1fr 1fr;gap:20px}
        .project h3{font-size:30px;margin-bottom:8px} .project p{color:var(--muted)} .techs{display:flex;flex-wrap:wrap;gap:8px;margin-top:16px}
        .tech{font-size:12px;font-weight:700;padding:6px 10px;border-radius:999px;background:#f4ece1;color:#5a4d41}
        .project a{display:inline-block;margin-top:18px;font-weight:700;color:var(--b);text-decoration:none}
        .cols{display:grid;grid-template-columns:1fr 1fr 1fr;gap:20px}
        .stat{font-family:'Fraunces',serif;font-size:28px;color:var(--a)} .small{font-size:14px;color:var(--muted)}
        .list{list-style:none;padding:0}.list li{padding:12px 0;border-bottom:1px solid var(--line);display:flex;justify-content:space-between;gap:12px;font-size:15px}
        .contact{display:flex;justify-content:space-between;gap:24px;align-items:center;flex-wrap:wrap;background:var(--ink);color:#fff}.contact p{color:#d7cec3}
        .contact a.mail{color:var(--c);font-family:'Fraunces',serif;font-size:clamp(28px,4vw,48px);text-decoration:none}
        .switcher{position:fixed;bottom:16px;right:16px;display:flex;gap:6px;background:#fff;border:1px solid var(--line);padding:8px;border-radius:999px;z-index:50}
        .switcher a{color:var(--muted);text-decoration:none;font-size:12px;padding:8px 10px;border-radius:999px;font-weight:700}.switcher a.active{background:var(--ink);color:#fff}
        @media(max-width:900px){.grid,.projects,.cols{grid-template-columns:1fr}}
    </style>
</head>
<body>
<div class="wrap">
    <nav class="nav"><span>Audric Rosier</span><span class="badge">Portfolio carnet</span></nav>
    <section class="grid">
        <div class="box">
            <span class="badge">Développeur web & designer graphique</span>
            <h1>Des projets web avec <span>une vraie voix.</span></h1>
            <p class="lede">Je crée des sites qui mêlent identité visuelle, clarté et développement solide. Basé au Japon, ouvert aux beaux projets.</p>
            <div class="actions"><a class="btn primary" href="#projets">Voir mes projets</a><a class="btn ghost" href="mailto:audricrosier@gmail.com">Discuter</a></div>
        </div>
        <div class="box hero-img"><img src="/images/me.jpg" alt="Portrait d’Audric Rosier" width="775" height="969"></div>
    </section>

    <section class="section projects" id="projets">
        @foreach($projects as $project)
        <article class="box project">
            <p class="label">Projet sélectionné</p>
            <h3>{{ $project['name'] }}</h3>
            <p>{{ $project['description'] }}</p>
            <div class="techs">@foreach($project['tech'] as $t)<span class="tech">{{ $t }}</span>@endforeach</div>
            <a href="{{ $project['url'] }}" target="_blank" rel="noopener noreferrer">Visiter le site →</a>
        </article>
        @endforeach
    </section>

    <section class="section cols">
        <div class="box">
            <p class="label">Stack</p>
            <ul class="list">@foreach($techStack as $t)<li><span>{{ $t['name'] }}</span><span class="small">{{ $t['level'] }}</span></li>@endforeach</ul>
        </div>
        <div class="box">
            <p class="label">Expérience</p>
            <ul class="list">@foreach($experiences as $e)<li><span>{{ $e['role'] }}</span><span class="small">{{ $e['period'] }}</span></li>@endforeach</ul>
        </div>
        <div class="box">
            <p class="label">En bref</p>
            <p class="stat">Design + Code</p>
            <p class="small" style="margin-top:8px">Du concept à la mise en ligne, avec une attention particulière aux détails.</p>
            <p class="stat" style="margin-top:24px;font-size:22px;color:var(--b)">FR / EN / JA</p>
            <p class="small" style="margin-top:8px">Une pratique multilingue, utile pour des projets internationaux.</p>
        </div>
    </section>

    <section class="section box contact">
        <div><p class="label" style="color:#d7cec3">Contact</p><p>Un projet à construire ?</p><a class="mail" href="mailto:audricrosier@gmail.com">audricrosier@gmail.com</a></div>
        <a href="{{ route('versions.index') }}" class="btn ghost" style="color:#fff;border-color:rgba(255,255,255,.25);background:transparent">Toutes les versions</a>
    </section>
</div>
<div class="switcher">@foreach($versions as $v)<a href="{{ route('versions.show',$v) }}" class="{{ $current===$v?'active':'' }}">{{ strtoupper($v) }}</a>@endforeach</div>
</body>
</html>
