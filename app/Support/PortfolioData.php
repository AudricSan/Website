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
     * @return array<int, array<string, mixed>>
     */
    public static function apps(): array
    {
        return self::get('apps');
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
                return self::localize(array_values($data));
            }
        }

        return self::localize(self::defaults($key));
    }

    /**
     * Remplace chaque champ par sa variante `champ_xx` de la langue courante quand elle est renseignée.
     *
     * @param  array<int, array<string, mixed>>  $items
     * @return array<int, array<string, mixed>>
     */
    private static function localize(array $items): array
    {
        $locale = app()->getLocale();

        if ($locale === 'fr') {
            return $items;
        }

        return array_map(function (array $item) use ($locale): array {
            foreach (array_keys($item) as $field) {
                $translated = $item["{$field}_{$locale}"] ?? null;

                if (is_string($translated) && $translated !== '') {
                    $item[$field] = $translated;
                }
            }

            return $item;
        }, $items);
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
                    'description_en' => 'Staff management web app for stores: schedules, time clock, leave, shift swaps and payroll reports, in French, English and Japanese. Born from my own needs at a convenience store, it has been running in production in stores since 2025.',
                    'description_ja' => '店舗向けのスタッフ管理Webアプリ。シフト作成、勤怠打刻、休暇、シフト交換、給与レポートに対応し、日本語・英語・フランス語で使えます。コンビニで働く中で感じた不便から生まれ、2025年から実際の店舗で運用されています。',
                    'tech' => ['PHP', 'MySQL', 'JavaScript'],
                ],
                [
                    'name' => 'Cartes Home Assistant',
                    'url' => 'https://github.com/AudricSan?tab=repositories&q=ha-',
                    'description' => '19 cartes et intégrations open source pour Home Assistant : météo, transports, trains, NAS, routeurs, compteurs d’énergie, animaux, consoles de jeu.',
                    'name_en' => 'Home Assistant cards',
                    'name_ja' => 'Home Assistant カード',
                    'description_en' => '19 open-source cards and integrations for Home Assistant: weather, public transport, trains, NAS, routers, energy meters, pets, game consoles.',
                    'description_ja' => 'Home Assistant 向けに公開している19個のオープンソースのカードと連携機能。天気、交通機関、電車、NAS、ルーター、電力メーター、ペット、ゲーム機などに対応しています。',
                    'tech' => ['JavaScript', 'Python', 'Home Assistant'],
                ],
                [
                    'name' => 'Ce site',
                    'url' => 'https://github.com/AudricSan/Website',
                    'description' => 'Mon portfolio, réécrit en Laravel : contenu modifiable depuis un espace d’administration, tests automatisés, puis export en site statique vers GitHub Pages par GitHub Actions.',
                    'name_en' => 'This website',
                    'name_ja' => 'このサイト',
                    'description_en' => 'My portfolio, rewritten in Laravel: content editable from an admin area, automated tests, then exported as a static site to GitHub Pages with GitHub Actions.',
                    'description_ja' => 'Laravel で作り直したポートフォリオ。管理画面から内容を編集でき、自動テストを通したうえで、GitHub Actions により静的サイトとして GitHub Pages に公開しています。',
                    'tech' => ['Laravel', 'Tailwind CSS', 'PHPUnit', 'GitHub Actions'],
                ],
                [
                    'name' => 'Un Belge au Japon',
                    'url' => 'https://blog.audricrosier.be/',
                    'description' => 'Blog d’expatriation en français et en japonais : démarches, vie quotidienne et conseils pour s’installer au Japon.',
                    'description_en' => 'Expat blog in French and Japanese: paperwork, daily life and tips for settling in Japan.',
                    'description_ja' => 'フランス語と日本語で書いている海外移住ブログ。各種手続き、日々の暮らし、日本で生活を始めるためのアドバイスをまとめています。',
                    'tech' => ['Hugo'],
                ],
                [
                    'name' => 'Kanatraining',
                    'url' => 'https://kana.audricrosier.be/',
                    'description' => 'Plateforme open source pour apprendre les kana et les kanji, en ligne depuis environ quatre ans.',
                    'description_en' => 'Open-source platform for learning kana and kanji, online for about four years.',
                    'description_ja' => 'かなと漢字を学ぶためのオープンソースの学習サイト。公開から約4年になります。',
                    'tech' => ['PHP', 'MySQL', 'JavaScript'],
                ],
                [
                    'name' => 'Mods Factorio',
                    'url' => 'https://github.com/AudricSan/Factorio-Mods',
                    'description' => 'Trois mods pour Factorio 2.1 : trains électriques avec caténaires, coffres infinis pilotés par circuit, fabrication instantanée.',
                    'name_en' => 'Factorio mods',
                    'name_ja' => 'Factorio の MOD',
                    'description_en' => 'Three mods for Factorio 2.1: electric trains with overhead lines, circuit-controlled infinite chests, instant crafting.',
                    'description_ja' => 'Factorio 2.1 向けの MOD を3つ公開しています。架線で走る電気機関車、回路で制御できる無限チェスト、即時クラフトです。',
                    'tech' => ['Lua'],
                ],
                [
                    'name' => 'Photographics',
                    'url' => 'https://github.com/AudricSan/Photographics-2.0',
                    'description' => 'Site vitrine open source pour photographes : on le duplique, on le configure, puis on publie ses photos.',
                    'description_en' => 'Open-source portfolio website for photographers: duplicate it, configure it, then publish your photos.',
                    'description_ja' => '写真家向けのオープンソースのポートフォリオサイト。複製して設定するだけで、自分の写真を公開できます。',
                    'tech' => ['PHP', 'MySQL', 'JavaScript'],
                ],
            ],
            'techStack' => [
                ['name' => 'PHP & Laravel', 'level' => 'En production', 'description' => 'Kintai et ce site : routes, bases de données, espace d’administration, tests PHPUnit.', 'level_en' => 'In production', 'level_ja' => '本番運用', 'description_en' => 'Kintai and this website: routing, databases, admin area, PHPUnit tests.', 'description_ja' => 'Kintai とこのサイトで使用。ルーティング、データベース、管理画面、PHPUnit によるテスト。'],
                ['name' => 'JavaScript', 'level' => 'Au quotidien', 'description' => 'JavaScript sans framework depuis environ quatre ans : interfaces, cartes Home Assistant, PWA.', 'level_en' => 'Daily', 'level_ja' => '日常的に使用', 'description_en' => 'Framework-free JavaScript for about four years: interfaces, Home Assistant cards, PWAs.', 'description_ja' => 'フレームワークを使わない JavaScript を約4年。画面の実装、Home Assistant のカード、PWA。'],
                ['name' => 'HTML & CSS', 'level' => 'Au quotidien', 'description' => 'Intégration sémantique, accessible et responsive, avec Tailwind CSS sur ce site.', 'level_en' => 'Daily', 'level_ja' => '日常的に使用', 'description_en' => 'Semantic, accessible and responsive markup, with Tailwind CSS on this website.', 'description_ja' => 'セマンティックでアクセシブルなレスポンシブ実装。このサイトでは Tailwind CSS を使用。'],
                ['name' => 'MySQL & SQLite', 'level' => 'En production', 'description' => 'Modélisation et requêtes pour Kintai, Kanatraining et Photographics.', 'level_en' => 'In production', 'level_ja' => '本番運用', 'description_en' => 'Data modelling and queries for Kintai, Kanatraining and Photographics.', 'description_ja' => 'Kintai、Kanatraining、Photographics のデータ設計とクエリ。'],
                ['name' => 'WordPress', 'level' => 'Depuis 5 ans', 'description' => 'Création et maintenance de sites pour des petites entreprises, avec WooCommerce pour la vente en ligne.', 'level_en' => '5 years', 'level_ja' => '5年の経験', 'description_en' => 'Building and maintaining websites for small businesses, with WooCommerce for online sales.', 'description_ja' => '中小企業のサイト制作と保守。ネット販売には WooCommerce を使用。'],
                ['name' => 'Git & GitHub Actions', 'level' => 'Au quotidien', 'description' => 'Versionnement, tests automatiques et déploiements par FTP ou vers GitHub Pages.', 'level_en' => 'Daily', 'level_ja' => '日常的に使用', 'description_en' => 'Version control, automated tests and deployments over FTP or to GitHub Pages.', 'description_ja' => 'バージョン管理、自動テスト、FTP や GitHub Pages へのデプロイ。'],
                ['name' => 'Docker & Linux', 'level' => 'Homelab', 'description' => 'Serveur Proxmox à la maison : conteneurs, reverse proxy, auto-hébergement.', 'level_en' => 'Homelab', 'level_ja' => '自宅サーバー', 'description_en' => 'Proxmox server at home: containers, reverse proxy, self-hosting.', 'description_ja' => '自宅の Proxmox サーバーで、コンテナ、リバースプロキシ、セルフホスティングを運用。'],
                ['name' => 'Home Assistant', 'level' => 'Homelab', 'description' => 'Domotique de la maison, capteurs ESPHome et 19 extensions publiées.', 'level_en' => 'Homelab', 'level_ja' => '自宅サーバー', 'description_en' => 'Home automation, ESPHome sensors and 19 published extensions.', 'description_ja' => '自宅のスマートホーム化、ESPHome のセンサー、公開済みの拡張機能19個。'],
                ['name' => 'Python', 'level' => 'En pratique', 'description' => 'Intégrations Home Assistant et scripts d’automatisation.', 'level_en' => 'Hands-on', 'level_ja' => '実践レベル', 'description_en' => 'Home Assistant integrations and automation scripts.', 'description_ja' => 'Home Assistant の連携機能と自動化スクリプト。'],
                ['name' => 'Design graphique', 'level' => 'Formation', 'description' => 'Identité visuelle, mise en page et retouche photo, appris à l’IFAPME et en stage.', 'name_en' => 'Graphic design', 'name_ja' => 'グラフィックデザイン', 'level_en' => 'Trained', 'level_ja' => '専門教育', 'description_en' => 'Visual identity, layout and photo retouching, learned at IFAPME and during an internship.', 'description_ja' => 'ロゴ・ブランドデザイン、レイアウト、写真レタッチ。IFAPME と実習で習得しました。'],
            ],
            'experiences' => [
                ['role' => 'Formateur en konbini', 'company' => 'FamilyMart', 'city' => 'Tokorozawa, Japon', 'period' => '2024 — aujourd’hui', 'description' => 'Caisse, accueil des clients en japonais, réassort et opérations du magasin. Formateur des nouveaux employés depuis février 2026.', 'role_en' => 'Convenience store trainer', 'role_ja' => 'コンビニスタッフ（新人トレーナー）', 'company_ja' => 'ファミリーマート', 'city_en' => 'Tokorozawa, Japan', 'city_ja' => '埼玉県所沢市', 'period_en' => '2024 — present', 'period_ja' => '2024年 — 現在', 'description_en' => 'Checkout, serving customers in Japanese, restocking and store operations. Training new staff since February 2026.', 'description_ja' => 'レジ、日本語での接客、品出し、店舗運営業務。2026年2月からは新人スタッフの教育も担当しています。'],
                ['role' => 'Service en salle, temps partiel', 'company' => 'Crane Burger', 'city' => 'Tokyo, Japon', 'period' => 'Depuis décembre 2026', 'description' => 'Service du soir, en parallèle du konbini.', 'role_en' => 'Part-time floor staff', 'role_ja' => 'ホールスタッフ（アルバイト）', 'city_en' => 'Tokyo, Japan', 'city_ja' => '東京都', 'period_en' => 'Since December 2026', 'period_ja' => '2026年12月 — 現在', 'description_en' => 'Evening shifts, alongside the convenience store job.', 'description_ja' => 'コンビニの仕事と並行して、夜のシフトを担当。'],
                ['role' => 'Employé polyvalent, puis responsable de rayon', 'company' => 'Carrefour Market / Intermarché', 'city' => 'Hamme-Mille, Belgique', 'period' => '2021 — 2023', 'description' => 'Réassort, stock et inventaires, service client et coordination de l’équipe du rayon.', 'role_en' => 'Store associate, then department lead', 'role_ja' => '販売スタッフ、のち売り場責任者', 'city_en' => 'Hamme-Mille, Belgium', 'city_ja' => 'ベルギー・アム＝ミル', 'period_ja' => '2021年 — 2023年', 'description_en' => 'Restocking, stock and inventory, customer service and coordinating the department team.', 'description_ja' => '品出し、在庫管理と棚卸し、接客、売り場チームの取りまとめ。'],
                ['role' => 'Service en salle et au bar', 'company' => 'Pizzeria Volare', 'city' => 'Tourinne-la-Grosse, Belgique', 'period' => '2017 — 2021', 'description' => 'Relation client et rythme soutenu, par périodes, pendant mes études.', 'role_en' => 'Floor and bar staff', 'role_ja' => 'ホール・バースタッフ', 'city_en' => 'Tourinne-la-Grosse, Belgium', 'city_ja' => 'ベルギー・トゥリンヌ＝ラ＝グロス', 'period_ja' => '2017年 — 2021年', 'description_en' => 'Fast-paced customer service, in periods, during my studies.', 'description_ja' => '学生時代に時期を分けて勤務し、忙しい現場での接客を経験。'],
                ['role' => 'Designer junior (stage)', 'company' => 'Epansion Partners', 'city' => 'Namur, Belgique', 'period' => '2018 — 2019', 'description' => 'Refonte visuelle et adaptation de la charte graphique à de nouveaux supports.', 'role_en' => 'Junior designer (internship)', 'role_ja' => 'ジュニアデザイナー（インターン）', 'city_en' => 'Namur, Belgium', 'city_ja' => 'ベルギー・ナミュール', 'period_ja' => '2018年 — 2019年', 'description_en' => 'Visual redesign and adapting the brand guidelines to new media.', 'description_ja' => 'ビジュアルの刷新と、新しい媒体に合わせたブランドガイドラインの展開。'],
                ['role' => 'Accueil', 'company' => 'CHU Saint-Pierre', 'city' => 'Bruxelles, Belgique', 'period' => '2015 — 2016', 'description' => 'Accueil et orientation des patients dans un hôpital très fréquenté.', 'role_en' => 'Receptionist', 'role_ja' => '受付', 'city_en' => 'Brussels, Belgium', 'city_ja' => 'ベルギー・ブリュッセル', 'period_ja' => '2015年 — 2016年', 'description_en' => 'Welcoming and directing patients in a busy hospital.', 'description_ja' => '来院者の多い病院での受付と、患者さんの案内。'],
            ],
            'educations' => [
                ['name' => 'Japonais (JLPT N4 en 2025)', 'school' => 'Toshin Language School', 'city' => 'Tokyo', 'period' => '2024', 'name_en' => 'Japanese (JLPT N4 in 2025)', 'name_ja' => '日本語（2025年 JLPT N4 合格）', 'city_ja' => '東京', 'period_ja' => '2024年'],
                ['name' => 'Développeur web (BES)', 'school' => 'IFOSUP', 'city' => 'Wavre', 'period' => '2020 — 2022', 'name_en' => 'Web developer (BES, higher vocational diploma)', 'name_ja' => 'Web開発者（BES・高等職業資格）', 'city_ja' => 'ベルギー・ワーヴル', 'period_ja' => '2020年 — 2022年'],
                ['name' => 'Design & création graphique', 'school' => 'IFAPME', 'city' => 'Perwez', 'period' => '2017 — 2019', 'name_en' => 'Graphic design', 'name_ja' => 'グラフィックデザイン', 'city_ja' => 'ベルギー・ペルヴェ', 'period_ja' => '2017年 — 2019年'],
            ],
            'apps' => [
                [
                    'name' => 'Kintai',
                    'url' => 'https://github.com/AudricSan/Kintai',
                    'description' => 'Application web de gestion du personnel pour des magasins : plannings, pointage, congés, échanges de shifts et rapports de paie, en français, anglais et japonais. Née de mes besoins en konbini, elle tourne en production dans des magasins depuis 2025.',
                    'description_en' => 'Staff management web app for stores: schedules, time clock, leave, shift swaps and payroll reports, in French, English and Japanese. Born from my own needs at a convenience store, it has been running in production in stores since 2025.',
                    'description_ja' => '店舗向けのスタッフ管理Webアプリ。シフト作成、勤怠打刻、休暇、シフト交換、給与レポートに対応し、日本語・英語・フランス語で使えます。コンビニで働く中で感じた不便から生まれ、2025年から実際の店舗で運用されています。',
                    'base_price' => 'Gratuite',
                    'base_price_en' => 'Free',
                    'base_price_ja' => '無料',
                    'option_price' => 'Tarif à venir',
                    'option_price_en' => 'Price coming soon',
                    'option_price_ja' => '料金は近日公開',
                    'visible' => true,
                ],
                [
                    'name' => 'Kanatraining',
                    'url' => 'https://kana.audricrosier.be/',
                    'description' => 'Plateforme open source pour apprendre les kana et les kanji, en ligne depuis environ quatre ans.',
                    'description_en' => 'Open-source platform for learning kana and kanji, online for about four years.',
                    'description_ja' => 'かなと漢字を学ぶためのオープンソースの学習サイト。公開から約4年になります。',
                    'base_price' => 'Gratuite',
                    'base_price_en' => 'Free',
                    'base_price_ja' => '無料',
                    'option_price' => 'Tarif à venir',
                    'option_price_en' => 'Price coming soon',
                    'option_price_ja' => '料金は近日公開',
                    'visible' => false,
                ],
            ],
            default => [],
        };
    }
}
