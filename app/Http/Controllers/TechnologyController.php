<?php

namespace App\Http\Controllers;

use App\Support\PortfolioData;
use Illuminate\Contracts\View\View;

class TechnologyController extends Controller
{
    public function index(): View
    {
        return view('technologie', [
            'title' => __('Technologie — Audric Rosier'),
            'description' => __('Compétences d’Audric Rosier : PHP et Laravel, JavaScript, MySQL, WordPress, GitHub Actions, Docker, Home Assistant et design graphique.'),
            'technologies' => PortfolioData::techStack(),
        ]);
    }
}
