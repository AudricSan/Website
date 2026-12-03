# Site portfolio — Audric Rosier

Site personnel d'Audric Rosier, développeur web et designer graphique : présentation, projets, compétences, parcours et formulaire de contact.

Le site est construit avec Laravel 13 (PHP 8.4), Blade, Tailwind CSS 4 et Vite. Il n'a pas de back-office : le contenu est écrit dans le code.

## Pages

| URL            | Page                                                                                          |
| -------------- | --------------------------------------------------------------------------------------------- |
| `/`            | Accueil                                                                                       |
| `/projets`     | Projets réalisés                                                                              |
| `/technologie` | Technologies et niveaux                                                                       |
| `/experience`  | Parcours professionnel                                                                        |
| `/contact`     | Formulaire de contact (envoi d'un e-mail)                                                     |
| `/versions`    | Cinq pistes de design (Manifeste, Atelier, Nuit, Carnet, Suisse) et trois variantes de Carnet |

Les pages d'erreur (403, 404, 419, 429, 500, 503) et la page de maintenance sont personnalisées dans `resources/views/errors/` et `resources/views/maintenance.blade.php`.

## Où modifier le contenu

- **Projets, technologies, expériences** : `app/Support/PortfolioData.php`.
- **Pages et composants** : `resources/views/` (composants dans `components/`, gabarit dans `layouts/app.blade.php`).
- **Styles et scripts** : `resources/css/app.css` et `resources/js/app.js`.
- **Routes** : `routes/web.php`.

## Prérequis

- PHP 8.4 avec les extensions `mbstring` et `pdo_sqlite`
- Composer
- Node.js 22 et npm

## Installation

```bash
composer run setup
```

Cette commande installe les dépendances, crée le fichier `.env` à partir de `.env.example`, génère la clé d'application, lance les migrations SQLite et compile les ressources.

Le site utilise SQLite (`database/database.sqlite`) pour les sessions, le cache et les files d'attente.

## Développement

```bash
composer run dev   # serveur Laravel + Vite
```

## Tests

```bash
composer test
```

Les tests couvrent l'accueil, le formulaire de contact et les pages d'erreur (`tests/Feature/`).

## Formulaire de contact

Le formulaire valide les champs (nom, e-mail, sujet, message) puis envoie un e-mail via `App\Mail\ContactMail`. En local, `MAIL_MAILER=log` écrit le message dans `storage/logs/` au lieu de l'envoyer. En production, renseigner les variables `MAIL_*` dans le `.env` du serveur.

## Déploiement

Hébergement mutualisé OVH, sans SSH. Le déploiement est automatisé par GitHub Actions :

1. Toute pull request vers `main` ou `dev` lance les tests (`.github/workflows/ci.yml`).
2. La fusion dans `main` relance les tests puis envoie les fichiers par FTP (`.github/workflows/deploy.yml`). Seuls les fichiers modifiés sont renvoyés.

Le domaine pointe sur `www/`, qui n'est pas modifiable : le `.htaccess` à la racine redirige tout le trafic vers `public/`.

Le secret `FTP_URL` doit exister dans les paramètres du dépôt GitHub (Settings > Secrets). Le fichier `.env` de production se gère à la main sur le serveur : il n'est jamais envoyé.

## Administration du contenu

L'espace `/admin` permet de modifier depuis le navigateur les projets, technologies, expériences et formations. Les modifications sont enregistrées en JSON dans `storage/app/private/content/` (ni base de données, ni envoi par le déploiement : elles survivent aux mises en ligne). « Rétablir les valeurs d'origine » supprime le fichier d'une rubrique.

Configuration, dans le `.env` (local et serveur) :

1. Générer le hash du mot de passe : `php -r "echo password_hash('MON_MOT_DE_PASSE', PASSWORD_BCRYPT), PHP_EOL;"`
2. Renseigner `ADMIN_USER=mon_identifiant` et `ADMIN_PASSWORD_HASH='$2y$...'`. Le hash doit être entre apostrophes, sinon le `$` est interprété.

Sans ces deux valeurs, la connexion est impossible. La connexion est limitée à 5 essais par minute.

## Branches

- `main` : production, déployée à chaque fusion.
- `dev` : intégration.
- Les autres branches (`ci/...`, etc.) passent par une pull request.

## Dossier `.legacy/`

Archive de l'ancienne version du site, en PHP sans framework (classes, DAO, vues). Elle n'est ni utilisée ni déployée.

## Licence

Code du site : tous droits réservés. Laravel est un logiciel libre sous licence MIT.
