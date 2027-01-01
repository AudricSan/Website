<?php

namespace App\Http\Controllers;

use App\Support\PortfolioData;
use Illuminate\Contracts\View\View;

/**
 * Applications vendues et pages légales demandées par Stripe.
 */
class PageController extends Controller
{
    public function apps(): View
    {
        return view('apps', [
            'title' => __('Applications — Audric Rosier'),
            'description' => __('Applications d’Audric Rosier : version gratuite, options payantes et développement sur mesure.'),
            'apps' => array_values(array_filter(PortfolioData::apps(), fn (array $app): bool => (bool) ($app['visible'] ?? false))),
        ]);
    }

    public function conditions(): View
    {
        return view('conditions', [
            'title' => __('Conditions de vente et remboursement — Audric Rosier'),
            'description' => __('Conditions de vente, de résiliation et de remboursement des applications et prestations d’Audric Rosier.'),
        ]);
    }

    public function privacy(): View
    {
        return view('confidentialite', [
            'title' => __('Confidentialité — Audric Rosier'),
            'description' => __('Données collectées par le site et les applications d’Audric Rosier, et comment les faire supprimer.'),
        ]);
    }

    public function tokushoho(): View
    {
        return view('tokushoho', [
            'title' => __('Mentions commerciales (特定商取引法に基づく表記) — Audric Rosier'),
            'description' => __('Informations sur le vendeur exigées par la loi japonaise sur les transactions commerciales.'),
        ]);
    }
}
