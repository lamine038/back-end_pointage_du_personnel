<?php
/**
 * Script pour créer des sites pour les 3 entreprises
 * Usage: php creer_sites_pour_entreprises.php
 */

require __DIR__ . '/vendor/autoload.php';

$app = require_once __DIR__ . '/bootstrap/app.php';
$app->make(\Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use App\Models\Entreprise;
use App\Models\Site;
use Illuminate\Support\Str;

echo "=== Création de sites pour les entreprises ===\n\n";

$entreprises = Entreprise::all();

if ($entreprises->isEmpty()) {
    echo "❌ Aucune entreprise trouvée. Créez d'abord des entreprises.\n";
    exit(1);
}

$sitesParEntreprise = [
    // TechCorp Solutions (ID: 1)
    [
        'nom' => 'Bureau Principal',
        'adresse' => '123 Avenue des Technologies, Paris 75001',
        'latitude' => 48.8566,
        'longitude' => 2.3522,
        'radius' => 50,
    ],
    [
        'nom' => 'Agence Paris Nord',
        'adresse' => '456 Boulevard de la Villette, Paris 75019',
        'latitude' => 48.8833,
        'longitude' => 2.3667,
        'radius' => 50,
    ],
    // BTP Construction (ID: 2)
    [
        'nom' => 'Chantier Lyon Centre',
        'adresse' => '456 Rue du Bâtiment, Lyon 69001',
        'latitude' => 45.7640,
        'longitude' => 4.8357,
        'radius' => 100,
    ],
    [
        'nom' => 'Chantier Lyon Part-Dieu',
        'adresse' => '789 Avenue de la Part-Dieu, Lyon 69003',
        'latitude' => 45.7600,
        'longitude' => 4.8600,
        'radius' => 100,
    ],
    // Services Pro (ID: 3)
    [
        'nom' => 'Bureau Marseille',
        'adresse' => '789 Boulevard des Services, Marseille 13001',
        'latitude' => 43.2965,
        'longitude' => 5.3698,
        'radius' => 50,
    ],
    [
        'nom' => 'Entrepôt Marseille',
        'adresse' => '321 Zone Industrielle, Marseille 13015',
        'latitude' => 43.3200,
        'longitude' => 5.3800,
        'radius' => 200,
    ],
];

$created = [];

foreach ($entreprises as $entreprise) {
    echo "📦 Entreprise: {$entreprise->name} (ID: {$entreprise->id})\n";
    
    // Déterminer quels sites créer pour cette entreprise
    $sitesACreer = [];
    if ($entreprise->id == 1) {
        // TechCorp Solutions - 2 sites
        $sitesACreer = array_slice($sitesParEntreprise, 0, 2);
    } elseif ($entreprise->id == 2) {
        // BTP Construction - 2 sites
        $sitesACreer = array_slice($sitesParEntreprise, 2, 2);
    } elseif ($entreprise->id == 3) {
        // Services Pro - 2 sites
        $sitesACreer = array_slice($sitesParEntreprise, 4, 2);
    }
    
    foreach ($sitesACreer as $siteData) {
        // Vérifier si le site existe déjà
        $existing = Site::where('entreprise_id', $entreprise->id)
            ->where('nom', $siteData['nom'])
            ->first();
        
        if ($existing) {
            echo "  ⚠️  Site '{$siteData['nom']}' existe déjà (ID: {$existing->id})\n";
            $created[] = $existing;
        } else {
            $site = Site::create([
                'entreprise_id' => $entreprise->id,
                'nom' => $siteData['nom'],
                'adresse' => $siteData['adresse'],
                'latitude' => $siteData['latitude'],
                'longitude' => $siteData['longitude'],
                'radius' => $siteData['radius'],
                'qr_code_path' => Str::random(32),
            ]);
            
            echo "  ✅ Site créé: {$site->nom} (ID: {$site->id})\n";
            echo "     QR Code: {$site->qr_code_path}\n";
            $created[] = $site;
        }
    }
    echo "\n";
}

echo "=== Résumé ===\n";
echo "Total: " . count($created) . " site(s) créé(s)\n\n";

// Grouper par entreprise
$grouped = [];
foreach ($created as $site) {
    $entrepriseName = $site->entreprise->name;
    if (!isset($grouped[$entrepriseName])) {
        $grouped[$entrepriseName] = [];
    }
    $grouped[$entrepriseName][] = $site;
}

foreach ($grouped as $entrepriseName => $sites) {
    echo "📦 {$entrepriseName}:\n";
    foreach ($sites as $site) {
        echo "   - {$site->nom} (ID: {$site->id})\n";
    }
    echo "\n";
}

echo "✅ Terminé! Les sites sont maintenant disponibles dans l'application.\n";
echo "\n💡 Pour tester:\n";
echo "   1. Connectez-vous avec un utilisateur lié à une entreprise\n";
echo "   2. Allez sur l'onglet 'Pointer'\n";
echo "   3. Les sites de votre entreprise apparaîtront dans la liste\n";

