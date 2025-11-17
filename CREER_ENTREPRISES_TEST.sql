-- Script SQL pour créer 3 entreprises de test
-- À exécuter dans MySQL

USE worktimetrack;

-- Entreprise 1 : TechCorp Solutions
INSERT INTO entreprises (name, adresse, heure_arrivee, tolerance_retard, created_at, updated_at)
VALUES (
    'TechCorp Solutions',
    '123 Avenue des Technologies, Paris 75001',
    '09:00:00',
    15,
    NOW(),
    NOW()
);

-- Entreprise 2 : BTP Construction
INSERT INTO entreprises (name, adresse, heure_arrivee, tolerance_retard, created_at, updated_at)
VALUES (
    'BTP Construction',
    '456 Rue du Bâtiment, Lyon 69001',
    '08:00:00',
    10,
    NOW(),
    NOW()
);

-- Entreprise 3 : Services Pro
INSERT INTO entreprises (name, adresse, heure_arrivee, tolerance_retard, created_at, updated_at)
VALUES (
    'Services Pro',
    '789 Boulevard des Services, Marseille 13001',
    '09:30:00',
    20,
    NOW(),
    NOW()
);

-- Vérifier les entreprises créées
SELECT id, name, adresse, heure_arrivee, tolerance_retard FROM entreprises;

