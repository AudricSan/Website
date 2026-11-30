<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com"><link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Anton&family=Space+Grotesk:wght@400;500;700&display=swap" rel="stylesheet">
    <style>
        :root{--bg:#f4f1ea;--ink:#111;--accent:#ff3b00;--line:#111;}
        *{box-sizing:border-box;margin:0} body{font-family:'Space Grotesk',sans-serif;background:var(--bg);color:var(--ink);line-height:1.5}
        a{color:inherit} .wrap{max-width:1280px;margin:0 auto;padding:0 24px}
        .nav{display:flex;justify-content:space-between;align-items:center;padding:24px 0;border-bottom:3px solid var(--line);font-weight:700;text-transform:uppercase;font-size:13px;letter-spacing:.08em}
        .hero{padding:72px 0;border-bottom:3px solid var(--line)} .kicker{font-weight:700;text-transform:uppercase;letter-spacing:.12em;font-size:13px}
        h1{font-family:'Anton',sans-serif;font-size:clamp(64px,11vw,170px);line-height:.9;letter-spacing:.01em;margin:24px 0;text-transform:uppercase}
        h1 span{color:var(--accent)} .lede{max-width:720px;font-size:clamp(20px,2.3vw,32px);font-weight:500}
        .grid{display:grid;grid-template-columns:1.3fr .7fr;border-bottom:3px solid var(--line)} .panel{padding:48px 32px} .panel+.panel{border-left:3px solid var(--line)}
        .label{font-size:12px;font-weight:700;text-transform:uppercase;letter-spacing:.14em;margin-bottom:20px;color:#333}
        h2{font-family:'Anton',sans-serif;font-size:clamp(40px,6vw,88px);line-height:.95;text-transform:uppercase;margin-bottom:24px}
        .projects{border-bottom:3px solid var(--line)} .project{display:grid;grid-template-columns:120px 1fr auto;gap:24px;padding:32px 0;border-top:2px solid var(--line);align-items:start}
        .project h3{font-size:clamp(28px,4vw,52px);font-weight:700;line-height:1} .project p{max-width:640px;margin-top:10px;color:#333}
        .btn{display:inline-flex;padding:14px 20px;border:2px solid var(--line);text-decoration:none;font-weight:700;text-transform:uppercase;font-size:13px;letter-spacing:.08em}
        .btn:hover{background:var(--ink);color:var(--bg)} .list{list-style:none;padding:0;display:grid;gap:0}
        .list li{display:flex;justify-content:space-between;padding:16px 0;border-top:2px solid var(--line);font-size:18px}
        .footer{padding:48px 0;display:flex;justify-content:space-between;gap:24px;flex-wrap:wrap;font-weight:500}
        .switcher{position:fixed;bottom:16px;right:16px;display:flex;gap:6px;background:#111;padding:8px;z-index:50}
        .switcher a{color:#f4f1ea;text-decoration:none;font-size:12px;padding:8px 10px;font-weight:700}.switcher a.active,.switcher a:hover{background:var(--accent)}
        @media(max-width:900px){.grid,.project{grid-template-columns:1fr}.panel+.panel{border-left:0;border-top:3px solid var(--line)}}
    </style>
</head>
<body>
<div class="wrap">
    <nav class="nav"><div>Audric Rosier / Portfolio</div><div>Belgique → Japon</div></nav>
    <section class="hero">
        <p class="kicker">Développeur web & designer graphique</p>
        <h1>Construire<br><span>le web.</span></h1>
        <p class="lede">Je conçois des sites qui ont du caractère et du fond. Design, code, mise en production — sans décor inutile.</p>
    </section>
    <section class="grid">
        <div class="panel">
            <p class="label">Projets</p>
            <h2>Sélection</h2>
            <div class="projects">
                @foreach($projects as $i => $project)
                <article class="project">
                    <div class="label">0{{ $i+1 }}</div>
                    <div><h3>{{ $project['name'] }}</h3><p>{{ $project['description'] }}</p></div>
                    <a class="btn" href="{{ $project['url'] }}" target="_blank" rel="noopener noreferrer">Voir</a>
                </article>
                @endforeach
            </div>
        </div>
        <div class="panel">
            <p class="label">Stack</p>
            <ul class="list">@foreach($techStack as $t)<li><span>{{ $t['name'] }}</span><span>{{ $t['level'] }}</span></li>@endforeach</ul>
            <p class="label" style="margin-top:40px">Contact</p>
            <p style="font-size:24px;font-weight:700;word-break:break-word"><a href="mailto:audricrosier@gmail.com">audricrosier@gmail.com</a></p>
        </div>
    </section>
    <footer class="footer"><div>FR / EN / JA</div><div><a href="{{ route('versions.index') }}">Toutes les versions</a></div></footer>
</div>
<div class="switcher">@foreach($versions as $v)<a href="{{ route('versions.show',$v) }}" class="{{ $current===$v?'active':'' }}">{{ strtoupper($v) }}</a>@endforeach</div>
</body>
</html>
