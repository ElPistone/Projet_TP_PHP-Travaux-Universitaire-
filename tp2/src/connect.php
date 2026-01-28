<?php
$S_Name = '127.0.0.1:3310';
$U_Name = "root";
$Password = "";
$Db_name = "db_connect";

$con = new mysqli($S_Name, $U_Name, $Password, $Db_name); 

if ($con->connect_error) {
    die("Échec de la connexion : " . $con->connect_error);
}
?>