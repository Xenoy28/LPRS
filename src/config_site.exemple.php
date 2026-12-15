<?php
// Copie ce fichier en "config_site.php" (même dossier) sur le serveur de production.
// Il donne l'adresse officielle du site, utilisée dans les emails (lien de réinitialisation).
// config_site.php est ignoré par Git. En local (localhost), il n'est pas nécessaire.
return [
    'url' => 'https://www.ton-domaine.fr',   // sans "/" final ; ajoute le sous-dossier si besoin
];
