@echo off
echo Starting Kingdom of Wonder MySQL database and phpMyAdmin...
cd /d "%~dp0"
docker compose up -d mysql phpmyadmin
echo.
echo MySQL is ready:
echo   Host:     localhost
echo   Port:     3307
echo   Database: cambodia_tourism
echo   User:     kingdom_user
echo   Password: kingdom_secret
echo   Root:     root_secret
echo.
echo phpMyAdmin: http://localhost:9000
echo   (connected to kingdom-mysql on the same Docker network)
pause