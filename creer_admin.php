<?php

require __DIR__ . '/vendor/autoload.php';

$app = require_once __DIR__ . '/bootstrap/app.php';
$app->make(\Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use App\Models\User;
use App\Models\Entreprise;
use Illuminate\Support\Facades\Hash;

echo "========================================\n";
echo "  Création d'un compte Admin\n";
echo "========================================\n\n";

// Vérifier si l'admin existe déjà
$existing = User::where('email', 'laminekama@gmail.com')
    ->orWhere('phone', 'laminekama@gmail.com')
    ->first();

if ($existing) {
    echo "⚠️  Un utilisateur avec cet email existe déjà.\n";
    echo "   ID: {$existing->id}\n";
    echo "   Nom: {$existing->name}\n";
    echo "   Email: {$existing->email}\n";
    echo "   Rôle: {$existing->role}\n";
    
    if ($existing->entreprise_id) {
        $entreprise = Entreprise::find($existing->entreprise_id);
        $entrepriseName = $entreprise ? $entreprise->name : 'N/A';
        echo "   Entreprise: {$entrepriseName}\n";
    }
    
    echo "\n";
    $response = readline("Voulez-vous mettre à jour cet utilisateur en admin? (O/N): ");
    
    if (strtolower($response) !== 'o' && strtolower($response) !== 'oui') {
        echo "❌ Opération annulée.\n";
        exit(0);
    }
    
    // Mettre à jour l'utilisateur existant
    $existing->update([
        'role' => 'admin',
        'password' => Hash::make('secret123'),
    ]);
    
    echo "✅ Utilisateur mis à jour avec succès!\n";
    echo "   Email: {$existing->email}\n";
    echo "   Mot de passe: secret123\n";
    echo "   Rôle: admin\n";
    
    if ($existing->entreprise_id) {
        $entreprise = Entreprise::find($existing->entreprise_id);
        $entrepriseName = $entreprise ? $entreprise->name : 'N/A';
        echo "   Entreprise: {$entrepriseName}\n";
    }
    
    exit(0);
}

// Récupérer la première entreprise disponible (ou créer une entreprise par défaut)
$entreprise = Entreprise::first();

if (!$entreprise) {
    echo "⚠️  Aucune entreprise trouvée. Création d'une entreprise par défaut...\n";
    $entreprise = Entreprise::create([
        'name' => 'Entreprise Admin',
        'adresse' => 'Adresse par défaut',
        'heure_arrivee' => '09:00:00',
        'tolerance_retard' => 15,
    ]);
    echo "✅ Entreprise créée: {$entreprise->name} (ID: {$entreprise->id})\n\n";
}

// Créer l'admin
try {
    $admin = User::create([
        'name' => 'Admin Principal',
        'email' => 'laminekama@gmail.com',
        'phone' => null,
        'password' => Hash::make('secret123'),
        'role' => 'admin',
        'entreprise_id' => $entreprise->id,
    ]);
    
    echo "✅ Admin créé avec succès!\n\n";
    echo "Détails de l'admin:\n";
    echo "  ID: {$admin->id}\n";
    echo "  Nom: {$admin->name}\n";
    echo "  Email: {$admin->email}\n";
    echo "  Mot de passe: secret123\n";
    echo "  Rôle: {$admin->role}\n";
    echo "  Entreprise: {$entreprise->name} (ID: {$entreprise->id})\n\n";
    
    // Lister les sites de l'entreprise
    $sites = $entreprise->sites;
    if ($sites->count() > 0) {
        echo "Sites disponibles pour cette entreprise:\n";
        foreach ($sites as $site) {
            echo "  - {$site->nom} (ID: {$site->id})\n";
        }
    } else {
        echo "⚠️  Aucun site configuré pour cette entreprise.\n";
        echo "   Vous pouvez en créer depuis l'interface admin.\n";
    }
    
    echo "\n✅ Vous pouvez maintenant vous connecter avec:\n";
    echo "   Email: laminekama@gmail.com\n";
    echo "   Mot de passe: secret123\n";
    
} catch (\Exception $e) {
    echo "❌ Erreur lors de la création: " . $e->getMessage() . "\n";
    exit(1);
}

