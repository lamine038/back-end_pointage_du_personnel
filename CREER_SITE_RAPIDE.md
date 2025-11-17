# 🚀 Créer un site rapidement - Guide rapide

## ⚡ Méthode la plus rapide : Script PHP

### Étape 1 : Exécuter le script

```bash
cd C:\exo_flutter\WorkTimeTrackBack
php creer_site_test.php
```

Le script va :
1. Lister vos entreprises
2. Vous demander quelle entreprise utiliser
3. Créer automatiquement un site de test "Bureau Principal"

### Étape 2 : Vérifier dans l'app

Ouvrez l'application Flutter → Onglet "Pointer" → Le site devrait apparaître !

---

## 📝 Méthode alternative : SQL direct

### Étape 1 : Trouver votre entreprise_id

Connectez-vous à MySQL :

```bash
mysql -u root -p worktimetrack
```

Puis exécutez :

```sql
SELECT id, name FROM entreprises;
```

Notez l'ID (ex: `1`).

### Étape 2 : Créer le site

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
    48.8566,
    2.3522,
    50,
    'test_qr_001',
    NOW(),
    NOW()
);
```

### Étape 3 : Vérifier

```sql
SELECT * FROM sites;
```

---

## 🎯 Coordonnées GPS pour tester

### Paris (exemple)
- Latitude: `48.8566`
- Longitude: `2.3522`

### Votre position actuelle
Pour trouver vos coordonnées :
1. Ouvrez Google Maps sur votre téléphone
2. Cliquez sur votre position
3. Les coordonnées s'affichent

Ou utilisez l'app WorkTimeTrack pour pointer et récupérer vos coordonnées !

---

## ✅ Après création

1. **Relancez l'app Flutter** (ou rafraîchissez)
2. **Allez sur "Pointer"**
3. **Le site devrait apparaître** dans la liste déroulante
4. **Sélectionnez-le** et testez GPS/QR Code !

---

## 🔧 Si le site n'apparaît pas

1. Vérifiez que votre utilisateur est lié à la bonne entreprise
2. Vérifiez les logs de l'app pour voir les erreurs
3. Testez l'API directement : `GET /api/sites` avec votre token

---

## 📱 Prochainement

L'interface Flutter pour créer des sites sera développée pour les admins.

Pour l'instant, utilisez le script PHP ou SQL pour créer des sites de test rapidement !

