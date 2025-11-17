<?php
/**
 * Script pour réinitialiser le mot de passe d'un employé
 * Usage: php reset_password_employe.php
 */

require __DIR__ . '/vendor/autoload.php';

$app = require_once __DIR__ . '/bootstrap/app.php';
$app->make(\Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use App\Models\User;
use Illuminate\Support\Facades\Hash;

echo "=== Réinitialisation du mot de passe ===\n\n";

// Liste des employés
$employees = User::where('role', 'employee')->get();

if ($employees->isEmpty()) {
    echo "❌ Aucun employé trouvé.\n";
    exit(1);
}

echo "Employés disponibles:\n";
foreach ($employees as $index => $employee) {
    echo "  " . ($index + 1) . ". {$employee->name} ({$employee->email})\n";
}

echo "\nEntrez le numéro de l'employé (1-" . $employees->count() . "): ";
$handle = fopen("php://stdin", "r");
$line = fgets($handle);
$choice = (int)trim($line);
fclose($handle);

if ($choice < 1 || $choice > $employees->count()) {
    echo "❌ Choix invalide.\n";
    exit(1);
}

$employee = $employees[$choice - 1];

echo "\nNouveau mot de passe (ou appuyez sur Entrée pour 'password123'): ";
$handle = fopen("php://stdin", "r");
$line = fgets($handle);
$newPassword = trim($line);
fclose($handle);

if (empty($newPassword)) {
    $newPassword = 'password123';
}

$employee->password = Hash::make($newPassword);
$employee->save();

echo "\n✅ Mot de passe réinitialisé pour {$employee->name}\n";
echo "   Email: {$employee->email}\n";
echo "   Nouveau mot de passe: {$newPassword}\n";
echo "\n💡 Vous pouvez maintenant vous connecter avec ces identifiants.\n";

