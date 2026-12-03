<?php

namespace App\Http\Controllers;

use App\Support\PortfolioData;
use Illuminate\Contracts\View\View;

class TechnologyController extends Controller
{
    public function index(): View
    {
        return view('technologie', [
            'title' => 'Technologie — Audric Rosier',
            'description' => 'Compétences techniques d’Audric Rosier : HTML, CSS, JavaScript, PHP, MySQL, Laravel, NodeJS.',
            'technologies' => PortfolioData::techStack(),
        ]);
    }
}
