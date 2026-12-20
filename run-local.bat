@echo off
rem Starts the portal at http://127.0.0.1:8000 (close this window to stop it)
cd /d "%~dp0public"
php -d extension=pdo_sqlite -S 127.0.0.1:8000 ..\vendor\laravel\framework\src\Illuminate\Foundation\resources\server.php
