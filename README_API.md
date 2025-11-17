# WorkTimeTrack Backend API

API Laravel pour l'application de pointage WorkTimeTrack.

## Installation

1. Installer les dépendances :
```bash
composer install
```

2. Copier le fichier `.env.example` vers `.env` et configurer :
```bash
cp .env.example .env
php artisan key:generate
```

3. Configurer la base de données dans `.env` :
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=worktimetrack
DB_USERNAME=root
DB_PASSWORD=
```

4. Exécuter les migrations :
```bash
php artisan migrate
```

5. Installer Laravel Sanctum (si nécessaire) :
```bash
composer require laravel/sanctum
php artisan vendor:publish --provider="Laravel\Sanctum\SanctumServiceProvider"
php artisan migrate
```

6. Démarrer le serveur :
```bash
php artisan serve
```

L'API sera accessible sur `http://localhost:8000/api`

## Structure de la Base de Données

### Tables

- **users** : Utilisateurs (admin, manager, employee)
- **entreprises** : Entreprises
- **sites** : Sites de pointage (avec coordonnées GPS et QR code)
- **pointages** : Enregistrements de pointage (arrivée/départ)
- **horaires_personnalises** : Horaires personnalisés par employé

## Endpoints API

### Authentification

- `POST /api/login` - Connexion (email ou téléphone)
- `POST /api/register` - Inscription
- `POST /api/logout` - Déconnexion
- `GET /api/me` - Profil utilisateur connecté

### Pointages

- `POST /api/pointages` - Créer un pointage
  - Body: `{ "site_id": 1, "type": "arrivee|depart", "latitude": 0.0, "longitude": 0.0, "qr_code": "..." }`
- `GET /api/pointages` - Liste des pointages (avec pagination)
- `GET /api/pointages/today` - Pointages du jour

### Sites

- `GET /api/sites` - Liste des sites de l'entreprise
- `GET /api/sites/{id}` - Détails d'un site
- `POST /api/sites` - Créer un site (admin/manager)
- `PUT /api/sites/{id}` - Modifier un site (admin/manager)
- `DELETE /api/sites/{id}` - Supprimer un site (admin/manager)

### Entreprise

- `GET /api/entreprise` - Informations de l'entreprise
- `PUT /api/entreprise` - Modifier l'entreprise (admin)
- `GET /api/entreprise/employees` - Liste des employés (admin/manager)
- `POST /api/entreprise/employees` - Ajouter un employé (admin/manager)
- `PUT /api/entreprise/employees/{id}` - Modifier un employé (admin/manager)
- `DELETE /api/entreprise/employees/{id}` - Supprimer un employé (admin/manager)

### Dashboard (admin/manager)

- `GET /api/dashboard` - Statistiques du jour
- `GET /api/dashboard/daily-report?date=YYYY-MM-DD` - Rapport journalier

## Authentification

L'API utilise Laravel Sanctum pour l'authentification par token.

Toutes les requêtes (sauf login/register) doivent inclure le header :
```
Authorization: Bearer {token}
```

## Rôles

- **admin** : Accès complet
- **manager** : Gestion des employés et sites
- **employee** : Pointage uniquement

## Pointage GPS

Le pointage GPS vérifie que l'utilisateur est dans un rayon de 50m (configurable) du site.

## Pointage QR Code

Chaque site génère un QR code unique. Le pointage QR code vérifie que le code scanné correspond au site sélectionné.

## Détection de Retard

Le système détecte automatiquement les retards en comparant l'heure d'arrivée avec l'heure d'arrivée configurée dans l'entreprise, en tenant compte de la tolérance.

