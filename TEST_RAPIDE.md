# ⚡ Test rapide de connexion

## 🎯 Test immédiat à faire

### Sur votre téléphone :

1. **Ouvrez le navigateur** (Chrome, Firefox, etc.)

2. **Allez sur cette URL** :
   ```
   http://192.168.1.10:8000/api/login
   ```

3. **Résultat attendu** :
   - ✅ **Si vous voyez une erreur JSON** (ex: `{"message":"The email field is required."}`) → **La connexion fonctionne !** Le problème est dans l'app Flutter.
   - ❌ **Si vous voyez "Impossible d'accéder à ce site"** → Le problème est réseau/firewall.

---

## 🔧 Si le test navigateur ne fonctionne pas

### Vérification 1 : Même réseau WiFi

- **Ordinateur** : Vérifiez le nom du WiFi dans les paramètres
- **Téléphone** : Vérifiez que vous êtes sur le **même réseau WiFi**

### Vérification 2 : IP correcte

Sur l'ordinateur, vérifiez l'IP :
```powershell
ipconfig
```

Cherchez l'adresse IPv4 sous "Wi-Fi" ou "Carte réseau sans fil".

Si ce n'est pas `192.168.1.10`, mettez à jour l'URL dans l'app.

### Vérification 3 : Redémarrer le serveur

Arrêtez le serveur (Ctrl+C) et redémarrez-le :
```bash
cd C:\exo_flutter\WorkTimeTrackBack
php artisan serve --host=0.0.0.0 --port=8000
```

---

## ✅ Si le test navigateur fonctionne

Si le navigateur du téléphone peut accéder à l'URL, mais pas l'app Flutter :

1. **Redémarrez l'application Flutter** complètement
2. **Vérifiez que l'URL dans `api_service.dart` est exactement** :
   ```dart
   static const String baseUrl = 'http://192.168.1.10:8000/api';
   ```
3. **Nettoyez et reconstruisez l'app** :
   ```bash
   flutter clean
   flutter pub get
   flutter run
   ```

---

## 📱 Résultat attendu dans l'app

Une fois que tout fonctionne, vous devriez voir dans les logs :

```
✅ [AuthProvider] Validation OK, appel de _apiService.login()...
✅ [AuthProvider] Réponse reçue de _apiService.login()
✅ [LoginScreen] authProvider.login() terminé, success: true
```

Et l'application devrait vous rediriger vers l'écran d'accueil.

