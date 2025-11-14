<?php

error_reporting (E_ALL);
ini_set('display_errors',1);
if (isset($_POST['inscrire'])){
// inclure la connexion au serveur
include "ano_bd.php";
$nom = $_POST['nom'];
$prenom = $_POST['prenom'];
$identifiant = $_POST['identifiant'];
$password = password_hash($_POST['password'], PASSWORD_DEFAULT);

$requete1 = "SELECT * FROM UTILISATEURS WHERE IDENTIFIANT = ?";
$stmt = mysqli_prepare($connect, $requete1);
mysqli_stmt_bind_param($stmt, "s", $identifiant);
mysqli_stmt_execute($stmt);
$resultat = mysqli_stmt_get_result($stmt);
if ($row = mysqli_fetch_array($resultat)){
    header("Location: ano_inscription.php?exist"); exit();
    mysqli_stmt_close($stmt);
}
else{
    $public_token = bin2hex(random_bytes(16));
$private_token = 0000;
    $requete2 = "INSERT INTO UTILISATEURS(NOM, PRENOM, IDENTIFIANT, MOT_DE_PASSE, TOKEN_PUBLIC, TOKEN_PRIVATE) VALUES(?, ?, ?, ?, ?, ?)  ";
    $securite = mysqli_prepare($connect, $requete2);
    mysqli_stmt_bind_param($securite, "ssssss", $nom, $prenom, $identifiant, $password, $public_token, $private_token);
    if(mysqli_stmt_execute($securite)){
        header("Location: ano_inscription.php?success"); exit();
    }
    else{
         header("Location: ano_inscription.php?error"); exit();
    }
       mysqli_stmt_close($securite);
 }
mysqli_close($connect);
}

?>