@echo off
echo Installation de Redis pour Windows...

echo.
echo 1. Téléchargement de Redis...
powershell -Command "Invoke-WebRequest -Uri 'https://github.com/microsoftarchive/redis/releases/download/win-3.0.504/Redis-x64-3.0.504.zip' -OutFile 'redis.zip'"

echo.
echo 2. Extraction...
powershell -Command "Expand-Archive -Path 'redis.zip' -DestinationPath 'C:\redis' -Force"

echo.
echo 3. Installation du service Redis...
cd C:\redis
redis-server.exe --service-install redis.windows.conf --loglevel verbose

echo.
echo 4. Démarrage du service...
redis-server.exe --service-start

echo.
echo Redis installé et démarré!
echo Port: 6379
echo.
pause