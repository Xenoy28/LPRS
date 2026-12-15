# LPRS
Projet Lprs

Plateforme du lycée Robert Schuman pour les anciens élèves (alumni), les étudiants, les professeurs et les entreprises partenaires.

## Fonctions principales

- Inscription par profil, avec validation par un gestionnaire
- Offres de stage, d'alternance et d'emploi, et candidatures
- Événements avec organisateurs et inscriptions
- Forum en trois sections
- Annuaires des alumni et des étudiants
- Formulaire de contact et administration

## Prérequis

- PHP 8 (testé avec 8.3) avec les extensions `pdo_mysql` et `mbstring`
- MySQL 8 (l'export SQL vient de MySQL 9.1)
- Un serveur local : WampServer, XAMPP, ou le serveur intégré de PHP

## Installation

1. Cloner le dépôt.
2. Créer une base nommée `lprs` (encodage `utf8mb4`).
3. Importer `lprs.sql` dans cette base (phpMyAdmin > Importer).
4. Vérifier les identifiants dans `src/bdd/Bdd.php` (par défaut : hôte `localhost`, utilisateur `root`, mot de passe vide).
5. Pour les emails : copier `src/mail/config_mail.exemple.php` en `src/mail/config_mail.php` et le remplir. Ne jamais commiter ce fichier. Sans lui, les messages sont écrits dans `mails.log`.

Avec MariaDB avant la version 11.4, remplacer `utf8mb4_0900_ai_ci` par `utf8mb4_unicode_ci` dans une copie de `lprs.sql`.

## Lancement

Depuis la racine du projet :

    php -S localhost:8000

Ouvrir http://localhost:8000. Avec WampServer, placer le dossier dans `www` et ouvrir http://localhost/nom-du-dossier/.

### Compte gestionnaire

`lprs.sql` contient déjà un gestionnaire (`admin@lprs.fr`). Si vous ne connaissez pas son mot de passe, sur une base de développement uniquement :

    DELETE FROM utilisateur WHERE type_profil = 'gestionnaire';
    DELETE FROM gestionnaire;

Puis ouvrir `/src/admin/cree_premier_gestionnaire.php` (mot de passe de 10 caractères minimum).

## Organisation du code

| Dossier ou fichier | Rôle |
| --- | --- |
| `index.php` | Point d'entrée : choisit la vue (`?page=`) et contrôle le profil |
| `src/vue/` | Pages affichées |
| `src/traitement/` | Réception des formulaires, contrôles, redirections |
| `src/repository/` | Requêtes SQL (PDO, requêtes préparées) |
| `src/modele/` | Objets métier |
| `src/bdd/` | Connexion à la base |
| `src/admin/` | Tableau de bord des gestionnaires |
| `src/mail/` | Envoi des emails (PHPMailer) |
| `src/garde.php` | Session et contrôle d'accès |
| `assets/css/` | Feuille de style |

### Parcours d'une demande

Exemple, l'inscription à un événement :

1. `index.php?page=evenement` affiche `src/vue/EvenementDetail.php`.
2. Le formulaire est envoyé à `src/traitement/Evenement.php` (action `inscrire`).
3. Le traitement contrôle la date, les places et le doublon.
4. `EvenementRepository::inscrire()` enregistre l'inscription.
5. Le traitement redirige vers la fiche avec un message.

L'administration (`src/admin/`) et certaines vues (forum, contact) traitent leurs formulaires elles-mêmes.

## Référence du code (HTML)

Elle est produite par [phpDocumentor](https://phpdoc.org) à partir des DocBlocks. Télécharger `phpDocumentor.phar` à la racine, puis :

    php phpDocumentor.phar run -d src -f index.php --ignore "**/PHPMailer/**" -t docs/reference

Ouvrir ensuite `docs/reference/index.html`.

## Problèmes connus

- `src/traitement/Entreprise.php` est une copie de `Candidature.php` : les fiches entreprise ne peuvent pas être créées ni rejointes.
- La page des candidatures plante : `index.php` attend `src/vue/Candidatures.php`, le fichier s'appelle `Candidature.php`.
- Refus d'une candidature et emails liés aux candidatures : non traités.
- Marques de conflit Git à la fin de `AnnuaireAlumni.php` et `AnnuaireEtudiants.php`.
- Un professeur ne peut pas enregistrer son profil (formations absentes du formulaire).
- Les messages de contact ne sont lisibles que dans la base.
