@echo off
setlocal
cd /d "%~dp0"
where php >nul 2>nul || goto no_php
if not exist ".env" copy ".env.example" ".env" >nul
if not exist "vendor\autoload.php" (
    where composer >nul 2>nul || goto no_composer
    call composer install
    if errorlevel 1 goto failed
)
findstr /x /c:"APP_KEY=" ".env" >nul
if not errorlevel 1 (
    php artisan key:generate
    if errorlevel 1 goto failed
)
php artisan config:clear
if errorlevel 1 goto failed
echo Open http://127.0.0.1:8101 in your browser.
php artisan serve --host=127.0.0.1 --port=8101
if errorlevel 1 goto failed
exit /b 0
:no_php
echo PHP is not in PATH. Run this file in the OSPanel terminal with PHP 8.3+.
goto failed
:no_composer
echo Composer is not in PATH. Open the OSPanel terminal or install Composer 2.
:failed
echo Startup failed. Check the error above.
pause
exit /b 1
