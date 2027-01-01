<?php

namespace App\Support;

use Illuminate\Support\Facades\File;

/**
 * Coordonnées (site.json) et textes traduits (texts.json) modifiés depuis l'administration.
 * Ces fichiers sont des objets JSON, contrairement aux rubriques de PortfolioData qui sont des listes.
 */
class SiteData
{
    public const LOCALES = ['fr', 'en', 'ja'];

    /**
     * @return array<string, mixed>
     */
    public static function read(string $name): array
    {
        $path = PortfolioData::path($name);
        $data = is_file($path) ? json_decode((string) file_get_contents($path), true) : null;

        return is_array($data) ? $data : [];
    }

    /**
     * @param  array<string, mixed>  $data
     */
    public static function write(string $name, array $data): void
    {
        $path = PortfolioData::path($name);

        File::ensureDirectoryExists(dirname($path));
        file_put_contents($path, json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES), LOCK_EX);
    }

    /**
     * Valeurs d'origine des coordonnées (config/site.php), sans les surcharges.
     *
     * @return array{contact_email: string, profiles: array<string, string>}
     */
    public static function contactDefaults(): array
    {
        $original = require config_path('site.php');

        return ['contact_email' => $original['contact_email'], 'profiles' => $original['profiles']];
    }

    /**
     * Textes d'origine d'une langue : la clé pour le français, lang/{locale}.json sinon.
     *
     * @return array<string, string>
     */
    public static function textDefaults(string $locale): array
    {
        $english = json_decode((string) file_get_contents(lang_path('en.json')), true) ?: [];

        if ($locale === 'fr') {
            return array_combine(array_keys($english), array_keys($english));
        }

        return json_decode((string) file_get_contents(lang_path("{$locale}.json")), true) ?: [];
    }

    /**
     * Surcharges enregistrées pour une langue (clé => texte).
     *
     * @return array<string, string>
     */
    public static function textOverrides(string $locale): array
    {
        $overrides = self::read('texts')[$locale] ?? [];

        return is_array($overrides) ? $overrides : [];
    }
}
