<?php

namespace App\Http\Controllers;

use App\Support\PortfolioData;
use Illuminate\Contracts\View\View;

class WelcomeController extends Controller
{
    /**
     * Affiche la page d'accueil : hero, à propos, projets phares, stack et appel à l'action.
     */
    public function index(): View
    {
        return view('welcome', [
            'title' => __('Audric Rosier — Développeur web & designer graphique'),
            'description' => __('Audric Rosier, développeur web et designer graphique installé au Japon : applications Laravel, sites WordPress, extensions Home Assistant. Ouvert aux missions et aux postes.'),
            'featuredProjects' => $this->featuredProjects(),
            'techStack' => PortfolioData::techStack(),
        ]);
    }

    /**
     * Projets phares mis en avant sur l’accueil.
     *
     * @return array<int, array<string, mixed>>
     */
    private function featuredProjects(): array
    {
        return array_slice(PortfolioData::projects(), 0, 4);
    }
}
