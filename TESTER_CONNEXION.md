# 🧪 Tester la connexion au serveur Laravel

## ✅ Vérifications effectuées

D'après les diagnostics :
- ✅ Le serveur Laravel est démarré
- ✅ Le port 8000 est en écoute sur `0.0.0.0:8000`
- ✅ L'IP de la machine est `192.168.1.10`

## 🔍 Tests à effectuer

### 1. Test depuis le navigateur (sur l'ordinateur)

Ouvrez dans votre navigateur :
```
http://192.168.1.10:8000/api/login
```

**Résultat attendu** : Une erreur JSON (normal, pas de données POST envoyées)
**Si vous voyez "Impossible d'accéder à ce site"** : Le serveur n'est pas accessible

### 2. Test depuis le navigateur du téléphone

Sur votre téléphone, ouvrez le navigateur et allez sur :
```
http://192.168.1.10:8000/api/login
```

**Résultat attendu** : Une erreur JSON
**Si vous voyez "Impossible d'accéder à ce site"** : 
- Le téléphone et l'ordinateur ne sont pas sur le même WiFi
- Le firewall bloque toujours le port 8000

### 3. Vérifier que le téléphone et l'ordinateur sont sur le même WiFi

- Sur l'ordinateur : Vérifiez le nom du WiFi dans les paramètres réseau
- Sur le téléphone : Vérifiez que vous êtes connecté au **même réseau WiFi**

### 4. Vérifier le firewall

Même si vous avez autorisé le port 8000, vérifiez que la règle est active :

```powershell
Get-NetFirewallRule -DisplayName "Laravel Port 8000" | Select-Object DisplayName, Enabled, Direction, Action
```

La règle doit avoir `Enabled: True`

### 5. Test avec curl (si disponible)

Depuis PowerShell :
```powershell
curl http://192.168.1.10:8000/api/login -Method POST -ContentType "application/json" -Body '{"email":"test@test.com","password":"test123"}'
```

---

## 🛠️ Solutions possibles

### Si le test navigateur fonctionne mais pas l'app

1. **Vérifiez l'URL dans `api_service.dart`** :
   - Doit être : `http://192.168.1.10:8000/api`
   - Pas : `http://localhost:8000/api`
   - Pas : `http://10.0.2.2:8000/api` (c'est pour l'émulateur)

2. **Redémarrez l'application Flutter** après avoir modifié l'URL

### Si le test navigateur ne fonctionne pas

1. **Vérifiez que le serveur est démarré avec `--host=0.0.0.0`** :
   ```bash
   php artisan serve --host=0.0.0.0 --port=8000
   ```

2. **Vérifiez le firewall** :
   - Autorisez le port 8000 (voir `AUTORISER_PORT_8000.md`)
   - Ou désactivez temporairement le firewall pour tester

3. **Vérifiez que le téléphone et l'ordinateur sont sur le même WiFi**

---

## 📱 Après correction

Une fois que tout fonctionne, vous devriez voir dans les logs Flutter :

```
✅ [AuthProvider] Validation OK, appel de _apiService.login()...
✅ [AuthProvider] Réponse reçue de _apiService.login()
✅ [LoginScreen] authProvider.login() terminé, success: true
```

Et l'application devrait vous rediriger vers l'écran d'accueil.

