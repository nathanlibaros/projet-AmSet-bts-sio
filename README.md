# Amset — Outil de gestion des salariés

Application web de gestion des salariés d'AmSet (SSII fictive), réalisée dans le
cadre du BTS SIO option SLAM.

Elle permet de créer, modifier et consulter les fiches salarié, de rechercher des
salariés par site et par compétences, et s'utilise en français ou en anglais.

## Technologies

| Partie | Outil |
|---|---|
| Serveur | PHP 8.2+ / Symfony 7.4 |
| Base de données | PostgreSQL |
| Pages | Twig, HTML5 / CSS3 |
| Interactions | JavaScript natif (tri des colonnes, recherche sans rechargement) |

## Installation

### 1. Prérequis

- PHP 8.2 ou supérieur, avec les extensions `pdo_pgsql`, `pgsql`, `intl`, `mbstring` et `zip`
- Composer
- PostgreSQL (et pgAdmin, pratique pour charger les données)
- Git

Vérification :

```
php -v
php -m | findstr pgsql      (sous Windows ; "php -m | grep pgsql" sous Linux/macOS)
composer -V
```

### 2. Récupérer le projet

```
git clone https://github.com/nathanlibaros/projet-AmSet-bts-sio.git amset
cd amset
composer install
```

`composer install` télécharge Symfony et toutes les dépendances dans le dossier
`vendor/`. Il n'y a rien d'autre à installer : Symfony fait partie du projet.

### 3. Configurer la connexion à la base

Créer une base vide dans PostgreSQL (par exemple `amset`), puis créer à la racine
du projet un fichier **`.env.local`** contenant :

```
DATABASE_URL="postgresql://utilisateur:motdepasse@localhost:5432/amset?serverVersion=18&charset=utf8"
```

Adapter l'utilisateur, le mot de passe, le port, le nom de la base et la version
de PostgreSQL. Ce fichier n'est pas versionné : chaque poste a le sien, et aucun
mot de passe ne se retrouve sur le dépôt.

Vérification :

```
php bin/console dbal:run-sql "SELECT 1"
```

### 4. Créer les tables

```
php bin/console doctrine:migrations:migrate
php bin/console doctrine:schema:validate
```

La seconde commande doit afficher deux `[OK]`.

### 5. Charger les données

Exécuter les scripts du dossier `data/` **dans l'ordre**, avec pgAdmin ou `psql` :

| Fichier | Contenu |
|---|---|
| `data/01_donnees_de_base.sql` | Les 4 sites, les 5 compétences et quelques salariés |
| `data/02_traductions.sql` | Les langues (fr, en) et les compétences traduites |
| `data/03_salaries_demo.sql` | 6 salariés supplémentaires pour la démonstration |

Avec psql :

```
psql -U postgres -d amset -f data/01_donnees_de_base.sql
psql -U postgres -d amset -f data/02_traductions.sql
psql -U postgres -d amset -f data/03_salaries_demo.sql
```

### 6. Lancer l'application

```
php -S 127.0.0.1:8000 -t public public/index.php
```

Puis ouvrir http://127.0.0.1:8000/fr/salarie (ou `/en/salarie` pour l'anglais).

Pour y accéder depuis un autre poste du réseau, remplacer `127.0.0.1` par
`0.0.0.0` et ouvrir `http://<adresse-ip-du-poste>:8000/fr/salarie` (le script
`lancer-reseau.bat` fait cela automatiquement sous Windows).

## Organisation du code

| Dossier | Contenu |
|---|---|
| `src/Entity` | Classes liées aux tables : Salarie, Site, Competence, Langue, CompetenceTraduction |
| `src/Repository` | Requêtes vers la base, dont la recherche par site et compétences |
| `src/Controller` | Traitement des demandes : liste, fiche, création, modification, recherche |
| `src/Form` | Formulaire de la fiche salarié |
| `templates` | Pages Twig |
| `assets` | `styles/app.css`, `tri.js` (tri des colonnes), `recherche.js` (recherche AJAX) |
| `translations` | Textes en français et en anglais |
| `migrations` | Historique des changements de la base |
| `data` | Scripts SQL de données |
| `public` | Racine web ; `index.php` est le point d'entrée |

## Ajouter une langue

1. Copier `translations/messages.fr.yaml` en `messages.xx.yaml` et traduire les valeurs.
2. Ajouter le code de la langue dans `enabled_locales` (`config/packages/translation.yaml`),
   dans le sélecteur de `templates/base.html.twig` et dans les contraintes `_locale` des contrôleurs.
3. Ajouter la langue dans la table `langue` et les libellés traduits dans `competence_traduction`.

Aucune modification de la logique de l'application n'est nécessaire.

## Commandes utiles

| Commande | Rôle |
|---|---|
| `php bin/console debug:router` | Lister les adresses du site |
| `php bin/console lint:twig templates` | Vérifier la syntaxe des pages |
| `php bin/console doctrine:schema:validate` | Vérifier que les entités et la base correspondent |
| `php bin/console cache:clear` | Vider le cache |

## Auteurs

Elric, Valentin et Nathan — BTS SIO option SLAM.
