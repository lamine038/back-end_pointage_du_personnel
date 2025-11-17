# 🔍 Vérifier que le serveur Laravel est démarré

## ✅ Diagnostic des logs

D'après les logs Flutter, l'application **utilise bien l'API** ! Le problème est :

```
❌ [API] SocketException capturée: No route to host
```

Cela signifie que le téléphone ne peut pas se connecter au serveur.

---

## 🔧 Solutions

### 1. Vérifier que le serveur est démarré

Le serveur Laravel doit être démarré avec cette commande :

```bash
cd C:\exo_flutter\WorkTimeTrackBack
php artisan serve --host=0.0.0.0 --port=8000
```

**Important** :
- ✅ Utilisez `--host=0.0.0.0` (pas `127.0.0.1` ou `localhost`)
- ✅ Le port doit être `8000`
- ✅ Gardez cette fenêtre ouverte pendant que vous testez

### 2. Vérifier que le serveur écoute bien

Vous devriez voir dans la console :
```
INFO  Server running on [http://0.0.0.0:8000].
```

### 3. Tester depuis le navigateur

Sur votre ordinateur, ouvrez :
```
http://192.168.1.10:8000/api/login
```

Vous devriez voir une erreur JSON (normal, pas de données POST).

Si vous voyez "Impossible d'accéder à ce site" → Le serveur n'est pas démarré.

### 4. Vérifier le firewall

Le firewall Windows peut bloquer le port 8000.

**Solution temporaire** : Désactiver temporairement le firewall pour tester.

**Solution permanente** : Autoriser le port 8000 dans le firewall.

### 5. Vérifier que le téléphone et l'ordinateur sont sur le même WiFi

- Le téléphone doit être connecté au **même réseau WiFi** que l'ordinateur
- Vérifiez que les deux sont sur le même réseau (même nom WiFi)

---

## 🧪 Test rapide

1. **Démarrez le serveur** :
   ```bash
   cd C:\exo_flutter\WorkTimeTrackBack
   php artisan serve --host=0.0.0.0 --port=8000
   ```

2. **Testez depuis le navigateur** (sur l'ordinateur) :
   ```
   http://192.168.1.10:8000/api/login
   ```

3. **Si ça fonctionne dans le navigateur** mais pas dans l'app :
   - Problème de réseau entre téléphone et ordinateur
   - Vérifiez que les deux sont sur le même WiFi

4. **Si ça ne fonctionne pas dans le navigateur** :
   - Le serveur n'est pas démarré correctement
   - Vérifiez la commande `php artisan serve --host=0.0.0.0 --port=8000`

---

## 📱 Après correction

Une fois le serveur démarré correctement, vous devriez voir dans les logs Flutter :

```
🔐 [API] Tentative de connexion...
📡 [API] Réponse reçue: Status 200
✅ [API] Connexion réussie
```

Au lieu de :
```
❌ [API] SocketException capturée: No route to host
```

