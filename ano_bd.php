<?php
$host = "localhost";
$user = "mouhamed";
$password = "wampserver!";
$bd_name = "ANO_MESS";
$connect = mysqli_connect($host, $user, $password, $bd_name);
if (!$connect){
    die("Erreur de connexion : " . mysqli_connect_error());
}

?>