<html>
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Elaborato Esame</title>
        <script>
            function form_control(i) {

                if (confirm("Sei Sicuro di Procedere con l'Eliminazione dell'utente")) {
                    document.getElementById(i).submit();
                }

            }
        </script>
        <link rel="stylesheet" href="che_stile/stile_table.css">
    </head>
    <body>
        <?php
        session_start();
        $username = $_SESSION['username'];
        include 'connessione.php';
        include 'menu-navigazione.php';


        $comando_SQL_utente = "SELECT * FROM utenti ORDER BY cognome";
        $righe_estratte = mysqli_query($conn, $comando_SQL_utente);
        $i=0;


        if (mysqli_num_rows($righe_estratte) == 0) {
            echo "Nessun utente presente nell'archivio<br>";
        } else {
            echo "<table border='1' style='border-collapse'>\n";
            echo "<header>\n";
            echo "<th>Foto</th>";
            echo "<th>Cognome</th>";
            echo "<th>Nome</th>";
            echo "<th>Data Di Nascita</th>";
            echo "<th>Indirizzo Mail</th>";
            echo "<th>Livello Personale</th>";
            echo "<th>Elimina</th>";
            echo "</header>\n";
            while ($utente = mysqli_fetch_assoc($righe_estratte)) {
                if ($utente['username'] !== "tecnico") {
                    echo "<tr>\n";

                    $cerca_img_SQL = "select immagine from immagini where username='{$utente['username']}'";
                    $righe_estratte_img = mysqli_query($conn, $cerca_img_SQL);
                    $img = mysqli_fetch_assoc($righe_estratte_img);
                    echo "<td> <img src='{$img['immagine']}' width='40' height='30'></td>";

                    echo "<td> {$utente['cognome']} </td>";
                    echo "<td> {$utente['nome']} </td>";
                    echo "<td> {$utente['dataNascita']} </td>";
                    echo "<td> {$utente['mail']} </td>";

                    $cerca_comune_SQL = "select TipoUtente from catutenti where IdCategoria='{$utente['IdCategoria']}'";
                    $righe_estratte_comuni = mysqli_query($conn, $cerca_comune_SQL);
                    $cat = mysqli_fetch_assoc($righe_estratte_comuni);
                    echo "<td>{$cat['TipoUtente']} </td>\n";
                    $elimina = "elimina.php";
                    echo "<td><form action='$elimina' method='post' id='$i'>"
                            . "<input type='hidden' value='{$utente['username']}' name='username'>"
                    . "<input id='aggiorna' type='button' value='ELIMINA' onclick='form_control($i)'>"
                    . "</form></td>";
                    echo "</tr>\n";
                    $i++;
                }
            }

            echo "</table>\n";
        }

        echo "<h3>{$_SESSION['Log']}</h3>";

        mysqli_close($conn);
        ?>
         <?php include "foother.php";?>
    </body>
</html>