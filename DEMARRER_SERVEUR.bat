@echo off
echo ========================================
echo   Demarrage du serveur Laravel
echo   Pour telephones physiques
echo ========================================
echo.
echo IMPORTANT: Ce serveur doit etre accessible depuis votre telephone
echo Assurez-vous que votre telephone est sur le meme reseau WiFi
echo.
php artisan serve --host=0.0.0.0 --port=8000
pause

