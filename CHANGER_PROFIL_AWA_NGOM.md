# 🔧 Changer le profil WiFi "AWA NGOM" en "Privé"

## ✅ Méthode simple (Recommandée)

### Étape 1 : Ouvrir les Paramètres
- Appuyez sur **Windows + I**
- Ou : Menu Démarrer > ⚙️ **Paramètres**

### Étape 2 : Aller dans Réseau
- Cliquez sur **"Réseau et Internet"**

### Étape 3 : Ouvrir Wi‑Fi
- Cliquez sur **"Wi‑Fi"** dans le menu de gauche

### Étape 4 : Sélectionner votre réseau
- Cliquez sur **"AWA NGOM"** (votre réseau actuel)

### Étape 5 : Changer le profil
- Cherchez **"Profil réseau"** ou **"Network profile"**
- Sélectionnez **"Privé"** (au lieu de "Public")

### Étape 6 : Fermer
- Fermez la fenêtre

---

## ✅ Méthode rapide (PowerShell)

1. **Ouvrez PowerShell en administrateur** :
   - Clic droit sur le menu Démarrer
   - Sélectionnez **"Windows PowerShell (Admin)"**
   - Cliquez sur **"Oui"** si demandé

2. **Exécutez cette commande** :
   ```powershell
   Set-NetConnectionProfile -InterfaceAlias "Wi-Fi" -NetworkCategory Private
   ```

3. **Vérifiez** :
   ```powershell
   Get-NetConnectionProfile
   ```
   Vous devriez voir **"Private"** au lieu de "Public"

---

## 🧪 Test après changement

Depuis le navigateur de votre téléphone, allez sur :
```
http://192.168.1.10:8000/api/login
```

**Résultat attendu** : Vous devriez voir une erreur JSON (pas "Impossible d'accéder").

Si vous voyez l'erreur JSON → ✅ **Ça fonctionne !** Testez maintenant dans l'app Flutter.

