<?php
include 'connessione.php';
session_start();
$username=$_SESSION['username'];
var_dump($_POST);
$seSmartworking=$_POST['seSmartworking'];

$dataC=date("Y-m-d");
$oraEntrata=date("H:i:s");

echo $dataC."    ".$oraEntrata;

$comando_SQL = "INSERT INTO timbrocartellino(oraEntrata,dataC,seSmartworking,username)"
        . "values('$oraEntrata','$dataC','$seSmartworking','$username')";
 if (mysqli_query($conn, $comando_SQL)) {
                $LOG="timbro effettuato con successo";
                $_SESSION['Log']=$LOG;
                header('Location:timbro.php');
            } else {
                $LOG="timbro non effettuato";
                $_SESSION['Log']=$LOG;
                header('Location:timbro.php');
            }
