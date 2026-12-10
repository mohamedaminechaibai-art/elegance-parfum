@echo off
rem Start the Laravel server with the SQLite driver enabled for this project only.
set PHP_INI_SCAN_DIR=%~dp0.php\conf.d
php artisan serve --host=127.0.0.1 --port=8000
