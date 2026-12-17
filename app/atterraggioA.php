<?php

include 'connessione.php';

var_dump($_POST);

$usernameP = $_POST['username'];
$pswP = $_POST['psw'];
$PSW = sha1($pswP);
echo $PSW;

$query = "SELECT * FROM utenti WHERE username='$usernameP'";
$riga = mysqli_query($conn, $query);
$riga_estratta = mysqli_fetch_assoc($riga);
extract($riga_estratta);

if ($psw === $PSW) {
    $univoco = $riga_estratta['username'];
    session_start();
    $_SESSION['Log']="";
    $_SESSION["username"] = $riga_estratta['username'];
    header("Location: utente.php");
} else {
    header("Location: index.php");
}

mysqli_close($conn);