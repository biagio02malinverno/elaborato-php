#!/usr/bin/env bash
# Avvia l'elaborato con Docker e apre il browser (macOS / Linux).
#   ./start.sh          -> avvia (o riavvia) tutto
#   ./start.sh reset    -> cancella il database e lo ricrea dai dati demo
set -euo pipefail
cd "$(dirname "$0")"

command -v docker >/dev/null || { echo "Docker non trovato: installa Docker Desktop (https://www.docker.com/products/docker-desktop/)"; exit 1; }
if ! docker info >/dev/null 2>&1; then
  [ "$(uname)" = "Darwin" ] && open -a Docker || true
  printf "Attendo che Docker sia pronto"
  for _ in $(seq 1 90); do docker info >/dev/null 2>&1 && break; printf "."; sleep 2; done; echo
  docker info >/dev/null 2>&1 || { echo "Docker non risponde: avvialo e riprova."; exit 1; }
fi

if [ "${1:-}" = "reset" ]; then echo "Cancello il database (verra' ricreato con i dati demo)..."; docker compose down -v; fi

echo "Avvio i container (la prima volta scarica le immagini: qualche minuto)..."
docker compose up -d --build

printf "Attendo il sito su http://localhost:8000"
for _ in $(seq 1 60); do curl -fs -o /dev/null http://localhost:8000/ && break; printf "."; sleep 2; done; echo
curl -fs -o /dev/null http://localhost:8000/ || { echo "Il sito non risponde. Log: docker compose logs web db"; exit 1; }

(command -v open >/dev/null && open http://localhost:8000) || (command -v xdg-open >/dev/null && xdg-open http://localhost:8000) || true
cat <<'MSG'

  Sito:        http://localhost:8000
  phpMyAdmin:  http://localhost:8081

  Account demo:  tecnico / tecnico         (amministratore)
                 mario.rossi / password    (dipendente)

  Per spegnere:  ./stop.sh
MSG
