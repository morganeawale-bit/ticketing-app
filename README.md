# 🎫 Application de Gestion de Ticketing — Bakery

> Projet scolaire — TP Développement Web Laravel  
> Application de gestion de tickets d'intervention pour une entreprise de maintenance

---

## 📋 Présentation du projet

Cette application web permet de gérer des tickets d'intervention entre trois types d'acteurs :

- **L'administrateur** — gère les projets, clients, utilisateurs et tickets
- **Le collaborateur** — traite les interventions assignées
- **Le client** — suit ses projets et valide les interventions facturables

---

## 🛠️ Technologies utilisées

| Technologie | Version | Rôle |
|-------------|---------|------|
| PHP | 8.3 | Langage backend |
| Laravel | 12 | Framework MVC |
| MySQL | 8 | Base de données |
| Blade | — | Moteur de templates |
| CSS3 | — | Styles personnalisés |
| JavaScript | ES6 | Interactions frontend |
| Font Awesome | 6.5 | Icônes |
| Google Fonts | Poppins | Typographie |

---

## ⚙️ Installation

### Prérequis

- PHP 8.1+
- Composer
- MySQL (MAMP / WAMP / Laragon)
- Node.js (optionnel)

### Étapes d'installation

**1. Cloner le projet**
```bash
git clone <url-du-repo>
cd ticketing-app
```

**2. Installer les dépendances PHP**
```bash
composer install
```

**3. Configurer l'environnement**
```bash
cp .env.example .env
php artisan key:generate
```

**4. Configurer la base de données dans `.env`**
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=8889
DB_DATABASE=ticketing_app
DB_USERNAME=root
DB_PASSWORD=root
```

**5. Créer la base de données et lancer les migrations**
```bash
php artisan migrate
```

**6. Insérer les données de test**
```bash
php artisan db:seed
```

**7. Lancer le serveur**
```bash
php artisan serve
```

L'application est accessible sur `http://localhost:8000`

---

## 👥 Comptes de test

| Rôle | Email | Mot de passe |
|------|-------|-------------|
| Administrateur | bosslady@yahoo.fr | password |
| Administrateur | kendricklamar@yahoo.fr | password |
| Collaborateur | rexy@yahoo.fr | password |
| Client | travisscott@yahoo.fr | password |

---

## 🗂️ Structure du projet

```
ticketing-app/
├── app/
│   ├── Http/
│   │   └── Controllers/
│   │       ├── AdminController.php       # Gestion admin
│   │       ├── CollabController.php      # Gestion collaborateur
│   │       ├── ClientController.php      # Gestion client
│   │       ├── AuthController.php        # Authentification
│   │       └── Api/
│   │           └── TicketApiController.php  # API REST
│   └── Models/
│       ├── User.php
│       ├── Ticket.php
│       ├── Projet.php
│       └── Client.php
├── database/
│   ├── migrations/
│   └── seeders/
│       └── DatabaseSeeder.php
├── public/
│   └── css/
│       ├── admin.css
│       ├── collab.css
│       ├── style.css
│       └── auth.css
├── resources/
│   └── views/
│       ├── layouts/
│       │   ├── admin.blade.php
│       │   ├── collab.blade.php
│       │   ├── client.blade.php
│       │   └── auth.blade.php
│       ├── admin/
│       ├── collab/
│       ├── client/
│       └── auth/
└── routes/
    ├── web.php
    └── api.php
```

---

## 🗄️ Base de données

### Tables principales

**`users`** — Tous les utilisateurs de la plateforme
| Colonne | Type | Description |
|---------|------|-------------|
| id | bigint | Clé primaire |
| nom | string | Nom de famille |
| prenom | string | Prénom |
| email | string | Email unique |
| password | string | Mot de passe hashé |
| role | enum | admin / collaborateur / client |
| client_id | FK | Entreprise rattachée (clients) |
| telephone | string | Téléphone optionnel |
| entreprise_demandee | string | Demande de rattachement |
| compte_valide | boolean | Validation admin |

**`clients`** — Les entreprises clientes
| Colonne | Type | Description |
|---------|------|-------------|
| id | bigint | Clé primaire |
| nom | string | Nom de l'entreprise |

**`projets`** — Les projets par client
| Colonne | Type | Description |
|---------|------|-------------|
| id | bigint | Clé primaire |
| client_id | FK | Entreprise associée |
| nom | string | Nom du projet |
| ref | string | Référence unique |
| description | text | Description |
| collaborateur_nom | string | Collaborateur assigné |
| heures_total | decimal | Heures incluses au forfait |
| heures_consomme | decimal | Heures consommées |
| taux_horaire | decimal | Taux hors forfait (€/h) |

