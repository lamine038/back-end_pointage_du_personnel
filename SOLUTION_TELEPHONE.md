# 🔧 Solution : Ça marche sur l'ordi mais pas sur le téléphone

## ✅ Diagnostic

- ✅ Le serveur Laravel fonctionne (ça marche sur l'ordi)
- ❌ Le téléphone ne peut pas se connecter

Cela signifie que le problème est spécifique à la connexion entre le téléphone et l'ordinateur.

---

## 🔍 Vérifications à faire

### 1. Vérifier que le profil réseau est bien "Privé"

Exécutez dans PowerShell :
```powershell
Get-NetConnectionProfile
```

Le **NetworkCategory** doit être **"Private"** (pas "Public").

Si c'est encore "Public", changez-le :
```powershell
Set-NetConnectionProfile -InterfaceAlias "Wi-Fi" -NetworkCategory Private
```

### 2. Vérifier que le téléphone est sur le même WiFi

- **Sur l'ordinateur** : Vérifiez que vous êtes connecté à "AWA NGOM"
- **Sur le téléphone** : Vérifiez que vous êtes connecté au **même réseau WiFi** "AWA NGOM"

⚠️ **Important** : Le téléphone et l'ordinateur doivent être sur **exactement le même réseau WiFi**.

### 3. Vérifier l'IP de l'ordinateur

L'IP peut avoir changé. Vérifiez :
```powershell
ipconfig
```

Cherchez l'adresse IPv4 sous "Wi-Fi". Si ce n'est plus `192.168.1.10`, mettez à jour l'URL dans l'app Flutter.

### 4. Tester depuis le navigateur du téléphone

Sur votre téléphone, ouvrez le navigateur et allez sur :
```
http://192.168.1.10:8000/api/login
```

**Résultat attendu** :
- ✅ Si vous voyez une erreur JSON → La connexion fonctionne ! Le problème est dans l'app Flutter.
- ❌ Si vous voyez "Impossible d'accéder" → Problème réseau/firewall.

---

## 🔧 Solutions

### Solution 1 : Recréer la règle firewall pour le profil "Privé"

Parfois, la règle existe mais n'est pas active pour le profil "Privé". Recréez-la :

```powershell
# Supprimer l'ancienne règle
Remove-NetFirewallRule -DisplayName "Laravel Port 8000"

# Créer une nouvelle règle spécifiquement pour le profil Privé
New-NetFirewallRule -DisplayName "Laravel Port 8000" -Direction Inbound -LocalPort 8000 -Protocol TCP -Action Allow -Profile Private
```

### Solution 2 : Désactiver temporairement le firewall (TEST)

⚠️ **Uniquement pour tester** :

1. Ouvrez le **Panneau de configuration**
2. Allez dans **Pare-feu Windows Defender**
3. Cliquez sur **Activer ou désactiver le pare-feu Windows Defender**
4. Pour "Réseau privé", cochez **Désactiver le pare-feu Windows Defender**
5. Cliquez sur **OK**
6. Testez depuis le navigateur du téléphone
7. **Réactivez le firewall après le test !**

Si ça fonctionne avec le firewall désactivé, c'est un problème de règle firewall.

### Solution 3 : Vérifier que le serveur écoute bien sur toutes les interfaces

Le serveur doit être démarré avec :
```bash
php artisan serve --host=0.0.0.0 --port=8000
```

Vérifiez que vous voyez :
```
INFO  Server running on [http://0.0.0.0:8000].
```

**PAS** `http://127.0.0.1:8000` ou `http://localhost:8000`.

### Solution 4 : Redémarrer le serveur

Parfois, un redémarrage résout le problème :

1. Arrêtez le serveur (Ctrl+C)
2. Redémarrez-le :
   ```bash
   cd C:\exo_flutter\WorkTimeTrackBack
   php artisan serve --host=0.0.0.0 --port=8000
   ```

### Solution 5 : Vérifier l'IP et mettre à jour l'app

L'IP peut avoir changé. Vérifiez :
```powershell
ipconfig
```

Si l'IP n'est plus `192.168.1.10`, mettez à jour `api_service.dart` avec la nouvelle IP.

---

## 🧪 Test final

Après avoir appliqué les solutions :

1. **Testez depuis le navigateur du téléphone** :
   - `http://192.168.1.10:8000/api/login`
   - Doit afficher une erreur JSON (pas "Impossible d'accéder")

2. **Si le navigateur fonctionne mais pas l'app** :
   - Redémarrez l'application Flutter
   - Vérifiez que l'URL dans `api_service.dart` est correcte
   - Nettoyez et reconstruisez l'app :
     ```bash
     cd C:\exo_flutter\WorkTimeTrack
     flutter clean
     flutter pub get
     flutter run
     ```

---

## 📋 Checklist

- [ ] Le profil réseau est "Private" (pas "Public")
- [ ] Le téléphone et l'ordinateur sont sur le même WiFi "AWA NGOM"
- [ ] L'IP de l'ordinateur est toujours `192.168.1.10`
- [ ] Le serveur est démarré avec `--host=0.0.0.0`
- [ ] La règle firewall est active pour le profil "Private"
- [ ] Le test navigateur sur le téléphone fonctionne

