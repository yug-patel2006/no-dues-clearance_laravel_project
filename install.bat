@echo off
cd /d "%~dp0"
echo ==========================================
echo   NO-DUES CLEARANCE - FIRST TIME INSTALL
echo ==========================================
where php >nul 2>nul || (echo PHP not found. Install PHP 8.1+ and add it to PATH.& pause& exit /b 1)
where composer >nul 2>nul || (echo Composer not found. Install Composer and add it to PATH.& pause& exit /b 1)
if not exist .env copy .env.example .env
if not exist database\database.sqlite type nul > database\database.sqlite
echo Installing Laravel packages. This needs internet on first run...
composer install
if errorlevel 1 (echo Composer install failed.& pause& exit /b 1)
php artisan key:generate
php artisan optimize:clear
php artisan migrate:fresh --seed
if errorlevel 1 (echo Database setup failed. Check PHP SQLite extension.& pause& exit /b 1)
echo.
echo Installation complete! Run start.bat to open the project.
pause
