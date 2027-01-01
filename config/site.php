<?php

return [
    /*
    | Export statique pour GitHub Pages (STATIC_SITE=true dans le workflow pages.yml).
    | Sans serveur PHP, le formulaire de contact ouvre la messagerie du visiteur
    | avec le message prérempli, au lieu de l'envoyer depuis le serveur.
    */
    'static' => (bool) env('STATIC_SITE', false),

    'contact_email' => 'audricrosier@gmail.com',

    /*
    | Profils publics : page Contact, pied de page et données structurées (sameAs).
    */
    'profiles' => [
        'LinkedIn' => 'https://www.linkedin.com/in/audricrosier/',
        'GitHub' => 'https://github.com/AudricSan',
        'Instagram' => 'https://www.instagram.com/audric_san/',
    ],
];
