<?php

return [
    /*
    | Identifiants de l'espace d'administration (/admin).
    | Le mot de passe est stocké haché (bcrypt) : voir le README pour le générer.
    | Un mot de passe défini depuis « Paramètres » dans l'administration prend le dessus.
    */
    'user' => env('ADMIN_USER'),
    'password_hash' => env('ADMIN_PASSWORD_HASH'),

    /*
    | Identifiants de test (admin / admin), actifs seulement en local par défaut.
    | À ne jamais activer en production : mettre ADMIN_DEFAULT_CREDENTIALS=false.
    */
    'default_enabled' => (bool) env('ADMIN_DEFAULT_CREDENTIALS', env('APP_ENV') === 'local'),

    /*
    | Fichier où l'administration enregistre le mot de passe choisi (survit aux déploiements).
    */
    'credentials_file' => storage_path('app/private/admin.json'),
];
