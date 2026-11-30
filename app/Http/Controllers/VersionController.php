<?php

namespace App\Http\Controllers;

use App\Support\PortfolioData;
use Illuminate\Contracts\View\View;

class VersionController extends Controller
{
    public function index(): View
    {
        return view('versions.index', [
            'title' => '5 versions — Audric Rosier',
            'versions' => [
                ['slug' => 'v1', 'name' => 'Manifeste', 'tone' => 'Brutaliste / éditorial, typographie forte, contraste net.'],
                ['slug' => 'v2', 'name' => 'Atelier', 'tone' => 'Lumineux, calme, inspiré papier et artisanat.'],
                ['slug' => 'v3', 'name' => 'Nuit', 'tone' => 'Cinématique, sombre, ambiance premium.'],
                ['slug' => 'v4', 'name' => 'Carnet', 'tone' => 'Ludique mais propre, mise en page carnet/bento.'],
                ['slug' => 'v5', 'name' => 'Suisse', 'tone' => 'Minimal, grille rigoureuse, presque monochrome.'],
            ],
            'v4Explorations' => [
                ['slug' => 'v4', 'name' => 'Carnet — Base', 'tone' => 'Version de départ, équilibrée et chaleureuse.'],
                ['slug' => 'v4a', 'name' => 'Carnet — Éditorial', 'tone' => 'Plus magazine, case studies, typographie affirmée.'],
                ['slug' => 'v4b', 'name' => 'Carnet — Bento', 'tone' => 'Tuiles colorées, plus ludique, rythme visuel fort.'],
                ['slug' => 'v4c', 'name' => 'Carnet — Calme', 'tone' => 'Plus sobre, professionnel, texture papier.'],
            ],
        ]);
    }

    public function show(string $slug): View
    {
        $versions = [
            'v1' => ['view' => 'versions.v1', 'title' => 'Version 1 — Manifeste'],
            'v2' => ['view' => 'versions.v2', 'title' => 'Version 2 — Atelier'],
            'v3' => ['view' => 'versions.v3', 'title' => 'Version 3 — Nuit'],
            'v4' => ['view' => 'versions.v4', 'title' => 'Version 4 — Carnet'],
            'v4a' => ['view' => 'versions.v4a', 'title' => 'Version 4A — Carnet Éditorial'],
            'v4b' => ['view' => 'versions.v4b', 'title' => 'Version 4B — Carnet Bento'],
            'v4c' => ['view' => 'versions.v4c', 'title' => 'Version 4C — Carnet Calme'],
            'v5' => ['view' => 'versions.v5', 'title' => 'Version 5 — Suisse'],
        ];

        abort_unless(isset($versions[$slug]), 404);

        $v4Group = ['v4', 'v4a', 'v4b', 'v4c'];

        return view($versions[$slug]['view'], [
            'title' => $versions[$slug]['title'],
            'projects' => PortfolioData::projects(),
            'techStack' => PortfolioData::techStack(),
            'experiences' => PortfolioData::experiences(),
            'versions' => array_keys($versions),
            'v4Group' => $v4Group,
            'current' => $slug,
        ]);
    }
}
