<?php
/**
 * Script pour créer 3 managers de test
 * Chaque manager est assigné à une entreprise (et indirectement à ses sites)
 * Usage: php creer_managers_test.php
 */

require __DIR__ . '/vendor/autoload.php';

$app = require_once __DIR__ . '/bootstrap/app.php';
$app->make(\Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use App\Models\User;
use App\Models\Entreprise;
use App\Models\Site;
use Illuminate\Support\Facades\Hash;

echo "=== Création de 3 managers de test ===\n\n";

// Récupérer les entreprises existantes
$entreprises = Entreprise::all();

if ($entreprises->isEmpty()) {
    echo "❌ Aucune entreprise trouvée. Veuillez d'abord créer des entreprises.\n";
    echo "   Exécutez: php creer_entreprises_test.php\n";
    exit(1);
}

echo "Entreprises disponibles:\n";
foreach ($entreprises as $entreprise) {
    $sitesCount = Site::where('entreprise_id', $entreprise->id)->count();
    echo "  - ID: {$entreprise->id} | Nom: {$entreprise->name} | Sites: {$sitesCount}\n";
}
echo "\n";

// Définir les 3 managers
$managers = [
    [
        'name' => 'Jean Dupont',
        'phone' => '0612345678',
        'email' => 'jean.dupont@worktimetrack.com',
        'password' => 'secret123',
        'role' => 'manager',
        'entreprise_index' => 0, // Première entreprise
    ],
    [
        'name' => 'Marie Martin',
        'phone' => '0623456789',
        'email' => 'marie.martin@worktimetrack.com',
        'password' => 'secret123',
        'role' => 'manager',
        'entreprise_index' => 1, // Deuxième entreprise (ou première si une seule)
    ],
    [
        'name' => 'Paul Bernard',
        'phone' => '0634567890',
        'email' => 'paul.bernard@worktimetrack.com',
        'password' => 'secret123',
        'role' => 'manager',
        'entreprise_index' => 2, // Troisième entreprise (ou première si moins de 3)
    ],
];

$created = [];

foreach ($managers as $index => $managerData) {
    // Déterminer l'entreprise (utiliser modulo pour éviter les erreurs)
    $entrepriseIndex = min($managerData['entreprise_index'], $entreprises->count() - 1);
    $entreprise = $entreprises[$entrepriseIndex];
    
    // Vérifier si le manager existe déjà (par email ou téléphone)
    $existing = User::where(function($query) use ($managerData) {
        $query->where('email', $managerData['email'])
              ->orWhere('phone', $managerData['phone']);
    })->first();
    
    if ($existing) {
        echo "⚠️  Manager '{$managerData['name']}' existe déjà (ID: {$existing->id})\n";
        echo "   - Email: {$existing->email}\n";
        echo "   - Téléphone: {$existing->phone}\n";
        $entrepriseName = $existing->entreprise ? $existing->entreprise->name : 'N/A';
        echo "   - Entreprise: {$entrepriseName}\n\n";
        $created[] = $existing;
    } else {
        // Créer le manager
        $manager = User::create([
            'name' => $managerData['name'],
            'phone' => $managerData['phone'],
            'email' => $managerData['email'],
            'password' => Hash::make($managerData['password']),
            'role' => $managerData['role'],
            'entreprise_id' => $entreprise->id,
        ]);
        
        echo "✅ Manager créé: {$manager->name} (ID: {$manager->id})\n";
        echo "   - Email: {$manager->email}\n";
        echo "   - Téléphone: {$manager->phone}\n";
        echo "   - Mot de passe: {$managerData['password']}\n";
        echo "   - Rôle: {$manager->role}\n";
        echo "   - Entreprise: {$entreprise->name} (ID: {$entreprise->id})\n";
        
        // Afficher les sites de l'entreprise
        $sites = Site::where('entreprise_id', $entreprise->id)->get();
        if ($sites->isNotEmpty()) {
            echo "   - Sites disponibles pour ce manager:\n";
            foreach ($sites as $site) {
                echo "     • {$site->nom} (ID: {$site->id})\n";
            }
        } else {
            echo "   ⚠️  Aucun site créé pour cette entreprise\n";
        }
        
        echo "\n";
        $created[] = $manager;
    }
}

echo "\n=== Résumé ===\n";
echo "Total: " . count($created) . " manager(s) créé(s)\n\n";

foreach ($created as $manager) {
    $entreprise = $manager->entreprise;
    $sitesCount = Site::where('entreprise_id', $manager->entreprise_id)->count();
    echo "  - ID: {$manager->id} | Nom: {$manager->name}\n";
    echo "    Email: {$manager->email} | Téléphone: {$manager->phone}\n";
    echo "    Entreprise: {$entreprise->name} | Sites: {$sitesCount}\n";
    echo "    Mot de passe: secret123\n\n";
}

echo "✅ Terminé! Les managers peuvent maintenant se connecter avec:\n";
echo "   - Email ou téléphone\n";
echo "   - Mot de passe: secret123\n\n";

echo "📝 Note: Les champs suivants ne sont pas encore dans la base de données:\n";
echo "   - Photo de profil\n";
echo "   - Fonction / Poste\n";
echo "   - Département\n";
echo "   - Date d'embauche\n";
echo "   - Adresse\n";
echo "   - Salaire\n";
echo "   - Signature\n";
echo "   Ces champs nécessiteraient une migration pour ajouter des colonnes à la table 'users'.\n";

