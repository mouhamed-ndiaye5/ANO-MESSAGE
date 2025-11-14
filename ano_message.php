<?php 
session_start(); 


error_reporting (E_ALL);
ini_set('display_errors',1);
if (isset($_GET[$_SESSION['TOKEN_PUBLIC']])){
  include "ano_bd.php";
$public_token = $_SESSION['TOKEN_PUBLIC'];
$sql = "SELECT * FROM UTILISATEURS WHERE TOKEN_PUBLIC = ? ";
$stmt = mysqli_prepare($connect, $sql);
mysqli_stmt_bind_param($stmt, "s", $public_token);
mysqli_stmt_execute($stmt);
$resulta = mysqli_stmt_get_result($stmt);
$row = mysqli_fetch_array($resulta);


  $prenom =  $_SESSION['PRENOM'] ;
 $nom = $_SESSION['NOM'] ;
 $private_token = $_SESSION['TOKEN_PRIVATE'];
 $id = $_SESSION['ID'];

mysqli_stmt_close($stmt);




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
<body style="background-image: url(JWZ4PVkT.jpeg); background-size: cover; background-position: center; height: 100vh;"> <br>
    <center><div style = "display: flex;background: #e78ec7ff; width:1200px; height : 100px;padding: 10px; border: 5px solid white; border-radius: 50px; justify-content: space-between; align-items: center; font-family: TIMES NEW ROMAN;">
    <a href="ano_profil.php?<?=$private_token?>"><h2  style="border: 1px solid black; border-radius: 50%; padding : 20px;  color: white;"> LINKS</h2></a>
          <h1  style="color: #ce3c98ff;"> ANO_MESS<img src="ChatGPT Image 24 oct. 2025, 20_48_28.png" height="30" width="30" alt=""> </h1>
    <a href="ano_message.php?<?=$public_token?>"><h2  style="border: 1px solid black; border-radius: 50%; padding : 20px; color: white; background: #ce3c98ff;">MESSAGES</h2></a>
  </div></center>


<?php
$requete = "SELECT * FROM MESSAGES WHERE TOKEN_PUBLIC = ? ";
$secur = mysqli_prepare($connect, $requete);
mysqli_stmt_bind_param($secur, "s", $public_token);
mysqli_stmt_execute($secur);
$resultat = mysqli_stmt_get_result($secur);
while($row = mysqli_fetch_array($resultat)):
  
?>
    
    
    <div class="card w-75 mb-3" style="margin:auto; margin-top:50px; border: 2px solid white; border-radius: 20px; background: #f874c8ff; width: 600px; font-family: TIMES NEW ROMAN;">
  <div class="card-body">
  <center> <h3 class="card-title">NEW MESSAGE<img src="ChatGPT Image 24 oct. 2025, 20_48_28.png" height="30" width="30" alt=""></h3></center> 
    <div style ="display : flex; justify-content: space-between">  <a href="ano_read_message.php?date=<?=$row['TOKEN_PRIVATE']?>" class = "">  <button type = "submit" name = "vew_message"class="btn btn-primary" style= "margin-left:900px" >VOIR LE MESSAGE</button></a> 
      <a href="ano_supprimer.php?date=<?=$row['TOKEN_PRIVATE']?>&year=<?=$row['TOKEN_PUBLIC']?>" class = "btn btn-danger">SUPPRIMER LE MESSAGE</a> </div>
   <h5 class="card-text" > <span id="message_time"><?=$row['DATE_ENVOIE'] ?></span></h5>
   
  </div>
</div>

 



<?php

$_SESSION['ID'] = $row['ID'];
endwhile;
mysqli_stmt_close($secur);
mysqli_close($connect);

}

?>









<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js" integrity="sha384-ndDqU0Gzau9qJ1lfW4pNLlhNTkCfHzAVBReH9diLvGRem5+R9g2FzA8ZGN954O5Q" crossorigin="anonymous"></script>

</body>
</html>  
<style>
    h2:hover {
    background: #f874c8ff;
    color: white;
    }
</style>