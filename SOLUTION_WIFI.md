# 🔧 Solution : Connexion impossible même sur le même WiFi

## ❌ Problème identifié

Vous êtes sur le même WiFi mais le navigateur du téléphone ne peut pas accéder au serveur.

## 🔍 Causes possibles

### 1. Le serveur n'écoute pas sur toutes les interfaces

Le serveur doit être démarré avec `--host=0.0.0.0` (pas `localhost` ou `127.0.0.1`).

**Vérifiez la commande utilisée** :
```bash
php artisan serve --host=0.0.0.0 --port=8000
```

### 2. Le firewall bloque les connexions entrantes

Même si la règle existe, elle doit être configurée pour le profil "Privé".

### 3. Le réseau WiFi est en mode "Public"

Windows peut traiter le WiFi comme un réseau "Public" au lieu de "Privé", et le firewall bloque les connexions.

---

## ✅ Solutions à essayer

### Solution 1 : Redémarrer le serveur correctement

1. **Arrêtez le serveur actuel** (Ctrl+C dans la fenêtre)

2. **Redémarrez-le avec cette commande exacte** :
   ```bash
   cd C:\exo_flutter\WorkTimeTrackBack
   php artisan serve --host=0.0.0.0 --port=8000
   ```

3. **Vérifiez que vous voyez** :
   ```
   INFO  Server running on [http://0.0.0.0:8000].
   ```

### Solution 2 : Vérifier et mettre à jour la règle firewall

La règle doit être active pour le profil "Privé" :

```powershell
# Vérifier la règle actuelle
Get-NetFirewallRule -DisplayName "Laravel Port 8000" | Select-Object DisplayName, Enabled, Profile

# Si le profil n'inclut pas "Private", recréez la règle
Remove-NetFirewallRule -DisplayName "Laravel Port 8000"
New-NetFirewallRule -DisplayName "Laravel Port 8000" -Direction Inbound -LocalPort 8000 -Protocol TCP -Action Allow -Profile Domain,Private,Public
```

### Solution 3 : Changer le profil réseau WiFi en "Privé"

1. Ouvrez **Paramètres Windows** (Windows + I)
2. Allez dans **Réseau et Internet** > **Wi-Fi**
3. Cliquez sur votre réseau WiFi "home"
4. Sous "Profil réseau", sélectionnez **Privé** (au lieu de Public)

### Solution 4 : Désactiver temporairement le firewall (TEST)

⚠️ **Uniquement pour tester** :

1. Ouvrez le **Panneau de configuration**
2. Allez dans **Pare-feu Windows Defender**
3. Cliquez sur **Activer ou désactiver le pare-feu Windows Defender**
4. Pour "Réseau privé", cochez **Désactiver le pare-feu Windows Defender**
5. Cliquez sur **OK**
6. Testez depuis le navigateur du téléphone
7. **Réactivez le firewall après le test !**

### Solution 5 : Vérifier que le serveur écoute bien

Depuis PowerShell, vérifiez :
```powershell
netstat -ano | findstr :8000
```

Vous devriez voir :
```
TCP    0.0.0.0:8000           0.0.0.0:0              LISTENING       [PID]
```

Si vous voyez `127.0.0.1:8000` au lieu de `0.0.0.0:8000`, le serveur n'écoute pas sur toutes les interfaces.

---

## 🧪 Test après chaque solution

Après chaque solution, testez depuis le navigateur du téléphone :
```
http://192.168.1.10:8000/api/login
```

Vous devriez voir une erreur JSON (pas "Impossible d'accéder").

---

## 📋 Ordre recommandé

1. **Solution 1** : Redémarrer le serveur avec `--host=0.0.0.0`
2. **Solution 3** : Changer le profil réseau en "Privé"
3. **Solution 2** : Vérifier/mettre à jour la règle firewall
4. **Solution 4** : Désactiver temporairement le firewall (si rien ne fonctionne)

---

## 💡 Si rien ne fonctionne

Essayez de changer le port (par exemple 8080) :

1. **Modifiez le serveur** :
   ```bash
   php artisan serve --host=0.0.0.0 --port=8080
   ```

2. **Créez une règle firewall pour le port 8080** :
   ```powershell
   New-NetFirewallRule -DisplayName "Laravel Port 8080" -Direction Inbound -LocalPort 8080 -Protocol TCP -Action Allow
   ```

3. **Mettez à jour `api_service.dart`** :
   ```dart
   static const String baseUrl = 'http://192.168.1.10:8080/api';
   ```

4. **Testez depuis le navigateur du téléphone** :
   ```
   http://192.168.1.10:8080/api/login
   ```

