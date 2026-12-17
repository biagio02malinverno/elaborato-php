# Elaborato di maturità – Cartellino presenze (PHP + MySQL)

Elaborato dell'esame di Stato 2021 (ITIS Torriani, Informatica): un'applicazione web per la
**timbratura delle presenze** dei dipendenti, con gestione dello smart working.

- **Dipendente**: login, profilo con foto (caricabile), timbratura d'ingresso (in sede o in smart working).
- **Amministratore** (`tecnico`): elenco del personale, inserimento ed eliminazione dei dipendenti,
  elenco di tutte le timbrature filtrabile per *puntuali* / *in ritardo*, con il luogo di lavoro
  (sede aziendale oppure indirizzo di residenza se in smart working).

Stack originale: XAMPP (Apache + PHP + MySQL/MariaDB), sviluppato con NetBeans.

## Avvio rapido (showcase)

Requisito: **Docker Desktop** (`winget install Docker.DockerDesktop` su Windows,
https://www.docker.com/products/docker-desktop/ su macOS).

```bash
# Windows: doppio click su start.bat (oppure da terminale)
.\start.bat

# macOS / Linux
./start.sh
```

Lo script avvia Docker Desktop se è spento, crea i container, aspetta che il sito risponda e apre il browser.

| Cosa | Indirizzo |
|---|---|
| Sito | http://localhost:8000 |
| phpMyAdmin (login automatico) | http://localhost:8081 |

| Account demo | Password | Ruolo |
|---|---|---|
| `tecnico` | `tecnico` | amministratore |
| `mario.rossi` | `password` | dipendente |
| `giulia.bianchi` | `password` | responsabile |
| `luca.verdi` | `password` | stagista |

Altri comandi:

```bash
stop.bat / ./stop.sh               # spegne tutto (i dati restano)
start.bat reset / ./start.sh reset # cancella il database e lo ricrea con i dati demo
docker compose logs -f web         # log di Apache/PHP
```

Da **VS Code**: apri la cartella, `Ctrl+Shift+B` = *Avvia elaborato*; da `Terminal → Run Task…`
ci sono anche *Ferma* e *Azzera database*. Il codice in `app/` è montato nel container:
modifichi un file, salvi e ricarichi la pagina.

## Struttura

```
app/                 codice originale dell'elaborato (montato in /var/www/html)
db/init.sql          schema del database "cartellino" + dati demo
docker/Dockerfile    PHP 7.4 + Apache + estensione mysqli
docker/php.ini       impostazioni come in XAMPP (output buffering, niente notice a schermo)
docker-compose.yml   web (8000) + MariaDB 10.11 + phpMyAdmin (8081)
```

Database: `catutenti`, `locazione`, `residenza`, `utenti`, `immagini`, `timbrocartellino`.
Lo schema originale non era nel progetto: è stato **ricostruito dalle query** dei file PHP.
Le password sono salvate con `sha1()`, come nel codice originale.

## Cosa è cambiato rispetto al 2021

Il codice è quello consegnato all'esame, tranne due file:
- `connessione.php` legge host/utente/password del DB dalle variabili d'ambiente (in Docker il DB si
  chiama `db`, non `localhost`); senza variabili usa i valori originali, quindi funziona ancora in XAMPP.
- `carica.php` salva le foto in `immagini/` invece di `immagini\` (il separatore `\` funziona solo su Windows).

A ogni push un workflow GitHub Actions (`.github/workflows/smoke-test.yml`) avvia il `docker compose`
e prova login, registrazione, timbratura, upload della foto ed eliminazione.

> ⚠️ È un progetto scolastico: le query sono costruite concatenando l'input dell'utente (vulnerabili
> a **SQL injection**) e `sha1` non è adatto alle password. Va bene per una demo in locale, non per la produzione.
> Rifarlo con `mysqli_prepare` e `password_hash` è un buon esercizio.
