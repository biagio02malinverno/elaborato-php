<?php
    session_start();
    include 'connessione.php';
    
    $username=$_POST['username'];
    echo $username;
    $comando_SQL="DELETE FROM utenti WHERE username='$username'";
    
    if(mysqli_query($conn, $comando_SQL)){
        $_SESSION['Log']="L'Utente $username è stato eliminato";
        header('Location: personale.php');
        
    }else{
        echo "<br><h1>ERRORE NELLA ELIMINAZIONE DELL UTENTE</h1><br>";
        echo "<br><h1>Descrizione errore:". mysqli_connect_error()."</h1><br>";
        echo "<br><h1>Codice errore:". mysqli_connect_errno()."</h1><br>";
        echo "<br><a href='personale.php'>RITORNO A UTENTE</a><br>";
    }
    
        mysqli_close($conn);