# Configuration de la Base de Données MySQL

## Étapes de Configuration

### 1. Créer le fichier .env

Créez un fichier `.env` à la racine du projet `WorkTimeTrackBack` avec le contenu suivant :

```env
APP_NAME=WorkTimeTrack
APP_ENV=local
APP_KEY=
APP_DEBUG=true
APP_TIMEZONE=UTC
APP_URL=http://localhost

APP_LOCALE=fr
APP_FALLBACK_LOCALE=fr
APP_FAKER_LOCALE=fr_FR

LOG_CHANNEL=stack
LOG_LEVEL=debug

# Configuration MySQL
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=worktimetrack
DB_USERNAME=root
DB_PASSWORD=

SESSION_DRIVER=database
SESSION_LIFETIME=120

CACHE_STORE=database
QUEUE_CONNECTION=database
```

### 2. Générer la clé d'application

```bash
php artisan key:generate
```

### 3. Créer la base de données MySQL

Connectez-vous à MySQL et créez la base de données :

```sql
CREATE DATABASE worktimetrack CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

### 4. Exécuter les migrations

```bash
php artisan migrate
```

### 5. Installer Laravel Sanctum (si nécessaire)

```bash
composer require laravel/sanctum
php artisan vendor:publish --provider="Laravel\Sanctum\SanctumServiceProvider"
php artisan migrate
```

### 6. Démarrer le serveur

```bash
php artisan serve
```

Le serveur sera accessible sur `http://localhost:8000`

## Configuration pour les Tests Mobiles

Pour que l'application Flutter puisse accéder à l'API depuis un appareil mobile ou un émulateur :

1. **Trouver l'IP de votre machine** :
   - Windows : `ipconfig` dans CMD
   - Linux/Mac : `ifconfig` ou `ip addr`

2. **Modifier l'URL dans Flutter** :
   - Ouvrir `lib/services/api_service.dart`
   - Modifier `baseUrl` :
     - Pour émulateur Android : `http://10.0.2.2:8000/api`
     - Pour appareil physique : `http://VOTRE_IP:8000/api` (ex: `http://192.168.1.100:8000/api`)

3. **Démarrer le serveur Laravel sur toutes les interfaces** :
   ```bash
   php artisan serve --host=0.0.0.0 --port=8000
   ```

4. **Vérifier le firewall** :
   - Assurez-vous que le port 8000 n'est pas bloqué par le firewall Windows

## Vérification

Testez l'API avec :
```bash
curl http://localhost:8000/api/login
```

Vous devriez recevoir une réponse JSON (même si c'est une erreur d'authentification, cela confirme que l'API fonctionne).

