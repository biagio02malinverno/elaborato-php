# Avvia l'elaborato con Docker e apre il browser.
#   .\start.bat          -> avvia (o riavvia) tutto
#   .\start.bat reset    -> cancella il database e lo ricrea dai dati demo
param([string]$Modo = "")
$ErrorActionPreference = "Stop"
Set-Location $PSScriptRoot

if (-not (Get-Command docker -ErrorAction SilentlyContinue)) {
    Write-Host "Docker non trovato. Installa Docker Desktop: winget install Docker.DockerDesktop" -ForegroundColor Red
    exit 1
}

# Docker Desktop installato ma spento? Lo avvio e aspetto che sia pronto.
cmd /c "docker info >nul 2>nul"
if ($LASTEXITCODE -ne 0) {
    # Docker Desktop puo' essere installato per tutti (Program Files) o solo per l'utente (AppData)
    $dd = @("$env:ProgramFiles\Docker\Docker\Docker Desktop.exe",
            "$env:LOCALAPPDATA\Programs\DockerDesktop\Docker Desktop.exe") | Where-Object { Test-Path $_ } | Select-Object -First 1
    if ($dd) { Write-Host "Avvio Docker Desktop..." -ForegroundColor Cyan; Start-Process $dd }
    Write-Host -NoNewline "Attendo che Docker sia pronto"
    for ($i = 0; $i -lt 90; $i++) {
        Start-Sleep -Seconds 2; Write-Host -NoNewline "."
        cmd /c "docker info >nul 2>nul"
        if ($LASTEXITCODE -eq 0) { break }
    }
    Write-Host ""
    if ($LASTEXITCODE -ne 0) { Write-Host "Docker non risponde: aprilo a mano e riprova." -ForegroundColor Red; exit 1 }
}

if ($Modo -eq "reset") {
    Write-Host "Cancello il database (verra' ricreato con i dati demo)..." -ForegroundColor Yellow
    docker compose down -v
}

Write-Host "Avvio i container (la prima volta scarica le immagini: qualche minuto)..." -ForegroundColor Cyan
docker compose up -d --build
if ($LASTEXITCODE -ne 0) { exit 1 }

Write-Host -NoNewline "Attendo il sito su http://localhost:8000"
$ok = $false
for ($i = 0; $i -lt 60; $i++) {
    try { Invoke-WebRequest "http://localhost:8000/" -UseBasicParsing -TimeoutSec 2 | Out-Null; $ok = $true; break }
    catch { Start-Sleep -Seconds 2; Write-Host -NoNewline "." }
}
Write-Host ""
if (-not $ok) { Write-Host "Il sito non risponde. Log: docker compose logs web db" -ForegroundColor Red; exit 1 }

Start-Process "http://localhost:8000"
Write-Host ""
Write-Host "  Sito:        http://localhost:8000" -ForegroundColor Green
Write-Host "  phpMyAdmin:  http://localhost:8081" -ForegroundColor Green
Write-Host ""
Write-Host "  Account demo:  tecnico / tecnico         (amministratore)"
Write-Host "                 mario.rossi / password    (dipendente)"
Write-Host ""
Write-Host "  Per spegnere:  stop.bat"
