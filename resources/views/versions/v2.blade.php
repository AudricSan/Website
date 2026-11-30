<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com"><link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Fraunces:opsz,wght@9..144,500;9..144,700&family=Instrument+Sans:wght@400;500;600&display=swap" rel="stylesheet">
    <style>
        :root{--bg:#f7f4ee;--paper:#fffdf8;--ink:#2a2621;--muted:#726a60;--accent:#8b5e3c;--line:#ddd5c8}
        *{box-sizing:border-box;margin:0} body{font-family:'Instrument Sans',sans-serif;background:var(--bg);color:var(--ink);line-height:1.7}
        a{color:inherit} .wrap{max-width:1120px;margin:0 auto;padding:32px 24px 80px}
        .nav{display:flex;justify-content:space-between;align-items:center;padding:8px 0 40px;color:var(--muted);font-size:14px}
        .hero{display:grid;grid-template-columns:1.1fr .9fr;gap:48px;align-items:end;padding:40px 0 72px;border-bottom:1px solid var(--line)}
        h1,h2,h3{font-family:'Fraunces',serif;font-weight:500;line-height:1.1} h1{font-size:clamp(44px,7vw,88px);letter-spacing:-.03em}
        .lede{margin-top:24px;font-size:19px;color:var(--muted);max-width:560px}
        .portrait{background:var(--paper);border:1px solid var(--line);padding:16px} .portrait img{width:100%;display:block;aspect-ratio:4/5;object-fit:cover}
        .section{padding:64px 0;border-bottom:1px solid var(--line)} .eyebrow{font-size:12px;letter-spacing:.18em;text-transform:uppercase;color:var(--accent);margin-bottom:20px}
        h2{font-size:clamp(32px,4.5vw,56px);margin-bottom:24px} .two{display:grid;grid-template-columns:1fr 1fr;gap:40px}
        .card{background:var(--paper);border:1px solid var(--line);padding:32px} .card h3{font-size:32px;margin-bottom:12px}
        .card p{color:var(--muted);margin-bottom:16px} .tag{display:inline-block;font-size:12px;color:var(--muted);margin-right:12px}
        .link{display:inline-flex;margin-top:12px;color:var(--accent);text-decoration:none;font-weight:600}
        .chips{display:flex;flex-wrap:wrap;gap:12px} .chip{padding:10px 16px;border:1px solid var(--line);background:var(--paper);font-size:14px}
        .contact{padding:72px 0 0;display:grid;grid-template-columns:1fr auto;gap:24px;align-items:end}
        .contact a.mail{font-family:'Fraunces',serif;font-size:clamp(28px,4vw,52px);text-decoration:none;color:var(--accent)}
        .switcher{position:fixed;bottom:16px;right:16px;display:flex;gap:6px;background:var(--paper);border:1px solid var(--line);padding:8px;z-index:50}
        .switcher a{color:var(--muted);text-decoration:none;font-size:12px;padding:8px 10px}.switcher a.active{color:var(--accent);font-weight:600}
        @media(max-width:850px){.hero,.two,.contact{grid-template-columns:1fr}}
    </style>
</head>
<body>
<div class="wrap">
    <nav class="nav"><span>Audric Rosier</span><span>Développeur web · Designer graphique</span></nav>
    <section class="hero">
        <div>
            <p class="eyebrow">Basé au Japon</p>
            <h1>Le soin du design,<br>la rigueur du code.</h1>
            <p class="lede">J’accompagne des projets web de l’idée à la mise en ligne, avec une attention particulière à la clarté, à la typographie et à l’expérience.</p>
        </div>
        <div class="portrait"><img src="/images/me.jpg" alt="Portrait d’Audric Rosier" width="775" height="969"></div>
    </section>
    <section class="section">
        <p class="eyebrow">Projets</p>
        <h2>Travaux choisis</h2>
        <div class="two">
            @foreach($projects as $project)
            <article class="card">
                <h3>{{ $project['name'] }}</h3>
                <p>{{ $project['description'] }}</p>
                <div>@foreach($project['tech'] as $t)<span class="tag">{{ $t }}</span>@endforeach</div>
                <a class="link" href="{{ $project['url'] }}" target="_blank" rel="noopener noreferrer">Visiter le site →</a>
            </article>
            @endforeach
        </div>
    </section>
    <section class="section">
        <p class="eyebrow">Compétences</p>
        <div class="chips">@foreach($techStack as $t)<span class="chip">{{ $t['name'] }} · {{ $t['level'] }}</span>@endforeach</div>
    </section>
    <section class="contact">
        <div><p class="eyebrow">Contact</p><a class="mail" href="mailto:audricrosier@gmail.com">audricrosier@gmail.com</a></div>
        <a href="{{ route('versions.index') }}" style="color:var(--muted);text-decoration:none">Toutes les versions</a>
    </section>
</div>
<div class="switcher">@foreach($versions as $v)<a href="{{ route('versions.show',$v) }}" class="{{ $current===$v?'active':'' }}">{{ strtoupper($v) }}</a>@endforeach</div>
</body>
</html>
