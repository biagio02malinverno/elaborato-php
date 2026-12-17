<?php
session_start();
    
    
    
?>


<html>
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Elaborato Esame</title>
        <script>
            function form_control() {
                
                var username = document.getElementById("username").value;
                var password = document.getElementById("password").value;
                var password2 = document.getElementById("password2").value;
                var cognome = document.getElementById("cognome").value;
                var nome = document.getElementById("nome").value;
                var dataN = document.getElementById("dataN").value;
                var mail = document.getElementById("mail").value;
                var Nc = document.getElementById("Ncivico").value;
                var paese = document.getElementById("Paese").value;
                var Provincia = document.getElementById("Provincia").value;
                var Regione = document.getElementById("Regione").value;
                var cat =document.getElementById("cat").selected;
                var ar=document.getElementById("0").value;
                var br=document.getElementById("1").value;
                var cr=document.getElementById("2").value;
                var dr=document.getElementById("3").value;
                var Acc=document.getElementById("accept").checked;
                
                var error="";
                if (username === "" || password === "" || cognome==="" || nome==="" || 
                        dataN==="" || mail==="" || password2==="" || Nc==="" ||
                        paese==="" || Provincia==="" || Regione==="" || cat==0 ) {
                    error += "Compila i Campi!    \n";
                }
                if(ar || br || cr || dr){
                    error+="";
                }else{
                    error+="Compilare Campi Radio!    \n"
                }
                if(password!==password2){
                    error+="La Password Non Coincide     \n";
                }
                if(error==="" && confirm("Procedere con la registrazione")){
                    document.getElementById("REGISTRAZIONE").submit();
                }else{
                    alert(error);
                    
                }
                
            }
        </script>
        <link rel="stylesheet" href="che_stile/stile_table.css">
    </head>
    <body>
        <?php include 'menu-navigazione.php';?>
        <div align='center'>
            <form id="REGISTRAZIONE" method="post" action="atterraggioR.php">
                <br>
                Username<br>
                <input type="text" id="username" name="username">
                <br><br>
                Cognome<br>
                <input type="text" id="cognome" name="cognome">
                <br><br>
                Nome<br>
                <input type="text" id="nome" name="nome">
                <br><br>
                Password<br>
                <input type="password" id="password" name="psw">
                <br><br>
                Reinserire Password<br>
                <input type="password" id="password2" >
                <br><br>
                Data di Nascita<br>
                <input type="date" id="dataN" name="dataN">
                <br><br>
                Mail<br>
                <input type="text" id="mail" name="mail">
                <br><br>
                Numero Civico<br>
                <input type="text" id="Ncivico" name="Ncivico">
                <br><br>
                Via<br>
                <input type="text" id="Via" name="Via">
                <br><br>
                Paese<br>
                <input type="text" id="Paese" name="Paese">
                <br><br>
                Provincia (massimo 2 caratteri)<br>
                <input type="text" id="Provincia" name="Provincia">
                <br><br>
                Regione<br>
                <input type="text" id="Regione" name="Regione">
                <br><br><br><br>
                <!--costruzione drop down list (select) con elenco comuni-->
                <?php
                include 'connessione.php'; //ricordarsi che $conn ? collegata a questa connessione

                $query = "SELECT * FROM catutenti";
                $cat_estratti = mysqli_query($conn, $query);

                echo "Categorie Utenti<br><select id='cat' name='IdCategoria'>";
                echo "<option name='id_comune' value='0'></option>";
                while ($riga_cat = mysqli_fetch_assoc($cat_estratti)) {
                    extract($riga_cat); //questa istruzione genera tante variabili quanti gliattibuti della tabella assegnando ad ogni variabile il nome del comune
                    if ($TipoUtente!=="Amministratore"){
                    echo "<option name='id_comune' value='$IdCategoria'>$TipoUtente</option>";
                    }
                }
                echo '</select><br><br>';


                echo 'locazione<br>';
                $queri = "select * from locazione";
                $result = mysqli_query($conn, $queri);
                $i=0;
                while ($rigaLocazione = mysqli_fetch_assoc($result)) {
                    extract($rigaLocazione);
                    echo "<input type='radio' id='$i' name='IdLocazione' value='$IdLocazione'> $locazione<br>";
                    //IMPORTANTE usiamo categorie[] perch? il checkbox devono riempire un array
                    $i++;
                }
                mysqli_close($conn);
                ?>
                <br><br>
                <input type="checkbox" id="accept">Accetti di darci la registrazione dei tuoi dati personali<br><br>
                <input type="button" value="REGISTRATI" onclick="form_control()">
            </form>
        </div>
         <?php include "foother.php";?>
    </body>
</html>