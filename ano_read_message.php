<?php 
session_start(); 


error_reporting (E_ALL);
ini_set('display_errors',1);

if (isset($_GET['date'])){
  include "ano_bd.php";
  $date = $_GET['date'];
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
$identifiant = $_SESSION['IDENTIFIANT'];

mysqli_stmt_close($stmt);



?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
     <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-LN+7fdVzj6u52u30Kp6M/trliBMCMKTyK833zpbD+pXdCLuTusPj697FH4R/5mcr" crossorigin="anonymous">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
    <title>READ MESSGAE ANO</title>
</head>
<body style="background-image: url(Py2ZGN00.jpeg); background-size: cover; background-position: center; height: 100vh; font-family: 'Times New Roman', Times, serif;"> <br>
    
<center><div style = "display: flex;background: #e78ec7ff; width:1200px; height : 100px;padding: 10px; border: 5px solid white; border-radius: 50px; justify-content: space-between; align-items: center; font-family: TIMES NEW ROMAN;">
    <h2  style="border: 1px solid black; border-radius: 50%; padding : 20px;  color: white; background: #ce3c98ff;"> </h2>
          <h1  style="color: #d12291ff;text-shadow: 0px 10px 30px #C71585;"> ANO_MESS<img src="ChatGPT Image 24 oct. 2025, 20_48_28.png" height="30" width="30" alt=""> </h1>
    <h2  style="border: 1px solid black; border-radius: 50%; padding : 20px; color: white; "></h2>
  </div></center>

    
    <?php
    $requete = "SELECT * FROM MESSAGES WHERE TOKEN_PRIVATE = ?";
    $secure = mysqli_prepare($connect, $requete);
    mysqli_stmt_bind_param($secure, "s", $date);
    mysqli_stmt_execute($secure);
    $resultat = mysqli_stmt_get_result($secure);
    while ($row = mysqli_fetch_array($resultat)):
    ?>
   <br><br><br><br><br><br><br><br><br><br>
<center>
<div class="card mb-3" style="max-width: 540px;color: black; background: #f874c8ff; border: 3px solid white; border-radius: 20px;">
  <div class="row g-0">
    <div class="col-md-4">
      <img src="919b362cf5b76d5e4c94cec0564a3074.jpg" class="img-fluid rounded-start" alt="...">
    </div>
    <div class="col-md-8">
      <div class="card-body">
        <h5 class="card-title">MESSAGE</h5>
        <p class="card-text"><?= $row['MESSAGES'] ?></p>
    
      </div>
    </div>
  </div>
</div>
</center> <br>
<?php
endwhile;
mysqli_stmt_close($secure);
mysqli_close($connect);

    
}
?>
<div style="display: flex;">
<a href="#" style="margin-left: 700px;">
  <button class="btn" style=" border: 4px solid white; color: white; padding: 10px 20px; border-radius: 5px; font-size: 16px; cursor: pointer;">
    REPONDRE
  </button>
</a>

<a href="ano_message.php?<?= $public_token ?>" style="margin-left: 150px;">
  <button class="btn" style=" border: 4px solid white; color: white; padding: 10px 20px; border-radius: 5px; font-size: 16px; cursor: pointer;">
    RETOUR <i class="bi bi-arrow-right me-2" aria-hidden="true"></i>
  </button>
</a>

</div>
<img src="ChatGPT Image 24 oct. 2025, 20_48_28.png" style="position: absolute; top: 130px; left: 900px; " height="200" width="200" alt=""> </h1>
<img src="ChatGPT Image 24 oct. 2025, 20_48_28.png" style="position: absolute; top: 730px; left: 1000px; " height="200" width="200" alt=""> </h1>
<img src="ChatGPT Image 24 oct. 2025, 20_48_28.png" style="position: absolute; top: 630px; left: 200px;" height="200" width="200" alt=""> </h1>
<img src="ChatGPT Image 24 oct. 2025, 20_48_28.png" style="position: absolute; top: 130px; left: 10px; " height="200" width="200" alt=""> </h1>








<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js" integrity="sha384-ndDqU0Gzau9qJ1lfW4pNLlhNTkCfHzAVBReH9diLvGRem5+R9g2FzA8ZGN954O5Q" crossorigin="anonymous"></script>

</body>
</html>  
<style>
   .btn:hover {
    background-color: #e91853ff;
    }
</style>