# 🧪 Test depuis le téléphone

## ✅ État actuel

- ✅ Profil réseau : **Private** (correct)
- ✅ Règle firewall : Active
- ✅ Serveur Laravel : Démarré

## 🎯 Test à faire MAINTENANT

### Sur votre téléphone :

1. **Ouvrez le navigateur** (Chrome, Firefox, Safari, etc.)

2. **Tapez cette URL** dans la barre d'adresse :
   ```
   http://192.168.1.10:8000/api/login
   ```

3. **Appuyez sur Entrée**

4. **Dites-moi ce que vous voyez** :

   - **Option A** : Vous voyez une erreur JSON comme :
     ```json
     {"message":"The email field is required."}
     ```
     → ✅ **La connexion fonctionne !** Le problème est dans l'app Flutter.

   - **Option B** : Vous voyez "Impossible d'accéder à ce site" ou "This site can't be reached"
     → ❌ **Problème réseau.** Le téléphone ne peut pas accéder au serveur.

---

## 🔧 Si Option A (erreur JSON)

Si le navigateur du téléphone peut accéder au serveur, mais pas l'app Flutter :

1. **Vérifiez l'URL dans `api_service.dart`** :
   - Doit être : `http://192.168.1.10:8000/api`
   - Vérifiez qu'il n'y a pas d'espace ou de faute de frappe

2. **Redémarrez complètement l'application Flutter**

3. **Nettoyez et reconstruisez l'app** :
   ```bash
   cd C:\exo_flutter\WorkTimeTrack
   flutter clean
   flutter pub get
   flutter run
   ```

---

## 🔧 Si Option B (impossible d'accéder)

Si le navigateur du téléphone ne peut pas accéder au serveur :

### Vérification 1 : Même WiFi

- **Ordinateur** : Connecté à "AWA NGOM" ou "AWA NGOM 3" ?
- **Téléphone** : Vérifiez que vous êtes connecté au **même réseau WiFi**

⚠️ **Important** : Les deux doivent être sur **exactement le même réseau**.

### Vérification 2 : IP correcte

L'IP peut avoir changé. Vérifiez sur l'ordinateur :
```powershell
ipconfig
```

Si l'IP n'est plus `192.168.1.10`, mettez à jour l'URL dans l'app.

### Vérification 3 : Recréer la règle firewall

Parfois, recréer la règle résout le problème :

```powershell
Remove-NetFirewallRule -DisplayName "Laravel Port 8000"
New-NetFirewallRule -DisplayName "Laravel Port 8000" -Direction Inbound -LocalPort 8000 -Protocol TCP -Action Allow -Profile Private
```

### Vérification 4 : Désactiver temporairement le firewall (TEST)

⚠️ **Uniquement pour tester** :

1. Panneau de configuration > Pare-feu Windows Defender
2. Activer ou désactiver le pare-feu Windows Defender
3. Désactivez pour "Réseau privé"
4. Testez depuis le navigateur du téléphone
5. **Réactivez après le test !**

---

## 📱 Après le test

**Dites-moi ce que vous voyez dans le navigateur du téléphone**, et je vous donnerai la solution exacte !

