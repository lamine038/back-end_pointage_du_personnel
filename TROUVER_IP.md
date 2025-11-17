# 🔍 Trouver l'IP de votre machine

## Méthode 1 : PowerShell

```powershell
ipconfig
```

Cherchez "Adresse IPv4" sous votre connexion WiFi ou Ethernet.

Exemple :
```
Carte réseau sans fil Wi-Fi :
   Adresse IPv4. . . . . . . . . . . . . . . . . . . .: 192.168.1.15
```

## Méthode 2 : Command Prompt

```cmd
ipconfig
```

## Méthode 3 : Interface graphique

1. Ouvrez "Paramètres" > "Réseau et Internet"
2. Cliquez sur votre connexion WiFi/Ethernet
3. Cherchez "Adresse IPv4"

---

## ⚠️ Important

- Utilisez l'IP de votre **connexion WiFi** (pas Ethernet si vous êtes sur WiFi)
- L'IP doit commencer par `192.168.` ou `10.0.` (réseau local)
- Le téléphone et l'ordinateur doivent être sur le **même réseau WiFi**

---

## 🔧 Après avoir trouvé l'IP

1. Modifiez `lib/services/api_service.dart` ligne 15 :
   ```dart
   static const String baseUrl = 'http://VOTRE_IP:8000/api';
   ```

2. Redémarrez le serveur Laravel :
   ```bash
   cd C:\exo_flutter\WorkTimeTrackBack
   php artisan serve --host=0.0.0.0 --port=8000
   ```

3. Testez à nouveau la connexion

