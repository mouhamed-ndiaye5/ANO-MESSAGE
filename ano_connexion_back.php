<?php
session_start();

error_reporting (E_ALL);
ini_set('display_errors',1);

if (isset($_POST['connecter'])){
    include "ano_bd.php";
    $identifiant = $_POST['identifiant'];
    $password = $_POST['password'];

    $requete = "SELECT * FROM UTILISATEURS WHERE IDENTIFIANT = ?";
    $stmt = mysqli_prepare($connect, $requete);
    mysqli_stmt_bind_param($stmt, "s", $identifiant);
    mysqli_stmt_execute($stmt);
    $resultat = mysqli_stmt_get_result($stmt);
    if ($row = mysqli_fetch_array($resultat)){
        if (password_verify($password, $row['MOT_DE_PASSE'])){
            // creation de token privé
$private_token =  bin2hex(random_bytes(32));
$sql = "UPDATE UTILISATEURS SET TOKEN_PRIVATE = '$private_token' WHERE IDENTIFIANT = ? ";
$secur = mysqli_prepare($connect, $sql);
mysqli_stmt_bind_param($secur, "s", $identifiant);
mysqli_stmt_execute($secur);
mysqli_stmt_close($secur);

$_SESSION['ID'] = $row['ID'];
$_SESSION['PRENOM'] = $row['PRENOM'];
$_SESSION['NOM'] = $row['NOM'];
$_SESSION['TOKEN_PRIVATE'] = $row['TOKEN_PRIVATE'];
$_SESSION['TOKEN_PUBLIC'] = $row['TOKEN_PUBLIC'];
$_SESSION['IDENTIFIANT'] = $row['IDENTIFIANT'];
header("Location: ano_profil.php?$_SESSION[TOKEN_PRIVATE]"); exit();

        }
        else{
            header("Location: ano_connexion.php?error1000"); exit();
        }
    }
     else{
            header("Location: ano_connexion.php?error2000"); exit();
        }
        mysqli_stmt_close($stmt);
        mysqli_close($connect);
}



?>