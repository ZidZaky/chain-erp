@echo off
ECHO Starting PostgreSQL container in INTERACTIVE mode...
ECHO.
ECHO Logs from the database will appear below.
ECHO == DO NOT CLOSE THIS WINDOW IF YOU ARE STILL WORKING ==
ECHO.
ECHO To stop the database, simply CLOSE this CMD window or press Ctrl+C.
ECHO.

:: Change directory to the script's location
cd /d "%~dp0"

:: Run docker-compose in the foreground
:: This will automatically "docker compose down" when closed
docker compose up