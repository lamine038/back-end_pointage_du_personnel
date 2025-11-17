-- Script SQL pour créer la base de données WorkTimeTrack
-- Exécutez ce script dans MySQL avant de lancer les migrations Laravel

CREATE DATABASE IF NOT EXISTS worktimetrack 
CHARACTER SET utf8mb4 
COLLATE utf8mb4_unicode_ci;

-- Vérifier que la base de données a été créée
SHOW DATABASES LIKE 'worktimetrack';

-- Note: Les tables seront créées automatiquement par les migrations Laravel
-- Exécutez: php artisan migrate

