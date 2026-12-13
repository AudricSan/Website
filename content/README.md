# Contenu modifié depuis l'administration

L'administration (/admin) enregistre le contenu modifié dans `storage/app/private/content/*.json`,
sur le serveur. GitHub Pages n'a pas de serveur : le site statique est construit à partir de ce dossier.

- Placer ici les fichiers `projects.json`, `techStack.json`, `experiences.json`, `educations.json`
  récupérés depuis le serveur (ou depuis une copie locale).
- Sans fichier, le site utilise les valeurs par défaut du code (`app/Support/PortfolioData.php`).
- Ne jamais placer ici `admin.json` : il contient le hachage du mot de passe de l'administration.
