# 📖 Guide détaillé : Changer le profil réseau en "Privé"

## 🎯 Objectif

Changer le profil de votre WiFi "AWA NGOM" de "Public" à "Privé" sur votre ordinateur Windows.

---

## ✅ Méthode 1 : Via les Paramètres Windows (La plus simple)

### Étape 1 : Ouvrir les Paramètres

1. **Appuyez sur la touche Windows** (touche avec le logo Windows) **+ I** en même temps
   - Ou cliquez sur le menu Démarrer > ⚙️ **Paramètres**

### Étape 2 : Aller dans les paramètres réseau

2. Dans la fenêtre des Paramètres, cliquez sur **"Réseau et Internet"**
   - C'est l'icône avec des barres de signal WiFi

### Étape 3 : Accéder aux paramètres WiFi

3. Dans le menu de gauche, cliquez sur **"Wi-Fi"**

### Étape 4 : Sélectionner votre réseau

4. Vous verrez une liste de réseaux. Cliquez sur **"AWA NGOM"** (votre réseau actuel)
   - Ou cherchez le nom de votre réseau WiFi

### Étape 5 : Changer le profil

5. Vous verrez les propriétés du réseau. Cherchez **"Profil réseau"** ou **"Network profile"**
   - Il y a deux options : **"Public"** et **"Privé"**

6. **Sélectionnez "Privé"** (cliquez sur le bouton radio ou la case)

### Étape 6 : Fermer

7. Fermez la fenêtre des Paramètres

### ✅ C'est fait !

Le profil est maintenant en "Privé". Testez depuis votre téléphone :
```
http://192.168.1.10:8000/api/login
```

---

## ✅ Méthode 2 : Via PowerShell (Plus rapide)

### Étape 1 : Ouvrir PowerShell en administrateur

1. **Clic droit** sur le menu Démarrer (ou appuyez sur **Windows + X**)
2. Sélectionnez **"Windows PowerShell (Admin)"** ou **"Terminal (Admin)"**
3. Si une fenêtre de contrôle de compte utilisateur apparaît, cliquez sur **"Oui"**

### Étape 2 : Exécuter la commande

2. **Tapez cette commande** (copiez-collez) :
   ```powershell
   Set-NetConnectionProfile -InterfaceAlias "Wi-Fi" -NetworkCategory Private
   ```

3. **Appuyez sur Entrée**

### Étape 3 : Vérifier

4. **Tapez cette commande** pour vérifier :
   ```powershell
   Get-NetConnectionProfile
   ```

5. Vous devriez voir que **NetworkCategory** est maintenant **"Private"** (au lieu de "Public")

### ✅ C'est fait !

Le profil est maintenant en "Privé". Testez depuis votre téléphone.

---

## 🧪 Test après changement

Après avoir changé le profil, testez depuis le navigateur de votre téléphone :

1. Ouvrez le navigateur sur votre téléphone
2. Allez sur : `http://192.168.1.10:8000/api/login`
3. **Résultat attendu** : Vous devriez voir une erreur JSON (pas "Impossible d'accéder")

Si vous voyez l'erreur JSON → ✅ **Ça fonctionne !** Testez maintenant dans l'app Flutter.

---

## 📸 Aide visuelle

Si vous ne trouvez pas les options, voici où chercher :

**Windows 10/11** :
- Paramètres > Réseau et Internet > Wi-Fi > [Votre réseau] > Propriétés > Profil réseau

**Anciennes versions** :
- Panneau de configuration > Réseau et partage > Modifier les paramètres de partage avancés

---

## ❓ Problème ?

Si vous ne trouvez pas l'option "Profil réseau" :

1. **Vérifiez que vous êtes bien connecté au WiFi** "AWA NGOM"
2. **Essayez la méthode PowerShell** (plus directe)
3. **Redémarrez votre ordinateur** et réessayez

---

## 💡 Astuce

Une fois que c'est fait, vous n'aurez plus besoin de le refaire. Windows se souviendra que ce réseau est "Privé".

