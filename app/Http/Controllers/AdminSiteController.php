<?php

namespace App\Http\Controllers;

use App\Support\PortfolioData;
use App\Support\SiteData;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

/**
 * Coordonnées et textes du site, enregistrés en JSON objet (site.json, texts.json).
 */
class AdminSiteController extends Controller
{
    public function site(): View
    {
        $profiles = collect(array_keys(SiteData::contactDefaults()['profiles']))
            ->mapWithKeys(fn (string $name): array => [$name => config('site.profiles')[$name] ?? ''])
            ->all();

        return view('admin.site', ['email' => config('site.contact_email'), 'profiles' => $profiles]);
    }

    public function updateSite(Request $request): RedirectResponse
    {
        $names = array_keys(SiteData::contactDefaults()['profiles']);

        $rules = ['email' => ['required', 'email', 'max:255']];
        foreach ($names as $name) {
            $rules["profiles.$name"] = ['nullable', 'url', 'max:255'];
        }

        $validated = $request->validate($rules, [], ['email' => 'adresse e-mail']);

        SiteData::write('site', [
            'contact_email' => $validated['email'],
            'profiles' => array_filter(
                array_map(fn (string $name): string => trim((string) ($validated['profiles'][$name] ?? '')), array_combine($names, $names)),
                fn (string $url): bool => $url !== '',
            ),
        ]);

        return redirect()->route('admin.site')->with('status', 'Modifications enregistrées.');
    }

    public function resetSite(): RedirectResponse
    {
        PortfolioData::reset('site');

        return redirect()->route('admin.site')->with('status', 'Valeurs d’origine rétablies.');
    }

    public function texts(): View
    {
        $defaults = [];
        $current = [];
        foreach (SiteData::LOCALES as $locale) {
            $defaults[$locale] = SiteData::textDefaults($locale);
            $current[$locale] = SiteData::textOverrides($locale) + $defaults[$locale];
        }

        return view('admin.texts', ['keys' => array_keys($defaults['fr']), 'current' => $current]);
    }

    /**
     * Les champs sont indexés par position (les clés contiennent des points et des crochets) :
     * 3 champs par texte, soit environ 500 variables de formulaire, sous la limite max_input_vars de 1000.
     */
    public function updateTexts(Request $request): RedirectResponse
    {
        $validated = $request->validate(['texts' => ['array'], 'texts.*' => ['array'], 'texts.*.*' => ['nullable', 'string', 'max:3000']]);

        $keys = array_keys(SiteData::textDefaults('fr'));
        $overrides = [];
        foreach (SiteData::LOCALES as $locale) {
            $defaults = SiteData::textDefaults($locale);
            foreach ($validated['texts'][$locale] ?? [] as $index => $value) {
                $key = $keys[$index] ?? null;
                $value = trim((string) $value);
                if ($key !== null && $value !== '' && $value !== ($defaults[$key] ?? null)) {
                    $overrides[$locale][$key] = $value;
                }
            }
        }

        SiteData::write('texts', $overrides);

        return redirect()->route('admin.texts')->with('status', 'Modifications enregistrées.');
    }

    public function resetTexts(): RedirectResponse
    {
        PortfolioData::reset('texts');

        return redirect()->route('admin.texts')->with('status', 'Textes d’origine rétablis.');
    }
}
