<?php
/**
 * Script pour vérifier et corriger les QR codes dans la base de données
 * Usage: php verifier_qr_codes.php
 */

require __DIR__ . '/vendor/autoload.php';

$app = require_once __DIR__ . '/bootstrap/app.php';
$app->make(\Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use App\Models\Site;
use Illuminate\Support\Str;

echo "=== Vérification des QR codes ===\n\n";

$sites = Site::all();

if ($sites->isEmpty()) {
    echo "❌ Aucun site trouvé.\n";
    exit(1);
}

$datePattern = '/\d{4}-\d{2}-\d{2}/';
$corriges = 0;

foreach ($sites as $site) {
    echo "Site ID {$site->id}: {$site->nom}\n";
    echo "  QR Code actuel: " . ($site->qr_code_path ?? 'NULL') . "\n";
    
    // Vérifier si le QR code ressemble à une date
    if ($site->qr_code_path && preg_match($datePattern, $site->qr_code_path)) {
        echo "  ⚠️  PROBLÈME: Le QR code ressemble à une date !\n";
        echo "  🔧 Génération d'un nouveau QR code...\n";
        
        // Générer un nouveau QR code aléatoire
        $nouveauCode = Str::random(32);
        $site->qr_code_path = $nouveauCode;
        $site->save();
        
        echo "  ✅ Nouveau QR Code: {$nouveauCode}\n";
        $corriges++;
    } else if (empty($site->qr_code_path)) {
        echo "  ⚠️  PROBLÈME: Pas de QR code !\n";
        echo "  🔧 Génération d'un nouveau QR code...\n";
        
        // Générer un nouveau QR code aléatoire
        $nouveauCode = Str::random(32);
        $site->qr_code_path = $nouveauCode;
        $site->save();
        
        echo "  ✅ Nouveau QR Code: {$nouveauCode}\n";
        $corriges++;
    } else {
        echo "  ✅ QR Code valide\n";
    }
    
    echo "\n";
}

echo "=== Résumé ===\n";
echo "Total de sites: " . $sites->count() . "\n";
echo "QR codes corrigés: {$corriges}\n";

if ($corriges > 0) {
    echo "\n✅ Les QR codes ont été corrigés. Rechargez l'application pour voir les nouveaux codes.\n";
} else {
    echo "\n✅ Tous les QR codes sont valides.\n";
}

