<?php

namespace App\Support;

/**
 * Description des rubriques modifiables depuis l'administration.
 *
 * Types de champ : `text`, `textarea`, `list` (valeurs séparées par des virgules, stockées en tableau),
 * `checkbox` (case à cocher, stockée en booléen).
 */
class ContentSections
{
    /**
     * @return array<string, array{label: string, singular: string, fields: array<string, array{label: string, type: string, required: bool}>}>
     */
    public static function all(): array
    {
        $sections = [];

        foreach (self::base() as $key => $section) {
            $sections[$key] = self::withTranslations($section, $key);
        }

        return $sections;
    }

    /**
     * Champs traduisibles par rubrique : chacun reçoit des variantes `_en` et `_ja`.
     */
    private const TRANSLATABLE = [
        'projects' => ['name', 'description'],
        'techStack' => ['name', 'level', 'description'],
        'experiences' => ['role', 'company', 'city', 'period', 'description'],
        'educations' => ['name', 'city', 'period'],
        'apps' => ['name', 'description', 'base_price', 'option_price'],
    ];

    /**
     * Ajoute après chaque champ traduisible ses variantes anglaise et japonaise (facultatives).
     *
     * @param  array{label: string, singular: string, fields: array<string, array{label: string, type: string, required: bool}>}  $section
     * @return array{label: string, singular: string, fields: array<string, array{label: string, type: string, required: bool}>}
     */
    private static function withTranslations(array $section, string $key): array
    {
        $fields = [];

        foreach ($section['fields'] as $name => $field) {
            $fields[$name] = $field;

            if (in_array($name, self::TRANSLATABLE[$key] ?? [], true)) {
                foreach (['en' => 'anglais', 'ja' => 'japonais'] as $code => $language) {
                    $fields["{$name}_{$code}"] = ['label' => "{$field['label']} ({$language})", 'type' => $field['type'], 'required' => false];
                }
            }
        }

        return ['fields' => $fields] + $section;
    }

    /**
     * @return array<string, array{label: string, singular: string, fields: array<string, array{label: string, type: string, required: bool}>}>
     */
    private static function base(): array
    {
        return [
            'projects' => [
                'label' => 'Projets',
                'singular' => 'projet',
                'fields' => [
                    'name' => ['label' => 'Nom', 'type' => 'text', 'required' => true],
                    'url' => ['label' => 'Adresse du site', 'type' => 'text', 'required' => true],
                    'description' => ['label' => 'Description', 'type' => 'textarea', 'required' => true],
                    'tech' => ['label' => 'Technologies (séparées par des virgules)', 'type' => 'list', 'required' => false],
                ],
            ],
            'techStack' => [
                'label' => 'Technologies',
                'singular' => 'technologie',
                'fields' => [
                    'name' => ['label' => 'Nom', 'type' => 'text', 'required' => true],
                    'level' => ['label' => 'Niveau', 'type' => 'text', 'required' => true],
                    'description' => ['label' => 'Description', 'type' => 'textarea', 'required' => false],
                ],
            ],
            'experiences' => [
                'label' => 'Expériences',
                'singular' => 'expérience',
                'fields' => [
                    'role' => ['label' => 'Poste', 'type' => 'text', 'required' => true],
                    'company' => ['label' => 'Entreprise', 'type' => 'text', 'required' => true],
                    'city' => ['label' => 'Ville', 'type' => 'text', 'required' => false],
                    'period' => ['label' => 'Période', 'type' => 'text', 'required' => true],
                    'description' => ['label' => 'Description', 'type' => 'textarea', 'required' => false],
                ],
            ],
            'educations' => [
                'label' => 'Formations',
                'singular' => 'formation',
                'fields' => [
                    'name' => ['label' => 'Diplôme', 'type' => 'text', 'required' => true],
                    'school' => ['label' => 'École', 'type' => 'text', 'required' => true],
                    'city' => ['label' => 'Ville', 'type' => 'text', 'required' => false],
                    'period' => ['label' => 'Période', 'type' => 'text', 'required' => true],
                ],
            ],
            'apps' => [
                'label' => 'Applications',
                'singular' => 'application',
                'fields' => [
                    'name' => ['label' => 'Nom', 'type' => 'text', 'required' => true],
                    'url' => ['label' => 'Adresse du site', 'type' => 'text', 'required' => true],
                    'description' => ['label' => 'Description', 'type' => 'textarea', 'required' => true],
                    'base_price' => ['label' => 'Version de base (ex. Gratuite)', 'type' => 'text', 'required' => false],
                    'option_price' => ['label' => 'Options payantes (ex. Tarif à venir)', 'type' => 'text', 'required' => false],
                    'visible' => ['label' => 'Affichée sur la page Applications', 'type' => 'checkbox', 'required' => false],
                ],
            ],
        ];
    }
}
