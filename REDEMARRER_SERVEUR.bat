@echo off
echo ========================================
echo   Demarrage du serveur Laravel
echo ========================================
echo.
echo Serveur accessible sur: http://0.0.0.0:8000
echo Pour acceder depuis votre telephone, utilisez votre IP locale
echo.
echo Pour trouver votre IP: ipconfig
echo.
echo Appuyez sur Ctrl+C pour arreter le serveur
echo ========================================
echo.

cd /d "%~dp0"
php artisan serve --host=0.0.0.0 --port=8000

pause

