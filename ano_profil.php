<?php 
session_start(); 


error_reporting (E_ALL);
ini_set('display_errors',1);
if (isset($_GET[$_SESSION['TOKEN_PRIVATE']])){
  include "ano_bd.php";
$private_token = $_SESSION['TOKEN_PRIVATE'];
$sql = "SELECT * FROM UTILISATEURS WHERE TOKEN_PRIVATE = ? ";
$stmt = mysqli_prepare($connect, $sql);
mysqli_stmt_bind_param($stmt, "s", $private_token);
mysqli_stmt_execute($stmt);
$resulta = mysqli_stmt_get_result($stmt);
$row = mysqli_fetch_array($resulta);


  $prenom =  $_SESSION['PRENOM'] ;
 $nom = $_SESSION['NOM'] ;
 $public_token = $_SESSION['TOKEN_PUBLIC'];

$identifiant = $_SESSION['IDENTIFIANT'];
mysqli_stmt_close($stmt);
mysqli_close($connect);


}


?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
     <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-LN+7fdVzj6u52u30Kp6M/trliBMCMKTyK833zpbD+pXdCLuTusPj697FH4R/5mcr" crossorigin="anonymous">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
    <title>PROFIL_ANO</title>
</head>
<body  style="background-image: url(JWZ4PVkT.jpeg); background-size: cover; background-position: center; height: 100vh;"> <br>
  <center><div style = "display: flex;background: #e78ec7ff; width:1200px; height : 100px;padding: 10px; border: 5px solid white; border-radius: 50px; justify-content: space-between; align-items: center; font-family: TIMES NEW ROMAN;">
    <a href="ano_profil.php?<?=$private_token?>"><h2  style="border: 1px solid black; border-radius: 50%; padding : 20px;  color: white; background: #ce3c98ff;"> LINKS</h2></a>
          <h1  style="color: #ce3c98ff;text-shadow: 0px 10px 30px #C71585;"> ANO_MESS<img src="ChatGPT Image 24 oct. 2025, 20_48_28.png" height="30" width="30" alt=""> </h1>
    <a href="ano_message.php?<?=$public_token?>"><h2  style="border: 1px solid black; border-radius: 50%; padding : 20px; color: white; ">MESSAGES</h2></a>
  </div></center>
<br>
<div>
<center style="border: 2px solid white; padding: 30px; border-radius: 45px; width: 800px; margin: auto; background: rgba(243, 236, 236, 0.49); position: relative; top: 150px;">
    <h3 style="font-family: TIMES NEW ROMAN; font-size: 30px; margin-bottom: 30px; color:#C71585; text-shadow: 0px 10px 30px #C71585;">Partager mon lien ANO_MESS <?=$identifiant?><img src="ChatGPT Image 24 oct. 2025, 20_48_28.png" width="50px" height="50px" alt=""></h2>
<div class="card" style="width: 18rem; border: 5px solid black; border-radius: 50px; background: #f874c8ff; width: 400px; font-family: TIMES NEW ROMAN;">
  <img src="6f0b725f10921bdda79c7409c911267c.jpg" height="190" class="card-img-top" style="border: 2px solid transparent; border-radius: 40px 40px 10px 10px;" alt="...">
  <div class="card-body">
    <h5 class="card-title"><a href="ano_view_message.php?<?=$public_token?>">http://localhost/ANO_PROJECT/ano_view_message.php?<?=$public_token?></a></h5>

    <a href="#" class="btn btn-" style= "background-color: #e22473ff ">PARTAGER</a>
  </div>
 
  </center>
   
</div><br><br><br><br> <br><br><br><br><center>
<a href="ano_deconnexion.php" class="btn btn-" style= "background-color: #e22473ff ; font-family: TIMES NEW ROMAN;">SE DECONNECTER</a></center>
<!--
<img src="uSqVx_ZP.jpeg" height = 350px; width = 400px; style = "position: absolute; top: 130px; left: 10px; border: 10px solid white; border-radius: 20px;" alt="">
<img src="xIdhzyWz.jpeg" height = 350px; width = 400px; style = "position: absolute; top: 550px; left: 200px; border: 10px solid white; border-radius: 20px;" alt="">
<img src="6f0b725f10921bdda79c7409c911267c.jpg" height = 350px; width = 400px; style = "position: absolute; top: 250px; left: 1350px; border: 10px solid black; border-radius: 20px;" alt="">
-->
</div>





<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js" integrity="sha384-ndDqU0Gzau9qJ1lfW4pNLlhNTkCfHzAVBReH9diLvGRem5+R9g2FzA8ZGN954O5Q" crossorigin="anonymous"></script>

</body>
</html>  
<style>
    h2:hover {
    background: #e26bb7ff;
    color: white;
    }
    h2{
        text-decoration: none;
    }
</style>