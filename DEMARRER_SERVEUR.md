# 🚀 Démarrer le serveur Laravel pour téléphone physique

## ⚠️ PROBLÈME DÉTECTÉ

Le serveur écoute actuellement sur `127.0.0.1:8000` (localhost uniquement).
Il doit écouter sur `0.0.0.0:8000` pour être accessible depuis votre téléphone.

## ✅ SOLUTION

### Option 1 : Utiliser le script batch (recommandé)

Double-cliquez sur `DEMARRER_SERVEUR.bat` dans ce dossier.

### Option 2 : Commande manuelle

Ouvrez un terminal dans ce dossier et exécutez :

```bash
php artisan serve --host=0.0.0.0 --port=8000
```

**IMPORTANT** : Vous devez voir ce message :
```
Laravel development server started: http://0.0.0.0:8000
```

**❌ Si vous voyez** : `http://127.0.0.1:8000` ou `http://localhost:8000`, c'est incorrect !

## 🔍 Vérification

Après avoir démarré le serveur, vérifiez qu'il écoute bien sur toutes les interfaces :

```bash
netstat -an | findstr :8000
```

Vous devriez voir :
```
TCP    0.0.0.0:8000         0.0.0.0:0              LISTENING
```

**❌ Si vous voyez** : `TCP    127.0.0.1:8000`, le serveur n'est pas accessible depuis le réseau.

## 📱 Test depuis le téléphone

Sur votre téléphone, ouvrez Chrome et allez à :
```
http://192.168.1.10:8000/api/login
```

Si vous voyez une réponse JSON (même une erreur), c'est bon signe !

## 🔥 Firewall

Si ça ne fonctionne toujours pas, vérifiez le firewall Windows :
- Autorisez le port 8000 (TCP entrant)
- Ou désactivez temporairement le firewall pour tester

