<?php

namespace App\Support;

class PortfolioData
{
    /**
     * @return array<int, array<string, mixed>>
     */
    public static function projects(): array
    {
        return [
            [
                'name' => 'Kanatraining',
                'url' => 'https://kana.audricrosier.be/',
                'description' => 'Un site pour apprendre le Kana japonais et partager ses compétences.',
                'description_en' => 'A site to study Japanese Kana and share your skills.',
                'tech' => ['HTML', 'CSS', 'JavaScript', 'PHP', 'MySQL'],
            ],
            [
                'name' => 'Photographics',
                'url' => 'http://photo.audricrosier.be/',
                'description' => 'Un site vitrine que tout photographe peut dupliquer pour un usage facilement configurable.',
                'description_en' => 'A showcase website any photographer can duplicate and configure easily.',
                'tech' => ['HTML', 'CSS', 'JavaScript', 'PHP', 'MySQL'],
            ],
        ];
    }

    /**
     * @return array<int, array<string, string>>
     */
    public static function techStack(): array
    {
        return [
            ['name' => 'HTML', 'level' => 'Avancé'],
            ['name' => 'CSS', 'level' => 'Avancé'],
            ['name' => 'JavaScript', 'level' => 'Intermédiaire'],
            ['name' => 'PHP', 'level' => 'Intermédiaire'],
            ['name' => 'MySQL', 'level' => 'Intermédiaire'],
            ['name' => 'Laravel', 'level' => 'Débutant'],
            ['name' => 'NodeJS', 'level' => 'Débutant'],
        ];
    }

    /**
     * @return array<int, array<string, string>>
     */
    public static function experiences(): array
    {
        return [
            ['role' => 'Département manager', 'company' => 'Carrefour Market / Intermarché', 'city' => 'Hamme', 'period' => '2022 — 2023'],
            ['role' => 'Barman / Server', 'company' => 'Pizzeria Volare', 'city' => 'Tourinne La Grosse', 'period' => '2020'],
            ['role' => 'Receptionist', 'company' => 'CHU Saint-Pierre', 'city' => 'Bruxelles', 'period' => '2019'],
            ['role' => 'Junior Designer', 'company' => 'Epansion Partners', 'city' => 'Namur', 'period' => '2018'],
        ];
    }
}
