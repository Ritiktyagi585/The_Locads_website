@echo off
cd /d "%~dp0"
echo The Locads local server is running at:
echo http://127.0.0.1:8090
echo.
echo Keep this window open while using the website.
echo Press Ctrl+C to stop the server.
echo.
php -S 127.0.0.1:8090 -t public server.php
