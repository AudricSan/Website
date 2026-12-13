<?php

return [
    /*
    | Export statique pour GitHub Pages (STATIC_SITE=true dans le workflow pages.yml).
    | Sans serveur PHP, le formulaire de contact ouvre la messagerie du visiteur
    | avec le message prérempli, au lieu de l'envoyer depuis le serveur.
    */
    'static' => (bool) env('STATIC_SITE', false),

    'contact_email' => 'audricrosier@gmail.com',
];
