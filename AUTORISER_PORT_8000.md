# 🔥 Autoriser le port 8000 dans le Firewall Windows

## 📋 Méthode 1 : Interface graphique (Recommandée)

### Étape 1 : Ouvrir le Pare-feu Windows

1. Appuyez sur **Windows + R**
2. Tapez : `wf.msc`
3. Appuyez sur **Entrée**

**OU**

1. Ouvrez le **Panneau de configuration**
2. Allez dans **Système et sécurité**
3. Cliquez sur **Pare-feu Windows Defender avec sécurité avancée**

### Étape 2 : Créer une nouvelle règle de trafic entrant

1. Dans le panneau de gauche, cliquez sur **Règles de trafic entrant**
2. Dans le panneau de droite, cliquez sur **Nouvelle règle...**

### Étape 3 : Configurer la règle

1. **Type de règle** :
   - Sélectionnez **Port**
   - Cliquez sur **Suivant**

2. **Protocole et ports** :
   - Sélectionnez **TCP**
   - Sélectionnez **Ports locaux spécifiques**
   - Entrez : `8000`
   - Cliquez sur **Suivant**

3. **Action** :
   - Sélectionnez **Autoriser la connexion**
   - Cliquez sur **Suivant**

4. **Profil** :
   - Cochez **Domaine**
   - Cochez **Privé**
   - Cochez **Public**
   - Cliquez sur **Suivant**

5. **Nom** :
   - Nom : `Laravel Port 8000`
   - Description (optionnel) : `Autorise les connexions au serveur Laravel sur le port 8000`
   - Cliquez sur **Terminer**

### ✅ Vérification

La nouvelle règle devrait apparaître dans la liste "Règles de trafic entrant" avec un statut "Activé".

---

## 📋 Méthode 2 : PowerShell (Rapide)

### Ouvrir PowerShell en tant qu'administrateur

1. Cliquez sur le menu Démarrer
2. Tapez "PowerShell"
3. Clic droit sur "Windows PowerShell"
4. Sélectionnez **Exécuter en tant qu'administrateur**

### Exécuter la commande

```powershell
New-NetFirewallRule -DisplayName "Laravel Port 8000" -Direction Inbound -LocalPort 8000 -Protocol TCP -Action Allow
```

### Vérifier que la règle est créée

```powershell
Get-NetFirewallRule -DisplayName "Laravel Port 8000"
```

Vous devriez voir la règle avec `Enabled: True`.

---

## 📋 Méthode 3 : Désactiver temporairement le firewall (Test uniquement)

⚠️ **ATTENTION** : Cette méthode désactive temporairement le firewall. Utilisez-la uniquement pour tester.

### Étape 1 : Ouvrir les paramètres du pare-feu

1. Appuyez sur **Windows + R**
2. Tapez : `firewall.cpl`
3. Appuyez sur **Entrée**

### Étape 2 : Désactiver temporairement

1. Cliquez sur **Activer ou désactiver le pare-feu Windows Defender**
2. Pour "Réseau privé", cochez **Désactiver le pare-feu Windows Defender**
3. Cliquez sur **OK**

### ⚠️ Important

**Réactivez le firewall après le test** pour la sécurité de votre ordinateur.

---

## 🧪 Test après avoir autorisé le port

1. **Redémarrez le serveur Laravel** :
   ```bash
   cd C:\exo_flutter\WorkTimeTrackBack
   php artisan serve --host=0.0.0.0 --port=8000
   ```

2. **Testez depuis l'application Flutter** :
   - Ouvrez l'app sur votre téléphone
   - Connectez-vous avec : `test@test.com` / `test123`
   - Regardez les logs dans la console Flutter

3. **Vous devriez voir** :
   ```
   ✅ [API] Connexion réussie
   ✅ [API] Token sauvegardé
   ```

Au lieu de :
```
❌ [API] SocketException capturée: No route to host
```

---

## 🔍 Vérifier que la règle fonctionne

### Test depuis PowerShell

```powershell
Test-NetConnection -ComputerName 192.168.1.10 -Port 8000
```

Vous devriez voir `TcpTestSucceeded : True`.

### Test depuis le navigateur (sur votre téléphone)

Ouvrez dans le navigateur de votre téléphone :
```
http://192.168.1.10:8000/api/login
```

Vous devriez voir une erreur JSON (normal, pas de données POST). Si vous voyez "Impossible d'accéder à ce site", la règle n'est pas correcte.

---

## 🛠️ Dépannage

### Si la règle ne fonctionne pas

1. **Vérifiez que le serveur Laravel est démarré** :
   ```bash
   php artisan serve --host=0.0.0.0 --port=8000
   ```

2. **Vérifiez que vous êtes sur le même réseau WiFi** :
   - Téléphone et ordinateur doivent être sur le même WiFi

3. **Vérifiez l'IP** :
   ```powershell
   ipconfig
   ```
   Assurez-vous que l'IP dans `api_service.dart` correspond à votre IP WiFi.

4. **Essayez de désactiver temporairement le firewall** pour tester si c'est bien le problème.

---

## ✅ Résumé

**Méthode recommandée** : Utilisez la **Méthode 1 (Interface graphique)** ou la **Méthode 2 (PowerShell)** pour créer une règle permanente.

**Méthode de test** : Utilisez la **Méthode 3** uniquement pour tester rapidement, puis créez une règle permanente.

Une fois le port 8000 autorisé, votre téléphone pourra se connecter au serveur Laravel et la connexion fonctionnera !

