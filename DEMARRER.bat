@echo off
setlocal
cd /d "%~dp0"
where php >nul 2>&1
if errorlevel 1 set "PATH=C:\xampp\php;%PATH%"
php -r "exit(PHP_VERSION_ID >= 80200 && extension_loaded('pdo_sqlite') && extension_loaded('mbstring') && extension_loaded('fileinfo') && extension_loaded('openssl') ? 0 : 1);"
if errorlevel 1 (
 echo Verifiez PHP 8.2 ou plus et les extensions pdo_sqlite, mbstring, fileinfo et openssl dans php.ini
 pause
 exit /b 1
)
if not exist .env copy .env.example .env >nul
findstr /B "APP_KEY=base64:" .env >nul
if errorlevel 1 (
 php artisan key:generate || goto erreur
)
if not exist database\database.sqlite type nul >database\database.sqlite
for %%F in (database\database.sqlite) do set "DBSIZE=%%~zF"
if "%DBSIZE%"=="0" (
 php artisan migrate --seed || goto erreur
) else (
 php artisan migrate || goto erreur
)
echo Ouvrez http://127.0.0.1:8000 et gardez cette fenetre ouverte.
php artisan serve --host=127.0.0.1 --port=8000
goto :eof
:erreur
echo Echec du lancement. Consultez le message ci-dessus.
pause
