<?php

namespace App\Http\Controllers;

use App\Support\PortfolioData;
use Illuminate\Contracts\View\View;

class ExperienceController extends Controller
{
    public function index(): View
    {
        return view('experience', [
            'title' => __('Expérience — Audric Rosier'),
            'description' => __('Expériences professionnelles et formation d’Audric Rosier, développeur web et designer graphique.'),
            'experiences' => PortfolioData::experiences(),
            'educations' => PortfolioData::educations(),
        ]);
    }
}
