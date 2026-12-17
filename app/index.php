<html>
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Elaborato Esame</title>
        <script>
            function form_control() {

                var username = document.getElementById("username").value;
                var password = document.getElementById("password").value;

                var error = "";
                if (username === "" || password === "") {
                    error += "Compila i Campi!    \n";
                }
                if (error === "" && confirm("Procedere con l'Accesso")) {
                    document.getElementById("ACCESSO").submit();
                } else {
                    alert(error);

                }

            }
        </script>
        <link rel="stylesheet" href="che_stile/stile_table.css">

    </head>
    <body>
        <div align="center">
            <h1 class="nav">ACCESSO</h1>
        </div>
        <br>
        <div align="center">
            <!--<a href=""></a>-->
            <form id="ACCESSO" method="post" action="atterraggioA.php">
                <br>
                <p>Username</p><br>
                <input type="text" id="username" name="username">
                <br><br>
                <p>Password</p><br>
                <input type="password" id="password" name="psw">
                <br><br>
                <input type="button" value="ACCEDI" onclick="form_control()">
            </form>
        </div>
        <?php include "foother.php"; ?>
    </body>
</html>


