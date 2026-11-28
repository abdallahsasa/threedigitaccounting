@echo off
title Three Digit Software - Licensing Portal (Laravel)
cd /d "%~dp0"
if not exist vendor (
    echo Installing Composer dependencies for the first time...
    call composer install --no-interaction
)
call php artisan migrate --force
start http://127.0.0.1:8001
php artisan serve --port=8001
pause
