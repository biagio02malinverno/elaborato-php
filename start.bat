@echo off
rem Doppio click per avviare. Da terminale: start.bat [reset]
powershell -NoProfile -ExecutionPolicy Bypass -File "%~dp0start.ps1" %*
pause
