# 🔧 Changer le profil réseau WiFi en "Privé"

## 🎯 Problème

Votre réseau WiFi est probablement en mode "Public", ce qui bloque les connexions entrantes même avec une règle firewall.

## ✅ Solution : Changer le profil en "Privé"

### Méthode 1 : Via les Paramètres Windows (Recommandée)

1. **Appuyez sur Windows + I** pour ouvrir les Paramètres

2. Allez dans **Réseau et Internet** > **Wi-Fi**

3. Cliquez sur votre réseau WiFi **"home"**

4. Sous **"Profil réseau"**, sélectionnez **"Privé"** (au lieu de "Public")

5. Fermez les paramètres

6. **Testez à nouveau** depuis le navigateur du téléphone :
   ```
   http://192.168.1.10:8000/api/login
   ```

### Méthode 2 : Via PowerShell (Administrateur)

1. **Ouvrez PowerShell en tant qu'administrateur**

2. **Trouvez l'index de votre interface WiFi** :
   ```powershell
   Get-NetConnectionProfile
   ```
   Notez le **Name** et l'**InterfaceIndex** de votre réseau "home"

3. **Changez le profil en Privé** :
   ```powershell
   Set-NetConnectionProfile -InterfaceAlias "Wi-Fi" -NetworkCategory Private
   ```

4. **Vérifiez que c'est bien changé** :
   ```powershell
   Get-NetConnectionProfile
   ```
   Le **NetworkCategory** doit être "Private"

5. **Testez à nouveau** depuis le navigateur du téléphone

---

## 🧪 Test après changement

Après avoir changé le profil en "Privé", testez depuis le navigateur du téléphone :

```
http://192.168.1.10:8000/api/login
```

**Résultat attendu** : Vous devriez voir une erreur JSON (pas "Impossible d'accéder").

---

## 💡 Si ça ne fonctionne toujours pas

Essayez aussi de **recréer la règle firewall** après avoir changé le profil :

```powershell
Remove-NetFirewallRule -DisplayName "Laravel Port 8000"
New-NetFirewallRule -DisplayName "Laravel Port 8000" -Direction Inbound -LocalPort 8000 -Protocol TCP -Action Allow -Profile Private
```

Puis testez à nouveau.

