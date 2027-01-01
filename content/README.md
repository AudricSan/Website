# Contenu modifié depuis l'administration

L'administration (/admin) enregistre le contenu modifié dans `storage/app/private/content/*.json`,
sur le serveur. GitHub Pages n'a pas de serveur : le site statique est construit à partir de ce dossier.

- Placer ici les fichiers récupérés depuis le serveur (ou depuis une copie locale) :
  `projects.json`, `techStack.json`, `experiences.json`, `educations.json`, `apps.json`
  (rubriques), `site.json` (coordonnées) et `texts.json` (textes du site).
- Sans fichier, le site utilise les valeurs par défaut du code (`app/Support/PortfolioData.php`,
  `config/site.php` et `lang/*.json`).
- GitHub Pages n'utilise pas encore ces fichiers tant qu'ils ne sont pas copiés ici.
- Ne jamais placer ici `admin.json` : il contient le hachage du mot de passe de l'administration.