**`tickets`** — Les tickets d'intervention
| Colonne | Type | Description |
|---------|------|-------------|
| id | bigint | Clé primaire |
| projet_id | FK | Projet associé |
| collaborateur_id | FK | Collaborateur assigné |
| titre | string | Titre du ticket |
| description | text | Description |
| statut | string | Nouveau / En cours / Résolu... |
| priorite | string | basse / moyenne / haute |
| type_facturation | string | Inclus / Hors forfait |
| temps_estime | decimal | Heures estimées |
| temps_impute | decimal | Heures réellement passées |
| statut_collab | string | accepte / refuse |
| note_refus_collab | text | Raison du refus collab |
| validation_client_statut | string | en_attente / valide / refuse |
| validation_client_commentaire | text | Commentaire refus client |
| validation_client_date | datetime | Date de validation |

---

## 🔑 Fonctionnalités

### Authentification
- Connexion avec redirection automatique selon le rôle
- Inscription → compte client créé par défaut
- Protection des routes avec middleware `auth`
- Déconnexion sécurisée via POST

### Espace Administrateur
- **Dashboard** — KPI en temps réel + tickets urgents + API REST
- **Projets** — CRUD complet avec suivi des heures
- **Tickets** — CRUD + assignation collaborateur + réassignation
- **Clients** — Gestion des entreprises
- **Utilisateurs** — Liste de tous les comptes
- **Rôles** — Modification des rôles en temps réel
- **Validation clients** — Validation et rattachement des nouveaux clients

### Espace Collaborateur
- **Dashboard** — Timeline des projets + barres de progression
- **Tickets** — Uniquement les tickets assignés au collaborateur connecté
- **Accepter / Refuser** un ticket avec commentaire obligatoire
- **Saisie des heures** — Mise à jour automatique du projet
- **Profil & Paramètres** — Modification des informations personnelles

### Espace Client
- **Inscription** → Demande de rattachement à une entreprise
- **Page d'attente** — En attente de validation admin
- **Dashboard** — Stats filtrées par entreprise
- **Projets** — Uniquement les projets de son entreprise
- **Tickets** — Validation / contestation des tickets facturables
- **Profil & Paramètres** — Modification des informations personnelles

### API REST
- `GET /api/tickets` — Liste tous les tickets en JSON
- `GET /api/tickets/{id}` — Détail d'un ticket
- `POST /api/tickets` — Créer un ticket via l'API
- Consommée en JavaScript avec `fetch()` sur le dashboard admin

---

## 🔄 Flux métier

### Cycle de vie d'un ticket

```
Admin crée ticket
       ↓
Collaborateur assigné
       ↓
Collab accepte ✅ ou refuse ❌
       ↓ (si refus)
Admin voit l'alerte → réassigne
       ↓ (si accepte)
Collab traite → saisit les heures
       ↓ (si hors forfait)
Client valide ✅ ou conteste ❌
       ↓
Ticket clôturé / Résolu
```

### Validation d'un compte client

```
Client s'inscrit
       ↓
Page d'attente → saisit son entreprise
       ↓
Admin voit la demande → valide + rattache à une entreprise
       ↓
Client accède à son espace
```

---

## 🌐 Routes principales

### Web
| Méthode | URL | Description |
|---------|-----|-------------|
| GET | /login | Page de connexion |
| POST | /login | Traitement connexion |
| GET | /register | Page d'inscription |
| POST | /register | Création de compte |
| POST | /logout | Déconnexion |
| GET | /admin/dashboard | Dashboard admin |
| GET | /collab/dashboard | Dashboard collaborateur |
| GET | /client/dashboard | Dashboard client |
| GET | /client/attente | Page d'attente validation |

### API
| Méthode | URL | Description |
|---------|-----|-------------|
| GET | /api/tickets | Liste des tickets (JSON) |
| GET | /api/tickets/{id} | Détail d'un ticket |
| POST | /api/tickets | Créer un ticket |

---

## Interface

L'application utilise un design **Glassmorphism** avec :
- Fond animé avec blobs colorés
- Cartes translucides avec effet blur
- Palette de couleurs chaudes (marron/orangé)
- Responsive design (mobile, tablette, desktop)
- Navigation sticky avec menu déroulant profil

---

##  Auteur

Projet réalisé dans le cadre d'un TP scolaire de développement web.
