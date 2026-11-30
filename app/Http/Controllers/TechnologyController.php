<?php

namespace App\Http\Controllers;

use App\Support\PortfolioData;
use Illuminate\Contracts\View\View;

class TechnologyController extends Controller
{
    public function index(): View
    {
        $descriptions = [
            'HTML' => 'Structure sémantique, accessibilité et fondations solides du web.',
            'CSS' => 'Mise en page moderne, responsive design, animations et systèmes visuels.',
            'JavaScript' => 'Interactivité, logique front-end et expériences utilisateur dynamiques.',
            'PHP' => 'Logique serveur, APIs, traitement de formulaires et rendu dynamique.',
            'MySQL' => 'Modélisation, requêtes et gestion de données relationnelles.',
            'Laravel' => 'Framework PHP pour des applications robustes, propres et maintenables.',
            'NodeJS' => 'Runtime JavaScript côté serveur pour outils et services performants.',
        ];

        $tech = array_map(fn ($t) => [
            'name' => $t['name'],
            'level' => $t['level'],
            'description' => $descriptions[$t['name']] ?? '',
        ], PortfolioData::techStack());

        return view('technologie', [
            'title' => 'Technologie — Audric Rosier',
            'description' => 'Compétences techniques d’Audric Rosier : HTML, CSS, JavaScript, PHP, MySQL, Laravel, NodeJS.',
            'technologies' => $tech,
        ]);
    }
}
