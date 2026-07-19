# DevJobs API

API RESTful développée avec **Laravel**, pour une plateforme de mise en relation entre développeurs et entreprises tech. Elle permet aux candidats de rechercher et postuler à des offres selon leurs compétences, aux entreprises de publier et gérer leurs offres et candidatures reçues, et aux administrateurs de superviser l'ensemble de la plateforme.

> Projet réalisé dans le cadre d'un brief individuel — Simplon Safi.

## Sommaire

- [Fonctionnalités](#fonctionnalités)
- [Stack technique](#stack-technique)
- [Modèle de données](#modèle-de-données)
- [Règles de gestion](#règles-de-gestion)
- [Prérequis](#prérequis)
- [Installation](#installation)
- [Utilisation quotidienne](#utilisation-quotidienne)
- [Endpoints de l'API](#endpoints-de-lapi)
- [Structure du projet](#structure-du-projet)
- [Tests](#tests)

## Fonctionnalités

L'API gère 3 rôles distincts :

| Rôle | Fonctionnalités |
|---|---|
| **Candidat** | Inscription/connexion, renseigner ses compétences, rechercher des offres (titre, compétence, entreprise), postuler, suivre le statut de ses candidatures |
| **Entreprise** | Gérer son profil (nom, secteur, description, logo), publier/modifier/supprimer ses offres, consulter les candidatures reçues, accepter/refuser une candidature |
| **Admin** | Gérer les utilisateurs, les offres et les compétences, consulter des statistiques globales de la plateforme |

## Stack technique

- **Laravel 13** (PHP 8.5)
- **Laravel Sanctum** — authentification API par jetons (Bearer token)
- **Eloquent ORM** — relations entre entités
- **Form Requests** — validation des données entrantes
- **Policies** — autorisation par rôle / propriétaire de la ressource
- **MySQL 8.4**, **Mailpit** (test des emails)
- **Docker Desktop + Laravel Sail** — environnement de développement conteneurisé

## Modèle de données

```mermaid
erDiagram
    USERS ||--o| ENTREPRISES : "possede (si role=entreprise)"
    USERS ||--o{ CANDIDATURES : "soumet (si role=candidat)"
    USERS }o--o{ COMPETENCES : "renseigne (candidat)"
    ENTREPRISES ||--o{ OFFRES : "publie"
    OFFRES ||--o{ CANDIDATURES : "recoit"
    OFFRES }o--o{ COMPETENCES : "requiert"

    USERS {
        bigint id
        string prenom
        string nom
        string email
        string password
        enum role
    }
    ENTREPRISES {
        bigint id
        bigint user_id
        string nom
        string secteur
        string description
        string logo
    }
    OFFRES {
        bigint id
        bigint entreprise_id
        string titre
        text description
        string type_contrat
    }
    COMPETENCES {
        bigint id
        string nom
    }
    CANDIDATURES {
        bigint id
        bigint user_id
        bigint offre_id
        enum statut
    }
```

## Règles de gestion

- Un candidat possède plusieurs candidatures ; une candidature est liée à un seul candidat et une seule offre.
- Une entreprise possède plusieurs offres ; une offre appartient à une seule entreprise.
- Une offre peut requérir plusieurs compétences, et une compétence peut être associée à plusieurs offres (many-to-many).
- Un candidat ne peut postuler qu'une seule fois à la même offre (contrainte unique en base).
- Une entreprise ne peut modifier/supprimer que ses propres offres ; un admin peut agir sur toutes les offres.
- Le statut d'une candidature ne peut être modifié que par l'entreprise propriétaire de l'offre concernée, ou par un admin.

## Prérequis

- [Docker Desktop](https://www.docker.com/products/docker-desktop/)

Aucune installation locale de PHP, Composer ou MySQL n'est nécessaire : tout tourne dans des conteneurs Docker via Laravel Sail.

> **Note Windows sans WSL2 Linux** : si le script bash `./vendor/bin/sail` n'est pas exécutable sur votre machine (absence de distribution WSL Linux), toutes les commandes ci-dessous utilisent directement `docker compose`, qui fonctionne de façon identique.

## Installation

```powershell
# 1. Cloner le dépôt
git clone https://github.com/taoufikx-star/DevJobs-.git devjobs-api
cd devjobs-api

# 2. Copier le fichier d'environnement et l'adapter si besoin
cp .env.example .env

# 3. Construire les images et démarrer les conteneurs (app Laravel, MySQL, Mailpit)
docker compose up -d --build

# 4. Générer la clé d'application
docker compose exec laravel.test php artisan key:generate

# 5. Installer les dépendances PHP (si le dossier vendor n'est pas déjà présent)
docker compose exec laravel.test composer install

# 6. Lancer les migrations et peupler la base avec des données de démonstration
docker compose exec laravel.test php artisan migrate --seed
```

L'API est ensuite accessible sur **http://localhost**.

Services disponibles :

| Service | URL |
|---|---|
| API | http://localhost/api |
| MySQL | localhost:3306 |
| Mailpit (interface mail de test) | http://localhost:8025 |

## Utilisation quotidienne

```powershell
# Démarrer l'environnement
docker compose up -d

# Arrêter l'environnement
docker compose down

# Suivre les logs de l'application
docker compose logs -f laravel.test

# Exécuter une commande artisan
docker compose exec laravel.test php artisan <commande>

# Exécuter une commande composer
docker compose exec laravel.test composer <commande>

# Ouvrir un terminal dans le conteneur applicatif
docker compose exec laravel.test bash
```

## Endpoints de l'API

Toutes les routes sont préfixées par `/api`. Les routes protégées nécessitent un header `Authorization: Bearer <token>` (jeton obtenu via `/login` ou `/register`).

| Méthode | Endpoint | Accès | Description |
|---|---|---|---|
| POST | `/register` | Public | Inscription (candidat ou entreprise) |
| POST | `/login` | Public | Connexion, retourne un jeton Sanctum |
| POST | `/logout` | Authentifié | Révoque le jeton courant |
| GET | `/me` | Authentifié | Profil de l'utilisateur connecté |
| PUT | `/me/competences` | Candidat | Met à jour ses compétences |
| GET | `/offres` | Public | Liste des offres |
| GET | `/offres/{id}` | Public | Détail d'une offre |
| GET | `/search/offres` | Public | Recherche par `titre`, `competence`, `entreprise` |
| POST | `/offres` | Entreprise / Admin | Créer une offre |
| PUT | `/offres/{id}` | Entreprise propriétaire / Admin | Modifier une offre |
| DELETE | `/offres/{id}` | Entreprise propriétaire / Admin | Supprimer une offre |
| POST | `/offres/{id}/candidatures` | Candidat | Postuler à une offre |
| GET | `/candidatures` | Authentifié | Ses candidatures (candidat) / reçues (entreprise) / toutes (admin) |
| PUT | `/candidatures/{id}/statut` | Entreprise propriétaire / Admin | Accepter / refuser une candidature |
| GET/POST/PUT/DELETE | `/entreprises` | Public (lecture) / Propriétaire ou Admin (écriture) | Profil entreprise |
| GET/POST/PUT/DELETE | `/competences` | Public (lecture) / Admin (écriture) | Référentiel de compétences |
| GET/PUT/DELETE | `/users` | Admin | Gestion des utilisateurs |
| GET | `/stats` | Admin | Statistiques globales (offres, candidatures, utilisateurs) |

## Structure du projet

```
app/
├── Http/
│   ├── Controllers/Api/   # Contrôleurs REST
│   ├── Middleware/         # Middleware de vérification de rôle
│   └── Requests/           # Form Requests de validation
├── Models/                 # User, Entreprise, Offre, Competence, Candidature
└── Policies/                # Autorisations par rôle / propriétaire
database/
├── migrations/
├── factories/
└── seeders/
routes/
└── api.php
```

## Tests

```powershell
docker compose exec laravel.test php artisan test
```
