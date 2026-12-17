@echo off
rem Spegne i container (i dati del database restano). Per azzerare il DB: start.bat reset
cd /d "%~dp0"
docker compose down
pause
