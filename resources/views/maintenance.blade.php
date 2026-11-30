<!DOCTYPE html>
<html lang="fr">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="robots" content="noindex, nofollow">
        <title>Site en maintenance — Audric Rosier</title>
        <link rel="icon" type="image/svg+xml" href="/favicon.svg">
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:wght@500;700;800&family=DM+Sans:wght@400;500;700&display=swap" rel="stylesheet">
        <style>
            :root { color-scheme: light; }
            * { box-sizing: border-box; }
            body {
                margin: 0;
                min-height: 100vh;
                display: grid;
                place-items: center;
                padding: 24px;
                background: #fffaf2;
                color: #1f1a17;
                font-family: 'DM Sans', ui-sans-serif, system-ui, sans-serif;
                -webkit-font-smoothing: antialiased;
            }
            main { width: min(100%, 880px); }
            .card {
                display: grid;
                grid-template-columns: 1fr;
                gap: 16px;
                border: 1px solid #eadfce;
                border-radius: 28px;
                background: #fff;
                padding: 32px;
            }
            @media (min-width: 720px) {
                .card { grid-template-columns: 1.4fr 1fr; padding: 48px; }
            }
            .copy { background: #fff8e3; border-radius: 22px; padding: 32px; }
            .art { display: grid; place-items: center; border-radius: 22px; background: #eef8f3; padding: 24px; }
            .art img { width: min(100%, 260px); height: auto; }
            .eyebrow {
                display: inline-block;
                font-size: 11px;
                font-weight: 700;
                letter-spacing: .18em;
                text-transform: uppercase;
                color: #6b6058;
            }
            h1 {
                margin: 18px 0 0;
                font-family: 'Bricolage Grotesque', ui-sans-serif, system-ui, sans-serif;
                font-size: clamp(2.25rem, 6vw, 3.5rem);
                line-height: 1.02;
                letter-spacing: -.03em;
            }
            h1 span { color: #e06245; }
            p { font-size: 1.05rem; line-height: 1.6; color: #6b6058; margin: 20px 0 0; }
            button {
                margin-top: 28px;
                border: 0;
                border-radius: 999px;
                background: #1f1a17;
                color: #fff;
                padding: 13px 24px;
                font: inherit;
                font-weight: 700;
                font-size: .9rem;
                cursor: pointer;
            }
            button:hover { opacity: .88; }
        </style>
    </head>
    <body>
        <main aria-labelledby="maintenance-title">
            <div class="card">
                <div class="copy">
                    <span class="eyebrow">Audric Rosier · Vitrine</span>
                    <h1 id="maintenance-title">Petite pause <span>côté jardin.</span></h1>
                    <p>Le site est en cours de réparation. Tanuki tient les outils et Kitsune garde le carnet : revenez dans quelques minutes, tout sera prêt.</p>
                    <button type="button" onclick="location.reload()">Actualiser la page</button>
                </div>
                <div class="art">
                    <img src="/images/mascot/errors/maintenance.svg" alt="Kitsune tenant des outils de maintenance" width="1254" height="1254">
                </div>
            </div>
        </main>
    </body>
</html>
