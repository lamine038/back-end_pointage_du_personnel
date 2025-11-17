# Script PowerShell pour autoriser le port 8000 dans le firewall Windows
# Exécutez ce script en tant qu'administrateur

Write-Host "========================================" -ForegroundColor Cyan
Write-Host "  Autorisation du port 8000" -ForegroundColor Cyan
Write-Host "  dans le Firewall Windows" -ForegroundColor Cyan
Write-Host "========================================" -ForegroundColor Cyan
Write-Host ""

# Vérifier si le script est exécuté en tant qu'administrateur
$isAdmin = ([Security.Principal.WindowsPrincipal] [Security.Principal.WindowsIdentity]::GetCurrent()).IsInRole([Security.Principal.WindowsBuiltInRole]::Administrator)

if (-not $isAdmin) {
    Write-Host "❌ Ce script doit être exécuté en tant qu'administrateur!" -ForegroundColor Red
    Write-Host ""
    Write-Host "Pour exécuter en tant qu'administrateur:" -ForegroundColor Yellow
    Write-Host "1. Clic droit sur PowerShell" -ForegroundColor Yellow
    Write-Host "2. Sélectionnez 'Exécuter en tant qu'administrateur'" -ForegroundColor Yellow
    Write-Host "3. Naviguez vers ce dossier et exécutez le script" -ForegroundColor Yellow
    Write-Host ""
    pause
    exit 1
}

# Vérifier si la règle existe déjà
$existingRule = Get-NetFirewallRule -DisplayName "Laravel Port 8000" -ErrorAction SilentlyContinue

if ($existingRule) {
    Write-Host "⚠️  La règle 'Laravel Port 8000' existe déjà." -ForegroundColor Yellow
    Write-Host ""
    $response = Read-Host "Voulez-vous la supprimer et la recréer? (O/N)"
    if ($response -eq "O" -or $response -eq "o") {
        Remove-NetFirewallRule -DisplayName "Laravel Port 8000"
        Write-Host "✅ Règle existante supprimée." -ForegroundColor Green
        Write-Host ""
    } else {
        Write-Host "✅ Utilisation de la règle existante." -ForegroundColor Green
        Write-Host ""
        pause
        exit 0
    }
}

# Créer la règle
Write-Host "Création de la règle firewall..." -ForegroundColor Yellow

try {
    New-NetFirewallRule -DisplayName "Laravel Port 8000" `
        -Direction Inbound `
        -LocalPort 8000 `
        -Protocol TCP `
        -Action Allow `
        -Description "Autorise les connexions au serveur Laravel sur le port 8000" `
        -Profile Domain,Private,Public

    Write-Host "✅ Règle créée avec succès!" -ForegroundColor Green
    Write-Host ""
    
    # Vérifier la règle
    $rule = Get-NetFirewallRule -DisplayName "Laravel Port 8000"
    Write-Host "Détails de la règle:" -ForegroundColor Cyan
    Write-Host "  Nom: $($rule.DisplayName)" -ForegroundColor White
    Write-Host "  Direction: $($rule.Direction)" -ForegroundColor White
    Write-Host "  Action: $($rule.Action)" -ForegroundColor White
    Write-Host "  Statut: $($rule.Enabled)" -ForegroundColor White
    Write-Host ""
    
    Write-Host "✅ Le port 8000 est maintenant autorisé dans le firewall!" -ForegroundColor Green
    Write-Host ""
    Write-Host "💡 Vous pouvez maintenant démarrer le serveur Laravel:" -ForegroundColor Yellow
    Write-Host "   php artisan serve --host=0.0.0.0 --port=8000" -ForegroundColor White
    Write-Host ""
    
} catch {
    Write-Host "❌ Erreur lors de la création de la règle: $_" -ForegroundColor Red
    Write-Host ""
}

pause

