<html>
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Elaborato Esame</title>
       <!-- <link rel="stylesheet" href="che_stile/default.css">-->
        <script>
            function form_control() {

                if (confirm("Sei Sicuro di Procedere con l'Operazione")) {
                    document.getElementById("form_EA").submit();
                }

            }
        </script>
        <link rel="stylesheet" href="che_stile/stile_table.css">
    </head>
    <body>

        <?php
        session_start();
        $_SESSION['Log']="";
        $user = $_SESSION["username"];
        include 'menu-navigazione.php';
        include 'connessione.php';
        
        ?>
        <div>
            <?php
            $comando_SQL = "SELECT * FROM immagini where username='$user'";
            $righe_estratte = mysqli_query($conn, $comando_SQL);

                $righe = mysqli_fetch_assoc($righe_estratte);
                $img = $righe['immagine'];
            echo "<img src='$img' width='300' height='255'>";
            ?>
            <form enctype="multipart/form-data" action="carica.php" method="post" >
                <input type="hidden" name="max_size" value="3000">
                <input type="file" name="userfile">
                <input type="submit" value="CARICA" name="CARICA">
            </form>
        </div>
        <div>
            <?php
            $comando_SQL = "SELECT * FROM utenti WHERE username='$user'";
            $righe_estratte = mysqli_query($conn, $comando_SQL);
            $utente = mysqli_fetch_assoc($righe_estratte);

            echo "<table border='1' style='border-collapse'>";
            echo "<tr>";
            echo '<td><b>cognome</b></td>';
            echo "<td> {$utente['cognome']} </td>";
            echo '</tr><tr>';
            echo '<td><b>nome</b></td>';
            echo "<td> {$utente['nome']} </td>";
            echo '</tr><tr>';
            echo '<td><b>data</b></td>';
            echo "<td> {$utente['dataNascita']} </td>";
            echo '</tr><tr>';
            echo '<td><b>mail</b></td>';
            echo "<td> {$utente['mail']} </td>";
            echo '</tr><tr>';
            echo '<td><b>residenza</b></td>';
            $cerca_residenza_SQL = "select * from residenza where IdResidenza='{$utente['IdResidenza']}'";
            $righe_estratte_comuni = mysqli_query($conn, $cerca_residenza_SQL);
            $residenza = mysqli_fetch_assoc($righe_estratte_comuni);
            echo "<td>{$residenza['NCivico']} {$residenza['Via']} {$residenza['Paese']} {$residenza['Provincia']} {$residenza['Regione']}</td>\n";
            echo "</tr>";
            echo '<td><b>locazione</b></td>';
            $cerca_loc_SQL = "select * from locazione where IdLocazione='{$utente['IdLocazione']}'";
            $righe_estratte_loc = mysqli_query($conn, $cerca_loc_SQL);
            $loc = mysqli_fetch_assoc($righe_estratte_loc);
            echo "<td>{$loc['locazione']}</td>\n";
            echo "</tr>";
            echo '<td><b>categoria</b></td>';
            $cerca_cat_SQL = "select * from catutenti where IdCategoria='{$utente['IdCategoria']}'";
            $righe_estratte_cat = mysqli_query($conn, $cerca_cat_SQL);
            $cat = mysqli_fetch_assoc($righe_estratte_cat);
            echo "<td>{$cat['TipoUtente']}</td>\n";
            echo "</tr>";
            $elimina = "elimina.php?username={$utente['username']}";
            $aggiorna = "aggiorna.php?username={$utente['username']}";
            echo '<table>';
            echo "<form action='$aggiorna' id='form_EA'>";
            echo "<input id='aggiorna' type='button' value='aggiorna' onclick='form_control()'>";
            echo '</form>';
            ?>
        </div>
        <?php include "foother.php";?>
    </body>
</html>

<?php mysqli_close($conn); ?>