<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com"><link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&display=swap" rel="stylesheet">
    <style>
        :root{--bg:#fff;--ink:#111;--muted:#666;--line:#ddd;--soft:#f5f5f5}
        *{box-sizing:border-box;margin:0} body{font-family:'Inter',sans-serif;background:var(--bg);color:var(--ink);line-height:1.6;font-size:15px}
        a{color:inherit;text-decoration:none} a:hover{color:#000}
        .wrap{max-width:1320px;margin:0 auto;padding:0 28px}
        .nav{display:grid;grid-template-columns:1fr 1fr 1fr;padding:28px 0;border-bottom:1px solid var(--line);font-size:13px}
        .nav div:nth-child(2){text-align:center;color:var(--muted)} .nav div:nth-child(3){text-align:right}
        .hero{display:grid;grid-template-columns:repeat(12,1fr);gap:24px;padding:88px 0;border-bottom:1px solid var(--line)}
        .hero-left{grid-column:1/8} .hero-right{grid-column:9/13}
        .kicker{font-size:12px;text-transform:uppercase;letter-spacing:.16em;color:var(--muted);margin-bottom:24px}
        h1{font-size:clamp(42px,6vw,82px);line-height:1;letter-spacing:-.04em;font-weight:500;max-width:900px}
        .lede{font-size:17px;color:var(--muted);max-width:520px;margin-top:28px}
        .portrait{width:100%;aspect-ratio:4/5;object-fit:cover;filter:grayscale(100%);display:block}
        .meta{margin-top:20px;padding-top:20px;border-top:1px solid var(--line);display:grid;gap:8px;font-size:13px;color:var(--muted)}
        .section{display:grid;grid-template-columns:repeat(12,1fr);gap:24px;padding:64px 0;border-bottom:1px solid var(--line)}
        .s-label{grid-column:1/4;font-size:12px;text-transform:uppercase;letter-spacing:.16em;color:var(--muted)}
        .s-body{grid-column:4/13}
        h2{font-size:32px;font-weight:500;letter-spacing:-.03em;margin-bottom:32px}
        .project{display:grid;grid-template-columns:1fr 2fr auto;gap:24px;padding:24px 0;border-top:1px solid var(--line);align-items:start}
        .project:first-child{border-top:0;padding-top:0}
        .project h3{font-size:22px;font-weight:500} .project p{color:var(--muted);max-width:560px}
        .project .ptech{font-size:13px;color:var(--muted);margin-top:8px} .project a{font-size:13px;border-bottom:1px solid var(--line);padding-bottom:2px}
        .rows .row{display:grid;grid-template-columns:200px 1fr 140px;gap:24px;padding:16px 0;border-top:1px solid var(--line)}
        .rows .row:first-child{border-top:0;padding-top:0} .muted{color:var(--muted)}
        .contact-mail{font-size:clamp(28px,4.5vw,64px);letter-spacing:-.03em;font-weight:500;display:inline-block;margin-top:16px;border-bottom:1px solid var(--ink)}
        .footer{padding:28px 0;display:flex;justify-content:space-between;gap:16px;font-size:13px;color:var(--muted)}
        .switcher{position:fixed;bottom:16px;right:16px;display:flex;gap:0;background:#fff;border:1px solid var(--line);z-index:50}
        .switcher a{color:var(--muted);font-size:12px;padding:10px 12px;border-right:1px solid var(--line)} .switcher a:last-child{border-right:0}
        .switcher a.active{color:var(--ink);background:var(--soft);font-weight:500}
        @media(max-width:900px){.nav,.hero,.section,.project,.rows .row{grid-template-columns:1fr}.nav div{text-align:left!important}.hero-left,.hero-right,.s-label,.s-body{grid-column:auto}}
    </style>
</head>
<body>
<div class="wrap">
    <nav class="nav">
        <div>Audric Rosier</div>
        <div>Développeur web & designer graphique</div>
        <div>Japon / 2026</div>
    </nav>

    <section class="hero">
        <div class="hero-left">
            <p class="kicker">Portfolio</p>
            <h1>Concevoir. Développer. Livrer.</h1>
            <p class="lede">Je crée des expériences web où la clarté visuelle soutient la fonction. Un travail attentif, du design au code.</p>
        </div>
        <div class="hero-right">
            <img class="portrait" src="/images/me.jpg" alt="Portrait d’Audric Rosier" width="775" height="969">
            <div class="meta"><span>Basé au Japon</span><span>FR / EN / JA</span><span>Disponible pour projets sélectionnés</span></div>
        </div>
    </section>

    <section class="section">
        <div class="s-label">01 / Projets</div>
        <div class="s-body">
            <h2>Sélection</h2>
            @foreach($projects as $project)
            <article class="project">
                <h3>{{ $project['name'] }}</h3>
                <div>
                    <p>{{ $project['description'] }}</p>
                    <p class="ptech">{{ implode(', ', $project['tech']) }}</p>
                </div>
                <a href="{{ $project['url'] }}" target="_blank" rel="noopener noreferrer">Voir</a>
            </article>
            @endforeach
        </div>
    </section>

    <section class="section">
        <div class="s-label">02 / Compétences</div>
        <div class="s-body rows">
            @foreach($techStack as $t)
            <div class="row"><span>{{ $t['name'] }}</span><span class="muted">Développement web</span><span class="muted">{{ $t['level'] }}</span></div>
            @endforeach
        </div>
    </section>

    <section class="section">
        <div class="s-label">03 / Parcours</div>
        <div class="s-body rows">
            @foreach($experiences as $e)
            <div class="row"><span>{{ $e['period'] }}</span><span>{{ $e['role'] }} <span class="muted">— {{ $e['company'] }}</span></span><span class="muted">{{ $e['city'] }}</span></div>
            @endforeach
        </div>
    </section>

    <section class="section">
        <div class="s-label">04 / Contact</div>
        <div class="s-body">
            <p class="muted">Un projet, une idée, une collaboration.</p>
            <a class="contact-mail" href="mailto:audricrosier@gmail.com">audricrosier@gmail.com</a>
        </div>
    </section>

    <footer class="footer">
        <span>© {{ date('Y') }} Audric Rosier</span>
        <a href="{{ route('versions.index') }}">Toutes les versions</a>
    </footer>
</div>
<div class="switcher">@foreach($versions as $v)<a href="{{ route('versions.show',$v) }}" class="{{ $current===$v?'active':'' }}">{{ strtoupper($v) }}</a>@endforeach</div>
</body>
</html>
