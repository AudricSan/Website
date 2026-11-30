<?php

namespace App\Http\Controllers;

use Illuminate\Contracts\View\View;

class ExperienceController extends Controller
{
    public function index(): View
    {
        return view('experience', [
            'title' => 'Expérience — Audric Rosier',
            'description' => 'Expériences professionnelles et formation d’Audric Rosier, développeur web et designer graphique.',
            'experiences' => [
                ['role' => 'Département manager', 'company' => 'Carrefour Market / Intermarché', 'city' => 'Hamme', 'period' => '2022 — 2023', 'description' => 'Gestion de département, coordination d’équipe et sens du service au quotidien.'],
                ['role' => 'Barman / Server', 'company' => 'Pizzeria Volare', 'city' => 'Tourinne La Grosse', 'period' => '2020', 'description' => 'Relation client, rythme soutenu et attention à l’expérience vécue.'],
                ['role' => 'Receptionist', 'company' => 'CHU Saint-Pierre', 'city' => 'Bruxelles', 'period' => '2019', 'description' => 'Accueil, organisation et communication dans un environnement exigeant.'],
                ['role' => 'Junior Designer', 'company' => 'Epansion Partners', 'city' => 'Namur', 'period' => '2018', 'description' => 'Refonte visuelle et adaptation de la charte graphique à de nouveaux supports.'],
            ],
            'educations' => [
                ['name' => 'Développeur web', 'school' => 'IFOSUP', 'city' => 'Wavre', 'period' => '2020 — 2022'],
                ['name' => 'Design & création graphique', 'school' => 'IFAPME', 'city' => 'Perwez', 'period' => '2017 — 2019'],
            ],
        ]);
    }
}
