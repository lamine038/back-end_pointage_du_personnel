<?php
/**
 * Script pour créer 3 entreprises de test
 * Usage: php creer_entreprises_test.php
 */

require __DIR__ . '/vendor/autoload.php';

$app = require_once __DIR__ . '/bootstrap/app.php';
$app->make(\Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use App\Models\Entreprise;

echo "=== Création de 3 entreprises de test ===\n\n";

$entreprises = [
    [
        'name' => 'TechCorp Solutions',
        'adresse' => '123 Avenue des Technologies, Paris 75001',
        'heure_arrivee' => '09:00:00',
        'tolerance_retard' => 15,
    ],
    [
        'name' => 'BTP Construction',
        'adresse' => '456 Rue du Bâtiment, Lyon 69001',
        'heure_arrivee' => '08:00:00',
        'tolerance_retard' => 10,
    ],
    [
        'name' => 'Services Pro',
        'adresse' => '789 Boulevard des Services, Marseille 13001',
        'heure_arrivee' => '09:30:00',
        'tolerance_retard' => 20,
    ],
];

$created = [];

foreach ($entreprises as $index => $data) {
    // Vérifier si l'entreprise existe déjà
    $existing = Entreprise::where('name', $data['name'])->first();
    
    if ($existing) {
        echo "⚠️  Entreprise '{$data['name']}' existe déjà (ID: {$existing->id})\n";
        $created[] = $existing;
    } else {
        $entreprise = Entreprise::create($data);
        echo "✅ Entreprise créée: {$entreprise->name} (ID: {$entreprise->id})\n";
        echo "   - Adresse: {$entreprise->adresse}\n";
        echo "   - Heure d'arrivée: {$entreprise->heure_arrivee}\n";
        echo "   - Tolérance retard: {$entreprise->tolerance_retard} minutes\n\n";
        $created[] = $entreprise;
    }
}

echo "\n=== Résumé ===\n";
echo "Total: " . count($created) . " entreprise(s) disponible(s)\n\n";

foreach ($created as $entreprise) {
    echo "  - ID: {$entreprise->id} | Nom: {$entreprise->name}\n";
}

echo "\n✅ Terminé! Vous pouvez maintenant créer des utilisateurs et des sites pour ces entreprises.\n";

