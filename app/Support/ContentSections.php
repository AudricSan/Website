<?php

namespace App\Support;

/**
 * Description des rubriques modifiables depuis l'administration.
 *
 * Types de champ : `text`, `textarea`, `list` (valeurs séparées par des virgules, stockées en tableau).
 */
class ContentSections
{
    /**
     * @return array<string, array{label: string, singular: string, fields: array<string, array{label: string, type: string, required: bool}>}>
     */
    public static function all(): array
    {
        return [
            'projects' => [
                'label' => 'Projets',
                'singular' => 'projet',
                'fields' => [
                    'name' => ['label' => 'Nom', 'type' => 'text', 'required' => true],
                    'url' => ['label' => 'Adresse du site', 'type' => 'text', 'required' => true],
                    'description' => ['label' => 'Description (français)', 'type' => 'textarea', 'required' => true],
                    'description_en' => ['label' => 'Description (anglais)', 'type' => 'textarea', 'required' => false],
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
        ];
    }
}
