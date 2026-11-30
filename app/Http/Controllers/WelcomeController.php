<?php

namespace App\Http\Controllers;

use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

class WelcomeController extends Controller
{
    /**
     * Affiche la page d'accueil : hero, à propos, projets phares, stack et appel à l'action.
     */
    public function index(): View
    {
        return view('welcome', [
            'title' => 'Audric Rosier — Développeur web & designer graphique',
            'description' => 'Portfolio et vitrine de projets d’Audric Rosier, développeur web et designer graphique au Japon.',
            'featuredProjects' => $this->featuredProjects(),
            'techStack' => $this->techStack(),
        ]);
    }

    /**
     * Projets phares mis en avant sur l’accueil.
     *
     * @return array<int, array<string, mixed>>
     */
    private function featuredProjects(): array
    {
        $projects = $this->projects();

        return array_slice($projects, 0, 2);
    }

    /**
     * Liste complète des projets de la vitrine.
     *
     * @return array<int, array<string, mixed>>
     */
    private function projects(): array
    {
        return [
            [
                'slug' => 'kanatraining',
                'name' => 'Kanatraining',
                'url' => 'https://kana.audricrosier.be/',
                'description' => 'Un site pour apprendre le Kana japonais et partager ses compétences.',
                'description_en' => 'A site to study Japanese Kana and share your skills.',
                'icon' => 'fa-language',
                'tech' => [
                    ['name' => 'HTML', 'level' => 'Avancé', 'icon' => 'fa-html5', 'description' => ''],
                    ['name' => 'CSS', 'level' => 'Avancé', 'icon' => 'fa-css3-alt', 'description' => ''],
                    ['name' => 'JavaScript', 'level' => 'Intermédiaire', 'icon' => 'fa-js', 'description' => ''],
                    ['name' => 'PHP', 'level' => 'Intermédiaire', 'icon' => 'fa-php', 'description' => ''],
                    ['name' => 'MySQL', 'level' => 'Intermédiaire', 'icon' => 'fa-database', 'description' => ''],
                ],
            ],
            [
                'slug' => 'photographics',
                'name' => 'Photographics',
                'url' => 'http://photo.audricrosier.be/',
                'description' => "Un site vitrine que tout photographe peut dupliquer pour un usage facilement configurable.",
                'description_en' => 'My final project, a website that any photographer can duplicate to use as a showcase site easily configurable.',
                'icon' => 'fa-camera',
                'tech' => [
                    ['name' => 'HTML', 'level' => 'Avancé', 'icon' => 'fa-html5', 'description' => ''],
                    ['name' => 'CSS', 'level' => 'Avancé', 'icon' => 'fa-css3-alt', 'description' => ''],
                    ['name' => 'JavaScript', 'level' => 'Intermédiaire', 'icon' => 'fa-js', 'description' => ''],
                    ['name' => 'PHP', 'level' => 'Intermédiaire', 'icon' => 'fa-php', 'description' => ''],
                    ['name' => 'MySQL', 'level' => 'Intermédiaire', 'icon' => 'fa-database', 'description' => ''],
                ],
            ],
        ];
    }

    /**
     * Compétences clés affichées sur l’accueil.
     *
     * @return array<int, array<string, mixed>>
     */
    private function techStack(): array
    {
        return [
            ['name' => 'HTML', 'icon' => 'fa-html5', 'level' => 'Avancé'],
            ['name' => 'CSS', 'icon' => 'fa-css3-alt', 'level' => 'Avancé'],
            ['name' => 'JavaScript', 'icon' => 'fa-js', 'level' => 'Intermédiaire'],
            ['name' => 'PHP', 'icon' => 'fa-php', 'level' => 'Intermédiaire'],
            ['name' => 'MySQL', 'icon' => 'fa-database', 'level' => 'Intermédiaire'],
            ['name' => 'Laravel', 'icon' => 'fa-laravel', 'level' => 'Débutant'],
            ['name' => 'NodeJS', 'icon' => 'fa-node-js', 'level' => 'Débutant'],
        ];
    }
}
