<?php

namespace App\Http\Controllers;

use App\Support\PortfolioData;
use Illuminate\Contracts\View\View;

class ProjectController extends Controller
{
    public function index(): View
    {
        return view('projets', [
            'title' => __('Projets — Audric Rosier'),
            'description' => __('Vitrine de projets d’Audric Rosier : sites web conçus et développés de bout en bout.'),
            'projects' => PortfolioData::projects(),
        ]);
    }
}
