<html>
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1"><title>Elaborato Esame</title></head>
    <body>


        <?php
        session_start();


        $username = $_POST['username'];
        include 'connessione.php';

        $cognome = $_POST["cognome"];
        $nome = $_POST["nome"];
        $psw = $_POST["psw"];
        $dataN = $_POST["dataN"];
        $mail = $_POST["mail"];
        $username = $_POST["username"];
        $IdLocazione = $_POST["IdLocazione"];
        $IdCategoria = $_POST["IdCategoria"];

        $NCivico = $_POST["Ncivico"];
        $Paese = $_POST["Paese"];
        $Via = $_POST["Via"];
        $Provincia = $_POST["Provincia"];
        $Regione = $_POST["Regione"];

        $path = "immagini\\";
        $user = "user_12345.jpg";

        $queri = "select IdResidenza from residenza where NCivico='$NCivico' && Paese='$Paese'"
                . " && Via='$Via' && Provincia='$Provincia' && Regione='$Regione'";
        $result = mysqli_query($conn, $queri);
        if ($Id = mysqli_fetch_assoc($result)) {
            extract($Id);
            //echo "<p>$IdResidenza<p>";
            $PSW = sha1($psw);

            $comando_SQL = "INSERT INTO utenti(username,nome,cognome,dataNascita,mail,psw,IdResidenza,IdCategoria,IdLocazione)"
                    . "values('$username','$nome','$cognome','$dataN','$mail','$PSW','$IdResidenza','$IdCategoria','$IdLocazione')";
            if (mysqli_query($conn, $comando_SQL)) {
                echo '<br><h1>REGISTRAZIONE AVVENUTA CON SUCCESSO</h1><br>';
                header('LOcation:index.php');
            } else {
                echo "<br><h1>ERRORE NELLA REGISTRAZIONE DELLA RESIDENZA DELL'UTENTE UTENTE $cognome - $nome</h1><br>";
                echo "<br><h1>Descrizione errore:" . mysqli_connect_error() . "</h1><br>";
                echo "<br><h1>Codice errore:" . mysqli_connect_errno() . "</h1><br>";
                echo "<br><a href='index.php'>ACCESSO</a><br>";
            }
            $ins = "INSERT INTO immagini(immagine,username)  VALUES ('$path\\$user','$username')";
            $result = mysqli_query($conn, $ins);
        } else {
            $comando_SQL = "INSERT INTO residenza (NCivico,Paese,Via,Provincia,Regione)"
                    . "values('$NCivico','$Paese','$Via','$Provincia','$Regione')";


            if (mysqli_query($conn, $comando_SQL)) {
                echo '<br><h1>REGISTRAZIONE AVVENUTA CON SUCCESSO</h1><br>';
                echo "<br><a href='index.php'>ACCESSO</a><br>";
            } else {
                echo "<br><h1>ERRORE NELLA REGISTRAZIONE DELLA RESIDENZA DELL' UTENTE e della RESIDENZA <$cognome - $nome></h1><br>";
                echo "<br><h1>Descrizione errore:" . mysqli_connect_error() . "</h1><br>";
                echo "<br><h1>Codice errore:" . mysqli_connect_errno() . "</h1><br>";
                echo "<br><a href='index.php'>ACCESSO</a><br>";
            }


            $queri = "select IdResidenza from residenza where NCivico='$NCivico' && Paese='$Paese'"
                    . " && Via='$Via' && Provincia='$Provincia' && Regione='$Regione'";
            $result = mysqli_query($conn, $queri);
            $Id = mysqli_fetch_assoc($result);
            extract($Id);

            $PSW = sha1($psw);

            $comando_SQL = "INSERT INTO utenti(username,nome,cognome,dataNascita,mail,psw,IdResidenza,IdCategoria,IdLocazione)"
                    . "values('$username','$nome','$cognome','$dataN','$mail','$PSW','$IdResidenza','$IdCategoria','$IdLocazione')";
            if (mysqli_query($conn, $comando_SQL)) {
                echo '<br><h1>REGISTRAZIONE AVVENUTA CON SUCCESSO</h1><br>';
                header('LOcation:index.php');
            } else {
                echo "<br><h1>ERRORE NELLA REGISTRAZIONE DELL\' UTENTE <$cognome - $nome></h1><br>";
                echo "<br><h1>Descrizione errore:" . mysqli_connect_error() . "</h1><br>";
                echo "<br><h1>Codice errore:" . mysqli_connect_errno() . "</h1><br>";
                echo "<br><a href='index.php'>ACCESSO</a><br>";
            }

            $ins = "INSERT INTO immagini (immagine,username) VALUES ('$path\\$user','$username')";
            $result = mysqli_query($conn, $ins);
        }
        mysqli_close($conn);
        ?>
    </body>
</html>

