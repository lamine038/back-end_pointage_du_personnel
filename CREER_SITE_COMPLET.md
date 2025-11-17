# 📍 Comment créer des sites pour tester l'application

## 🎯 Vue d'ensemble

Les **sites** sont les lieux où les employés peuvent pointer (bureaux, chantiers, etc.). Actuellement, seuls les **admins** et **managers** peuvent créer des sites via l'API.

---

## 🚀 Méthode 1 : Créer un site directement en base de données (RAPIDE pour tester)

### Étape 1 : Trouver votre entreprise_id

Connectez-vous à MySQL et exécutez :

```sql
USE worktimetrack;
SELECT id, name FROM entreprises;
```

Notez l'`id` de votre entreprise (ex: `1`).

### Étape 2 : Créer un site de test

Exécutez le script SQL suivant (remplacez `1` par votre `entreprise_id`) :

```sql
INSERT INTO sites (
    entreprise_id,
    nom,
    adresse,
    latitude,
    longitude,
    radius,
    qr_code_path,
    created_at,
    updated_at
) VALUES (
    1, -- ⚠️ REMPLACEZ PAR VOTRE entreprise_id
    'Bureau Principal',
    '123 Rue de la République, Paris',
    48.8566, -- Latitude (exemple: Paris)
    2.3522,  -- Longitude (exemple: Paris)
    50,      -- Rayon de 50 mètres pour validation GPS
    'test_qr_code_12345', -- Code QR pour les tests
    NOW(),
    NOW()
);
```

### Étape 3 : Vérifier

```sql
SELECT * FROM sites WHERE entreprise_id = 1;
```

Vous devriez voir votre site créé !

---

## 🔧 Méthode 2 : Créer un site via l'API (avec Postman ou curl)

### Prérequis
- Avoir un compte **admin** ou **manager**
- Avoir le token d'authentification

### Étape 1 : Se connecter pour obtenir le token

```bash
curl -X POST http://192.168.1.10:8000/api/login \
  -H "Content-Type: application/json" \
  -d '{
    "email": "admin@example.com",
    "password": "password"
  }'
```

Copiez le `token` de la réponse.

### Étape 2 : Créer un site

```bash
curl -X POST http://192.168.1.10:8000/api/sites \
  -H "Content-Type: application/json" \
  -H "Authorization: Bearer VOTRE_TOKEN_ICI" \
  -d '{
    "nom": "Bureau Principal",
    "adresse": "123 Rue de la République, Paris",
    "latitude": 48.8566,
    "longitude": 2.3522,
    "radius": 50
  }'
```

### Réponse attendue :

```json
{
  "message": "Site créé avec succès",
  "site": {
    "id": 1,
    "entreprise_id": 1,
    "nom": "Bureau Principal",
    "adresse": "123 Rue de la République, Paris",
    "latitude": "48.8566",
    "longitude": "2.3522",
    "radius": 50,
    "qr_code_path": "abc123...",
    "created_at": "2024-01-01T10:00:00.000000Z",
    "updated_at": "2024-01-01T10:00:00.000000Z"
  },
  "qr_code_value": "abc123..."
}
```

---

## 📱 Méthode 3 : Via l'interface Flutter (À DÉVELOPPER)

Actuellement, **l'interface Flutter pour créer des sites n'est pas encore implémentée**. Elle sera disponible pour les admins dans une future version.

---

## 🗺️ Comment trouver les coordonnées GPS (latitude/longitude)

### Option 1 : Google Maps
1. Allez sur [Google Maps](https://www.google.com/maps)
2. Cliquez sur l'emplacement exact
3. Les coordonnées apparaissent dans l'URL ou en cliquant sur les coordonnées affichées

### Option 2 : Application mobile
- Utilisez une app de géolocalisation
- Ou utilisez l'app WorkTimeTrack elle-même pour pointer et récupérer vos coordonnées

### Option 3 : Site web
- [LatLong.net](https://www.latlong.net/)
- Entrez l'adresse et récupérez les coordonnées

---

## 📋 Exemples de sites

### Site 1 : Bureau Principal
```sql
INSERT INTO sites (entreprise_id, nom, adresse, latitude, longitude, radius, qr_code_path, created_at, updated_at)
VALUES (1, 'Bureau Principal', '123 Rue de la République, Paris', 48.8566, 2.3522, 50, 'bureau_principal_001', NOW(), NOW());
```

### Site 2 : Chantier A
```sql
INSERT INTO sites (entreprise_id, nom, adresse, latitude, longitude, radius, qr_code_path, created_at, updated_at)
VALUES (1, 'Chantier A', '456 Avenue des Champs, Lyon', 45.7640, 4.8357, 100, 'chantier_a_002', NOW(), NOW());
```

### Site 3 : Entrepôt
```sql
INSERT INTO sites (entreprise_id, nom, adresse, latitude, longitude, radius, qr_code_path, created_at, updated_at)
VALUES (1, 'Entrepôt', '789 Boulevard Industriel, Marseille', 43.2965, 5.3698, 75, 'entrepot_003', NOW(), NOW());
```

---

## ⚙️ Paramètres importants

### `radius` (rayon en mètres)
- **50 mètres** : Pour un bureau (pointage précis)
- **100 mètres** : Pour un chantier (zone plus large)
- **200 mètres** : Pour un entrepôt (zone très large)

### `qr_code_path`
- Code unique pour chaque site
- Utilisé pour valider le pointage QR Code
- Peut être n'importe quelle chaîne unique (ex: `bureau_001`, `site_abc123`)

---

## ✅ Vérification

Après avoir créé un site :

1. **Dans l'app Flutter** :
   - Allez sur l'onglet "Pointer"
   - Le site devrait apparaître dans la liste déroulante

2. **Via l'API** :
```bash
curl -X GET http://192.168.1.10:8000/api/sites \
  -H "Authorization: Bearer VOTRE_TOKEN"
```

---

## 🔍 Dépannage

### Problème : "Aucun site disponible"
- Vérifiez que vous avez créé un site avec le bon `entreprise_id`
- Vérifiez que votre utilisateur est lié à cette entreprise
- Vérifiez que le serveur Laravel est démarré

### Problème : Le site n'apparaît pas dans l'app
- Rafraîchissez l'application (fermez et rouvrez)
- Vérifiez les logs de l'app pour voir les erreurs
- Vérifiez que l'API retourne bien les sites : `GET /api/sites`

---

## 📝 Notes

- Les sites sont **spécifiques à chaque entreprise**
- Un employé ne voit que les sites de son entreprise
- Le `qr_code_path` doit être unique par site
- Les coordonnées GPS sont optionnelles (si null, seul le QR Code fonctionnera)

---

## 🚀 Prochaines étapes

Pour l'instant, utilisez la **Méthode 1** (SQL) pour créer rapidement des sites de test.

Plus tard, nous développerons l'interface Flutter pour que les admins puissent créer des sites directement depuis l'application.

