<?php
/**
 * Script pour créer un employé de test
 * Usage: php creer_employe_test.php
 */

require __DIR__ . '/vendor/autoload.php';

$app = require_once __DIR__ . '/bootstrap/app.php';
$app->make(\Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use App\Models\User;
use App\Models\Entreprise;
use Illuminate\Support\Facades\Hash;

echo "=== Création d'un employé de test ===\n\n";

// Récupérer la première entreprise
$entreprise = Entreprise::first();

if (!$entreprise) {
    echo "❌ Aucune entreprise trouvée. Créez d'abord une entreprise.\n";
    exit(1);
}

// Vérifier si l'employé existe déjà
$existing = User::where('email', 'test@test.com')->first();

if ($existing) {
    echo "⚠️  L'employé test existe déjà (ID: {$existing->id})\n";
    echo "   Réinitialisation du mot de passe...\n";
    $existing->password = Hash::make('test123');
    $existing->save();
    $user = $existing;
} else {
    $user = User::create([
        'name' => 'Test Employé',
        'email' => 'test@test.com',
        'phone' => '0600000000',
        'password' => Hash::make('test123'),
        'role' => 'employee',
        'entreprise_id' => $entreprise->id,
    ]);
    echo "✅ Employé créé avec succès!\n";
}

echo "\n=== Identifiants de connexion ===\n";
echo "Email: test@test.com\n";
echo "Mot de passe: test123\n";
echo "Entreprise: {$entreprise->name}\n";
echo "\n💡 Vous pouvez maintenant vous connecter avec ces identifiants.\n";

