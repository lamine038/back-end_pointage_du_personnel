<?php
/**
 * Script pour vérifier les employés dans la base de données
 * Usage: php verifier_employes.php
 */

require __DIR__ . '/vendor/autoload.php';

$app = require_once __DIR__ . '/bootstrap/app.php';
$app->make(\Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use App\Models\User;

echo "=== Vérification des utilisateurs ===\n\n";

$users = User::all();

if ($users->isEmpty()) {
    echo "❌ Aucun utilisateur trouvé dans la base de données.\n";
    exit(1);
}

echo "Total utilisateurs: " . $users->count() . "\n\n";

// Grouper par rôle
$parRole = [
    'admin' => [],
    'manager' => [],
    'employee' => [],
];

foreach ($users as $user) {
    $parRole[$user->role][] = $user;
}

echo "📊 Répartition par rôle:\n";
echo "  - Admins: " . count($parRole['admin']) . "\n";
echo "  - Managers: " . count($parRole['manager']) . "\n";
echo "  - Employés: " . count($parRole['employee']) . "\n\n";

if (count($parRole['employee']) == 0) {
    echo "⚠️  Aucun employé trouvé!\n";
    echo "   Vous devez créer des employés pour pouvoir vous connecter.\n\n";
}

echo "=== Liste des employés ===\n";
if (count($parRole['employee']) > 0) {
    foreach ($parRole['employee'] as $employee) {
        echo "\n👤 ID: {$employee->id} | Nom: {$employee->name}\n";
        echo "   Email: " . ($employee->email ?? 'N/A') . "\n";
        echo "   Téléphone: " . ($employee->phone ?? 'N/A') . "\n";
        echo "   Entreprise ID: " . ($employee->entreprise_id ?? 'N/A') . "\n";
        echo "   Rôle: {$employee->role}\n";
    }
} else {
    echo "Aucun employé.\n";
}

echo "\n=== Liste des managers ===\n";
if (count($parRole['manager']) > 0) {
    foreach ($parRole['manager'] as $manager) {
        echo "\n👔 ID: {$manager->id} | Nom: {$manager->name}\n";
        echo "   Email: " . ($manager->email ?? 'N/A') . "\n";
        echo "   Téléphone: " . ($manager->phone ?? 'N/A') . "\n";
        echo "   Entreprise ID: " . ($manager->entreprise_id ?? 'N/A') . "\n";
        echo "   Rôle: {$manager->role}\n";
    }
} else {
    echo "Aucun manager.\n";
}

echo "\n=== Liste des admins ===\n";
if (count($parRole['admin']) > 0) {
    foreach ($parRole['admin'] as $admin) {
        echo "\n👑 ID: {$admin->id} | Nom: {$admin->name}\n";
        echo "   Email: " . ($admin->email ?? 'N/A') . "\n";
        echo "   Téléphone: " . ($admin->phone ?? 'N/A') . "\n";
        echo "   Entreprise ID: " . ($admin->entreprise_id ?? 'N/A') . "\n";
        echo "   Rôle: {$admin->role}\n";
    }
} else {
    echo "Aucun admin.\n";
}

echo "\n✅ Vérification terminée.\n";

