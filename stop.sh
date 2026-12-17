#!/usr/bin/env bash
# Spegne i container (i dati del database restano). Per azzerare il DB: ./start.sh reset
cd "$(dirname "$0")" && docker compose down
