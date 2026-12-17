<?php

include 'connessione.php';
    
session_start();
$username=$_SESSION['username'];
    

    $psw=$_POST["password"];
    $mail=$_POST["mail"];
    $NCivico=$_POST["NCivico"];
    $Via=$_POST["Via"];
    $Paese=$_POST["Paese"];
    $Provincia=$_POST["Provincia"];
    $Regione=$_POST["Regione"];
    
    $PSW=  sha1($psw);
    
    
    $comando_SQL_utenti = "UPDATE utenti SET mail='$mail',psw='$PSW'"
            . "WHERE username='$username'";
    
    $query="SELECT * FROM utenti WHERE username='$username'";
    $righe_estratte = mysqli_query($conn, $query);
    $user = mysqli_fetch_assoc($righe_estratte);
    //var_dump($user);
    echo '<br>'.$IdResidenza;
    $comando_SQL_residenza ="UPDATE residenza SET NCivico=$NCivico,Provincia='$Provincia',Via='$Via',Regione='$Regione',Paese='$Paese'"
            . "WHERE IdResidenza=$IdResidenza";
    
    
    if(mysqli_query($conn, $comando_SQL_utenti)){
        echo '<br><h1>AGGIORNAMENTO AVVENUTO CON SUCCESSO</h1><br>';
        echo "<br><a href='index.php'>RITORNO AGLI UTENTI</a><br>";
        if(mysqli_query($conn, $comando_SQL_residenza)){
        echo '<br><h1>AGGIORNAMENTO AVVENUTO CON SUCCESSO</h1><br>';
        echo "<br><a href='index.php'>RITORNO AGLI UTENTI</a><br>";
    }else{
        echo "<br><h1>ERRORE NELL\' AGGIORNAMENTO DELL UTENTE <$cognome - $nome></h1><br>";
        echo "<br><h1>Descrizione errore:". mysqli_connect_error()."</h1><br>";
        echo "<br><h1>Codice errore:". mysqli_connect_errno()."</h1><br>";
        echo "<br><a href='index.php'>RITORNO AGLI UTENTI</a><br>";
    }
    }
    mysqli_close($conn);
    
   header("Location:utente.php");