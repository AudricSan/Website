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
                    'name' => 'Kintai',
                    'url' => 'https://github.com/AudricSan/Kintai',
                    'description' => 'Application web de gestion du personnel pour des magasins : plannings, pointage, congés, échanges de shifts et rapports de paie, en français, anglais et japonais. Née de mes besoins en konbini, elle tourne en production dans des magasins depuis 2025.',
                    'tech' => ['PHP', 'MySQL', 'JavaScript'],
                ],
                [
                    'name' => 'Cartes Home Assistant',
                    'url' => 'https://github.com/AudricSan?tab=repositories&q=ha-',
                    'description' => '19 cartes et intégrations open source pour Home Assistant : météo, transports, trains, NAS, routeurs, compteurs d’énergie, animaux, consoles de jeu.',
                    'tech' => ['JavaScript', 'Python', 'Home Assistant'],
                ],
                [
                    'name' => 'Ce site',
                    'url' => 'https://github.com/AudricSan/Website',
                    'description' => 'Mon portfolio, réécrit en Laravel : contenu modifiable depuis un espace d’administration, tests automatisés, puis export en site statique vers GitHub Pages par GitHub Actions.',
                    'tech' => ['Laravel', 'Tailwind CSS', 'PHPUnit', 'GitHub Actions'],
                ],
                [
                    'name' => 'Un Belge au Japon',
                    'url' => 'https://blog.audricrosier.be/',
                    'description' => 'Blog d’expatriation en français et en japonais : démarches, vie quotidienne et conseils pour s’installer au Japon.',
                    'tech' => ['Hugo'],
                ],
                [
                    'name' => 'Kanatraining',
                    'url' => 'https://kana.audricrosier.be/',
                    'description' => 'Plateforme open source pour apprendre les kana et les kanji, en ligne depuis environ quatre ans.',
                    'tech' => ['PHP', 'MySQL', 'JavaScript'],
                ],
                [
                    'name' => 'Mods Factorio',
                    'url' => 'https://github.com/AudricSan/Factorio-Mods',
                    'description' => 'Trois mods pour Factorio 2.1 : trains électriques avec caténaires, coffres infinis pilotés par circuit, fabrication instantanée.',
                    'tech' => ['Lua'],
                ],
                [
                    'name' => 'Photographics',
                    'url' => 'https://github.com/AudricSan/Photographics-2.0',
                    'description' => 'Site vitrine open source pour photographes : on le duplique, on le configure, puis on publie ses photos.',
                    'tech' => ['PHP', 'MySQL', 'JavaScript'],
                ],
            ],
            'techStack' => [
                ['name' => 'PHP & Laravel', 'level' => 'En production', 'description' => 'Kintai et ce site : routes, bases de données, espace d’administration, tests PHPUnit.'],
                ['name' => 'JavaScript', 'level' => 'Au quotidien', 'description' => 'JavaScript sans framework depuis environ quatre ans : interfaces, cartes Home Assistant, PWA.'],
                ['name' => 'HTML & CSS', 'level' => 'Au quotidien', 'description' => 'Intégration sémantique, accessible et responsive, avec Tailwind CSS sur ce site.'],
                ['name' => 'MySQL & SQLite', 'level' => 'En production', 'description' => 'Modélisation et requêtes pour Kintai, Kanatraining et Photographics.'],
                ['name' => 'WordPress', 'level' => 'Depuis 5 ans', 'description' => 'Création et maintenance de sites pour des petites entreprises, avec WooCommerce pour la vente en ligne.'],
                ['name' => 'Git & GitHub Actions', 'level' => 'Au quotidien', 'description' => 'Versionnement, tests automatiques et déploiements par FTP ou vers GitHub Pages.'],
                ['name' => 'Docker & Linux', 'level' => 'Homelab', 'description' => 'Serveur Proxmox à la maison : conteneurs, reverse proxy, auto-hébergement.'],
                ['name' => 'Home Assistant', 'level' => 'Homelab', 'description' => 'Domotique de la maison, capteurs ESPHome et 19 extensions publiées.'],
                ['name' => 'Python', 'level' => 'En pratique', 'description' => 'Intégrations Home Assistant et scripts d’automatisation.'],
                ['name' => 'Design graphique', 'level' => 'Formation', 'description' => 'Identité visuelle, mise en page et retouche photo, appris à l’IFAPME et en stage.'],
            ],
            'experiences' => [
                ['role' => 'Formateur en konbini', 'company' => 'FamilyMart', 'city' => 'Tokorozawa, Japon', 'period' => '2024 — aujourd’hui', 'description' => 'Caisse, accueil des clients en japonais, réassort et opérations du magasin. Formateur des nouveaux employés depuis février 2026.'],
                ['role' => 'Service en salle, temps partiel', 'company' => 'Crane Burger', 'city' => 'Tokyo, Japon', 'period' => 'Depuis décembre 2026', 'description' => 'Service du soir, en parallèle du konbini.'],
                ['role' => 'Employé polyvalent, puis responsable de rayon', 'company' => 'Carrefour Market / Intermarché', 'city' => 'Hamme-Mille, Belgique', 'period' => '2021 — 2023', 'description' => 'Réassort, stock et inventaires, service client et coordination de l’équipe du rayon.'],
                ['role' => 'Service en salle et au bar', 'company' => 'Pizzeria Volare', 'city' => 'Tourinne-la-Grosse, Belgique', 'period' => '2017 — 2021', 'description' => 'Relation client et rythme soutenu, par périodes, pendant mes études.'],
                ['role' => 'Designer junior (stage)', 'company' => 'Epansion Partners', 'city' => 'Namur, Belgique', 'period' => '2018 — 2019', 'description' => 'Refonte visuelle et adaptation de la charte graphique à de nouveaux supports.'],
                ['role' => 'Accueil', 'company' => 'CHU Saint-Pierre', 'city' => 'Bruxelles, Belgique', 'period' => '2015 — 2016', 'description' => 'Accueil et orientation des patients dans un hôpital très fréquenté.'],
            ],
            'educations' => [
                ['name' => 'Japonais (JLPT N4 en 2025)', 'school' => 'Toshin Language School', 'city' => 'Tokyo', 'period' => '2024'],
                ['name' => 'Développeur web (BES)', 'school' => 'IFOSUP', 'city' => 'Wavre', 'period' => '2020 — 2022'],
                ['name' => 'Design & création graphique', 'school' => 'IFAPME', 'city' => 'Perwez', 'period' => '2017 — 2019'],
            ],
            default => [],
        };
    }
}
