<?php

namespace App\Support;

use Illuminate\Support\Facades\File;

/**
 * Contenu du portfolio : valeurs par défaut dans le code, surchargées par les
 * fichiers JSON écrits depuis l'espace d'administration (storage/app/private/content).
 */
class PortfolioData
{
    /**
     * @return array<int, array<string, mixed>>
     */
    public static function projects(): array
    {
        return self::get('projects');
    }

    /**
     * @return array<int, array<string, string>>
     */
    public static function techStack(): array
    {
        return self::get('techStack');
    }

    /**
     * @return array<int, array<string, string>>
     */
    public static function experiences(): array
    {
        return self::get('experiences');
    }

    /**
     * @return array<int, array<string, string>>
     */
    public static function educations(): array
    {
        return self::get('educations');
    }

    /**
     * Renvoie la version modifiée depuis l'administration, ou les valeurs par défaut.
     *
     * @return array<int, array<string, mixed>>
     */
    public static function get(string $key): array
    {
        $path = self::path($key);

        if (is_file($path)) {
            $data = json_decode((string) file_get_contents($path), true);

            if (is_array($data)) {
                return array_values($data);
            }
        }

        return self::defaults($key);
    }

    /**
     * @param  array<int, array<string, mixed>>  $items
     */
    public static function save(string $key, array $items): void
    {
        $path = self::path($key);

        File::ensureDirectoryExists(dirname($path));
        file_put_contents(
            $path,
            json_encode(array_values($items), JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES),
            LOCK_EX,
        );
    }

    /**
     * Supprime la version modifiée : le site retrouve les valeurs par défaut.
     */
    public static function reset(string $key): void
    {
        $path = self::path($key);

        if (is_file($path)) {
            unlink($path);
        }
    }

    public static function path(string $key): string
    {
        return storage_path('app/private/content/'.$key.'.json');
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    public static function defaults(string $key): array
    {
        return match ($key) {
            'projects' => [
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
            ],
            'techStack' => [
                ['name' => 'HTML', 'level' => 'Avancé', 'description' => 'Structure sémantique, accessibilité et fondations solides du web.'],
                ['name' => 'CSS', 'level' => 'Avancé', 'description' => 'Mise en page moderne, responsive design, animations et systèmes visuels.'],
                ['name' => 'JavaScript', 'level' => 'Intermédiaire', 'description' => 'Interactivité, logique front-end et expériences utilisateur dynamiques.'],
                ['name' => 'PHP', 'level' => 'Intermédiaire', 'description' => 'Logique serveur, APIs, traitement de formulaires et rendu dynamique.'],
                ['name' => 'MySQL', 'level' => 'Intermédiaire', 'description' => 'Modélisation, requêtes et gestion de données relationnelles.'],
                ['name' => 'Laravel', 'level' => 'Débutant', 'description' => 'Framework PHP pour des applications robustes, propres et maintenables.'],
                ['name' => 'NodeJS', 'level' => 'Débutant', 'description' => 'Runtime JavaScript côté serveur pour outils et services performants.'],
            ],
            'experiences' => [
                ['role' => 'Département manager', 'company' => 'Carrefour Market / Intermarché', 'city' => 'Hamme', 'period' => '2022 — 2023', 'description' => 'Gestion de département, coordination d’équipe et sens du service au quotidien.'],
                ['role' => 'Barman / Server', 'company' => 'Pizzeria Volare', 'city' => 'Tourinne La Grosse', 'period' => '2020', 'description' => 'Relation client, rythme soutenu et attention à l’expérience vécue.'],
                ['role' => 'Receptionist', 'company' => 'CHU Saint-Pierre', 'city' => 'Bruxelles', 'period' => '2019', 'description' => 'Accueil, organisation et communication dans un environnement exigeant.'],
                ['role' => 'Junior Designer', 'company' => 'Epansion Partners', 'city' => 'Namur', 'period' => '2018', 'description' => 'Refonte visuelle et adaptation de la charte graphique à de nouveaux supports.'],
            ],
            'educations' => [
                ['name' => 'Développeur web', 'school' => 'IFOSUP', 'city' => 'Wavre', 'period' => '2020 — 2022'],
                ['name' => 'Design & création graphique', 'school' => 'IFAPME', 'city' => 'Perwez', 'period' => '2017 — 2019'],
            ],
            default => [],
        };
    }
}
