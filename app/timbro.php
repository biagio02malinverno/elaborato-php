<html>
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Elaborato Esame</title>
        <script>
            function form_control(){
            var r1 = document.getElementById('seSmartworkingV').value;
            var r2 = document.getElementById('seSmartworkingF').value;
            if (confirm("Procedere con il timbro"){
            document.getElementById("TIMBRO").submit();
            } else{
            allert("NON HAI COMPILATO I CAMPI SMARTWORKING");
            }
            }
        </script>
        <link rel="stylesheet" href="che_stile/stile_table.css">
    </head>
    <body>
        <?php
        session_start();
        include 'menu-navigazione.php';
        ?>
        <div align="center">

            <form id="TIMBRO" method="post" action="timbraturaC.php">
                <br>
                <b>Smartworking?</b><br>
                <input type="radio" id="seSmartworkingV" name="seSmartworking" value="true">
                YES
                <br>
                <input type="radio" id="seSmartworkingF" name="seSmartworking" value="false">
                NO
                <br><br>
                <input type="submit" value="REGISTRATI" onclick="form_control()">
            </form>
            <h3>
                <?php
                echo $_SESSION['Log'];
                ?>
            </h3>
            
        </div>
            <?php include "foother.php"; ?>
    </body>
</html>
