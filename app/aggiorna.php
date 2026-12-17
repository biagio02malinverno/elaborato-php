<html>
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Elaborato Esame</title>
        <script>

            function form_control() {

               
                var password = document.getElementById("password").value;
                var password2 = document.getElementById("password2").value;
                var mail = document.getElementById("mail").value;
                var Nc = document.getElementById("Ncivico").value;
                var paese = document.getElementById("Paese").value;
                var Provincia = document.getElementById("Provincia").value;
                var Regione = document.getElementById("Regione").value;
                

                var error = "";
                if (password === "" || mail === "" || password2 === "" || Nc === "" ||
                        paese === "" || Provincia === "" || Regione === "") {
                    error += "Compila i Campi!    \n";
                }
               
                if (password !== password2) {
                    error += "La Password Non Coincide     \n";
                }
                if (error === "" && confirm("Procedere con l'Aggiornamento")) {
                    document.getElementById("AGGIORNA").submit();
                } else {
                    alert(error);

                }

            }
        </script>
         <link rel="stylesheet" href="che_stile/stile_table.css">
    </head>
    <body>
        <?php
        include 'connessione.php';
        session_start();
        $username = $_SESSION["username"];
        $comando_SQL = "SELECT * FROM utenti,residenza WHERE utenti.IdResidenza=residenza.IdResidenza and username='$username'";
        $righe_estratte = mysqli_query($conn, $comando_SQL);
        $utente = mysqli_fetch_assoc($righe_estratte);

        echo "<div align='center'><h2 class='nav' >AGGIORNA</h2>"
        . '<br><form id="AGGIORNA" method="post" action="atterraggio_aggiornamento.php">';
        
        echo "Aggiorna Password<br>"
        . "<input type='password' id='password' name='password' value=''><br><br>";
        echo "Reinserire Password<br>"
        . "<input type='password' id='password2' name='password2' value=''><br><br>";
        echo "Mail<br>"
        . "<input type='text' id='mail' name='mail' value='{$utente['mail']}'><br><br>";
        echo "Numero Civico<br>"
        . "<input type='text' id='Ncivico' name='NCivico' value='{$utente['NCivico']}'><br><br>";
        echo "Via<br>"
        . "<input type='text' id='Via' name='Via' value='{$utente['Via']}'><br><br>";
        echo "Paese<br>"
        . "<input type='text' id='Paese' name='Paese' value='{$utente['Paese']}'><br><br>";
        echo "Provincia(massimo 2 caratteri)<br>"
        . "<input type='text' id='Provincia' name='Provincia' value='{$utente['Provincia']}'><br><br>";
        echo "Regione<br>"
        . "<input type='text' id='Regione' name='Regione' value='{$utente['Regione']}'><br><br>";

        echo "<br><br><input type='button' value='AGGIORNA' onclick='form_control()'>";
        echo " <input type='submit' value='TORNA IN DIETRO' formaction='utente.php'></form></div>";

        mysqli_close($conn);
        ?>
         <?php include "foother.php";?>
    </body>
</html>