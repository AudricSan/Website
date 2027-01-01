<?php

namespace App\Support;

use Illuminate\Translation\FileLoader;

/**
 * Chargeur de traductions qui applique par-dessus lang/*.json les textes modifiés dans l'administration.
 * Les clés sont fusionnées telles quelles (elles contiennent souvent des points, ce que Lang::addLines casserait).
 */
class OverridableFileLoader extends FileLoader
{
    /**
     * @param  string  $locale
     * @return array<string, string>
     */
    protected function loadJsonPaths($locale): array
    {
        return array_replace(parent::loadJsonPaths($locale), SiteData::textOverrides($locale));
    }
}
