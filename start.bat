@echo off
cd /d "%~dp0"
if not exist .env (echo Please run install.bat first.& pause& exit /b 1)
if not exist vendor (echo Laravel packages missing. Please run install.bat first.& pause& exit /b 1)
php artisan serve
