-- Script pour créer un site de test
-- À exécuter dans MySQL après avoir créé une entreprise et un utilisateur admin

-- 1. D'abord, vérifiez votre entreprise_id (remplacez 1 par l'ID de votre entreprise)
-- SELECT id, name FROM entreprises;

-- 2. Créer un site de test (remplacez 1 par votre entreprise_id)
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
    48.8566, -- Latitude de Paris (exemple)
    2.3522,  -- Longitude de Paris (exemple)
    50,      -- Rayon de 50 mètres pour le GPS
    'test_qr_code_12345', -- Code QR pour les tests
    NOW(),
    NOW()
);

-- 3. Vérifier que le site a été créé
-- SELECT * FROM sites WHERE entreprise_id = 1;

