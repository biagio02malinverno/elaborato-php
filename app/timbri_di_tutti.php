<html>
    <head>
        <title>
            Elaborato Esame
        </title>
        <style>
            table {
                font-family: Arial, Helvetica, sans-serif;
                border-collapse: collapse;
                width: 100%;
                background-color: purple;
            }

            td,  th {
                border: 1px solid #ddd;
                padding: 8px;
                color: white;
            }
        </style>
        <link rel="stylesheet" href="che_stile/stile_table.css">
    </head>
    <body>
        <?php
        if (isset($_POST['timbrature'])) {
            $timbro = $_POST['timbrature'];
        } else {
            $timbro = 1;
        }
        $ora_entrata = "17:00:00";
        session_start();

        $user = $_SESSION["username"];
        include 'menu-navigazione.php';
        include 'connessione.php';
        ?>
        <div align="center">
            <form method="post" action="#">
                <select name='timbrature'>
                    <option value="1" selected>
                        Tutti
                    </option>
                    <option value="2">
                        In Orario
                    </option>
                    <option value="3">
                        In Ritardo
                    </option>

                </select>
                <input type="submit" value="INVIO">

                <?php
                switch ($timbro) {
                    case 1:
                        $comando_SQL_utente = "SELECT * FROM timbrocartellino";
                        $righe_estratte = mysqli_query($conn, $comando_SQL_utente);



                        if (mysqli_num_rows($righe_estratte) == 0) {
                            echo "Nessun utente presente nell'archivio<br>";
                        } else {
                            echo '<h1>Tutti</h1>';
                            echo "<table border='1' style='border-collapse'>\n";
                            echo "<header>\n";
                            echo "<th>Username</th>";
                            echo "<th>Ora Entrata</th>";
                            echo "<th>Data</th>";
                            echo "<th>Locazione</th>";
                            echo "</header>\n";
                            while ($timbro = mysqli_fetch_assoc($righe_estratte)) {
                                if ($timbro['oraEntrata'] > $ora_entrata) {
                                    echo "<tr style='background-color:red'>\n";
                                } else {
                                    echo "<tr style='background-color:green'>\n";
                                }

                                echo "<td> {$timbro['username']} </td>";
                                echo "<td> {$timbro['oraEntrata']} </td>";
                                echo "<td> {$timbro['dataC']} </td>";
                                if ($timbro['seSmartworking'] == "true") {
                                    $comando = "SELECT * FROM residenza where IdResidenza in (SELECT IdResidenza FROM utenti WHERE username='{$timbro['username']}')";
                                    $righe = mysqli_query($conn, $comando);
                                    $loc = mysqli_fetch_assoc($righe);
                                    echo "<td> {$loc['NCivico']} {$loc['Via']} {$loc['Paese']} {$loc['Provincia']} {$loc['Regione']} </td>";
                                } else {
                                    $comando = "SELECT * FROM locazione where IdLocazione in (SELECT IdLocazione FROM utenti WHERE username='{$timbro['username']}')";
                                    $righe = mysqli_query($conn, $comando);
                                    $loc = mysqli_fetch_assoc($righe);
                                    echo "<td> {$loc['locazione']}</td>";
                                }
                                echo '</tr>';
                            }
                            echo '</table>';
                        }

                        break;
                    case 2:
                        $comando_SQL_utente = "SELECT * FROM timbrocartellino";
                        $righe_estratte = mysqli_query($conn, $comando_SQL_utente);



                        if (mysqli_num_rows($righe_estratte) == 0) {
                            echo "Nessun utente presente nell'archivio<br>";
                        } else {
                            echo '<h1>Puntuali</h1>';
                            echo "<table border='1' style='border-collapse'>\n";
                            echo "<header>\n";
                            echo "<th>Username</th>";
                            echo "<th>Ora Entrata</th>";
                            echo "<th>Data</th>";
                            echo "<th>Locazione</th>";
                            echo "</header>\n";
                            while ($timbro = mysqli_fetch_assoc($righe_estratte)) {
                                if ($timbro['oraEntrata'] < $ora_entrata) {
                                    echo "<tr style='background-color:green'>\n";

                                    echo "<td> {$timbro['username']} </td>";
                                    echo "<td> {$timbro['oraEntrata']} </td>";
                                    echo "<td> {$timbro['dataC']} </td>";
                                    if ($timbro['seSmartworking'] == "true") {
                                        $comando = "SELECT * FROM residenza where IdResidenza in (SELECT IdResidenza FROM utenti WHERE username='{$timbro['username']}')";
                                        $righe = mysqli_query($conn, $comando);
                                        $loc = mysqli_fetch_assoc($righe);
                                        echo "<td> {$loc['NCivico']} {$loc['Via']} {$loc['Paese']} {$loc['Provincia']} {$loc['Regione']} </td>";
                                    } else {
                                        $comando = "SELECT * FROM locazione where IdLocazione in (SELECT IdLocazione FROM utenti WHERE username='{$timbro['username']}')";
                                        $righe = mysqli_query($conn, $comando);
                                        $loc = mysqli_fetch_assoc($righe);
                                        echo "<td> {$loc['locazione']}</td>";
                                    }
                                    echo '</tr>';
                                }
                            }
                            echo '</table>';
                        }
                        break;
                    case 3:
                        $comando_SQL_utente = "SELECT * FROM timbrocartellino";
                        $righe_estratte = mysqli_query($conn, $comando_SQL_utente);



                        if (mysqli_num_rows($righe_estratte) == 0) {
                            echo "Nessun utente presente nell'archivio<br>";
                        } else {
                            echo '<h1>Ritardi</h1>';
                            echo "<table border='1' style='border-collapse'>\n";
                            echo "<header>\n";
                            echo "<th>Username</th>";
                            echo "<th>Ora Entrata</th>";
                            echo "<th>Data</th>";
                            echo "<th>Locazione</th>";
                            echo "</header>\n";
                            while ($timbro = mysqli_fetch_assoc($righe_estratte)) {
                                if ($timbro['oraEntrata'] > $ora_entrata) {
                                    echo "<tr style='background-color:red'>\n";

                                    echo "<td> {$timbro['username']} </td>";
                                    echo "<td> {$timbro['oraEntrata']} </td>";
                                    echo "<td> {$timbro['dataC']} </td>";
                                    if ($timbro['seSmartworking'] == "true") {
                                        $comando = "SELECT * FROM residenza where IdResidenza in (SELECT IdResidenza FROM utenti WHERE username='{$timbro['username']}')";
                                        $righe = mysqli_query($conn, $comando);
                                        $loc = mysqli_fetch_assoc($righe);
                                        echo "<td> {$loc['NCivico']} {$loc['Via']} {$loc['Paese']} {$loc['Provincia']} {$loc['Regione']} </td>";
                                    } else {
                                        $comando = "SELECT * FROM locazione where IdLocazione in (SELECT IdLocazione FROM utenti WHERE username='{$timbro['username']}')";
                                        $righe = mysqli_query($conn, $comando);
                                        $loc = mysqli_fetch_assoc($righe);
                                        echo "<td> {$loc['locazione']}</td>";
                                    }
                                    echo '</tr>';
                                }
                            }
                            echo '</table>';
                        }
                        break;
                }
                ?>
            </form>
        </div>
         <?php include "foother.php";?>
    </body>
</html>


