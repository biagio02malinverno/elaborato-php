<?php
// In Docker i parametri arrivano dalle variabili d'ambiente (docker-compose.yml);
// senza Docker (es. XAMPP) restano i valori originali: localhost, root, nessuna password.
$conn = mysqli_connect(
    getenv("DB_HOST") ?: "localhost",
    getenv("DB_USER") ?: "root",
    getenv("DB_PASS") ?: "",
    getenv("DB_NAME") ?: "cartellino"
)
or 
die(mysqli_connect_error());
