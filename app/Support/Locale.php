<?php

namespace App\Support;

/**
 * Langues du site public : le français est à la racine, les autres sous /en et /ja.
 */
class Locale
{
    /** @var array<string, string> */
    public const LOCALES = ['fr' => 'Français', 'en' => 'English', 'ja' => '日本語'];

    /**
     * URL d'une route publique dans la langue donnée (langue courante par défaut).
     */
    public static function route(string $name, ?string $locale = null): string
    {
        $locale ??= app()->getLocale();

        return $locale === 'fr' ? route($name) : route("{$locale}.{$name}");
    }

    /**
     * Nom de route sans préfixe de langue.
     */
    public static function baseName(?string $routeName): ?string
    {
        return $routeName === null ? null : preg_replace('/^(en|ja)\./', '', $routeName);
    }

    /**
     * URL de la page courante dans chaque langue ; vide hors des pages publiques.
     *
     * @return array<string, string>
     */
    public static function alternates(): array
    {
        $base = self::baseName(request()->route()?->getName());

        if (! in_array($base, ['welcome', 'projets', 'technologie', 'experience', 'contact', 'apps', 'conditions', 'confidentialite', 'tokushoho'], true)) {
            return [];
        }

        return array_map(fn (string $locale): string => self::route($base, $locale), array_combine(array_keys(self::LOCALES), array_keys(self::LOCALES)));
    }
}
