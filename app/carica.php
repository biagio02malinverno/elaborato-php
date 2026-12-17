<?php

include 'connessione.php';
session_start();
$username = $_SESSION['username'];
$path = 'immagini/'; // era 'immagini\\' (solo Windows): '/' funziona sia su Windows che su Linux/Docker
$us_tpm = $_FILES['userfile']['tmp_name'];
$us_name = $_FILES['userfile']['name'];

$query = "SELECT *FROM immagini WHERE username='$username'";
$estratto = mysqli_query($conn, $query);

//var_dump($us);

if (move_uploaded_file($us_tpm, $path . $us_name)) {
    $ins = "UPDATE immagini  SET immagine='$path$us_name' where username='$username'";
    $result = mysqli_query($conn, $ins);
    if ($result == FALSE)
        die("La seguente query è sbagliata: $ins");
    header("Location: utente.php");
}else {
    echo "Upload non Riuscito";
    header("Location: utente.php");
}

mysqli_close($conn);
