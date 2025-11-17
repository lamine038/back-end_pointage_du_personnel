# 🔧 Dépannage - Problème de connexion employé

## ✅ Employés disponibles dans la base de données

1. **lamine kama**
   - Email: `laminekama038@gmail.com`
   - Entreprise ID: 2
   - Rôle: employee

2. **baba kama**
   - Email: `baba12@gmail.com`
   - Entreprise ID: 3
   - Rôle: employee

3. **Daba diouf**
   - Email: `daba1234@gmail.com`
   - Entreprise ID: 1
   - Rôle: employee

---

## 🔍 Vérifications à faire

### 1. Vérifier que le serveur Laravel est démarré

```bash
cd C:\exo_flutter\WorkTimeTrackBack
php artisan serve --host=0.0.0.0 --port=8000
```

**Important** : Utilisez `--host=0.0.0.0` pour que le serveur soit accessible depuis votre téléphone.

### 2. Vérifier l'URL de l'API dans Flutter

Ouvrez `lib/services/api_service.dart` et vérifiez :

```dart
static const String baseUrl = 'http://192.168.1.10:8000/api';
```

**Remplacez `192.168.1.10` par l'IP de votre machine** :
- Windows : Ouvrez PowerShell et tapez `ipconfig`
- Cherchez "Adresse IPv4" (ex: 192.168.1.XXX)

### 3. Tester la connexion depuis un navigateur

Ouvrez dans votre navigateur :
```
http://192.168.1.10:8000/api/me
```

Si vous voyez une erreur JSON, c'est normal (pas de token). Si vous voyez une erreur de connexion, le serveur n'est pas accessible.

### 4. Vérifier le mot de passe

Les employés existants ont été créés avec leurs propres mots de passe. Si vous ne vous souvenez plus du mot de passe :

**Option A** : Réinitialiser le mot de passe via un script PHP
**Option B** : Créer un nouvel employé de test

### 5. Vérifier le firewall Windows

Le firewall peut bloquer le port 8000. Vérifiez que le port est ouvert.

---

## 🛠️ Solutions

### Solution 1 : Réinitialiser le mot de passe d'un employé

Créez un fichier `reset_password.php` :

```php
<?php
require __DIR__ . '/vendor/autoload.php';
$app = require_once __DIR__ . '/bootstrap/app.php';
$app->make(\Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use App\Models\User;
use Illuminate\Support\Facades\Hash;

$email = 'laminekama038@gmail.com'; // Changez l'email
$newPassword = 'password123'; // Nouveau mot de passe

$user = User::where('email', $email)->first();
if ($user) {
    $user->password = Hash::make($newPassword);
    $user->save();
    echo "✅ Mot de passe réinitialisé pour {$user->name}\n";
    echo "Nouveau mot de passe: {$newPassword}\n";
} else {
    echo "❌ Utilisateur non trouvé\n";
}
```

Exécutez : `php reset_password.php`

### Solution 2 : Créer un nouvel employé de test

Créez un fichier `creer_employe_test.php` :

```php
<?php
require __DIR__ . '/vendor/autoload.php';
$app = require_once __DIR__ . '/bootstrap/app.php';
$app->make(\Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use App\Models\User;
use App\Models\Entreprise;
use Illuminate\Support\Facades\Hash;

$entreprise = Entreprise::first(); // Première entreprise disponible

$user = User::create([
    'name' => 'Test Employé',
    'email' => 'test@test.com',
    'phone' => '0600000000',
    'password' => Hash::make('test123'),
    'role' => 'employee',
    'entreprise_id' => $entreprise->id,
]);

echo "✅ Employé créé:\n";
echo "Email: test@test.com\n";
echo "Mot de passe: test123\n";
```

Exécutez : `php creer_employe_test.php`

---

## 📱 Test depuis l'application Flutter

1. Ouvrez l'application
2. Sur l'écran de connexion :
   - Email : `laminekama038@gmail.com` (ou un autre)
   - Mot de passe : (votre mot de passe)
3. Cliquez sur "Se connecter"

**Si ça ne fonctionne pas**, vérifiez :
- Le message d'erreur affiché
- Les logs dans la console Flutter
- Les logs Laravel (`storage/logs/laravel.log`)

---

## 🐛 Erreurs courantes

### "Timeout exception"
→ Le serveur Laravel n'est pas démarré ou l'URL est incorrecte

### "Les identifiants fournis sont incorrects"
→ Le mot de passe est incorrect

### "Impossible de se connecter au serveur"
→ Problème de réseau ou firewall

### "Non autorisé" (401)
→ Token invalide ou expiré

---

## ✅ Checklist rapide

- [ ] Serveur Laravel démarré avec `--host=0.0.0.0`
- [ ] URL API correcte dans `api_service.dart`
- [ ] IP de la machine correcte
- [ ] Mot de passe correct
- [ ] Firewall n'bloque pas le port 8000
- [ ] Téléphone et ordinateur sur le même réseau WiFi

