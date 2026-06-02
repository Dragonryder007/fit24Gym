@echo off
cd /d "%~dp0"
echo Starting FIT24 PHP Server...
echo Open: http://localhost:8080/
echo Press Ctrl+C to stop
echo.
php -S localhost:8080 router.php
