@echo off
echo Installation des améliorations de l'e-boutique...

echo.
echo 1. Mise à jour de l'autoloader...
composer dump-autoload

echo.
echo 2. Exécution des migrations...
php artisan migrate

echo.
echo 3. Nettoyage du cache...
php artisan cache:clear
php artisan config:clear
php artisan view:clear

echo.
echo 4. Création du lien symbolique pour le stockage...
php artisan storage:link

echo.
echo 5. Installation des dépendances NPM...
npm install

echo.
echo 6. Compilation des assets...
npm run build

echo.
echo Installation terminée avec succès!
echo.
echo Nouvelles fonctionnalités ajoutées:
echo - Système de cache Redis pour les performances
echo - Wishlist pour les utilisateurs
echo - Notifications en temps réel
echo - Optimisations SEO
echo - Validation renforcée
echo - Rate limiting pour la sécurité
echo.
pause