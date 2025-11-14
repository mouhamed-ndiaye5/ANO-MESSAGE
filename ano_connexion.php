<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-LN+7fdVzj6u52u30Kp6M/trliBMCMKTyK833zpbD+pXdCLuTusPj697FH4R/5mcr" crossorigin="anonymous">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
 
    <title>inscription ano_mess</title> 
</head>
<body style="background-image: url(Py2ZGN00.jpeg); background-size: cover; background-position: center; height: 100vh;">
    <br><br><br><br><br><br><br><br><br>

    <!-- FORMULAIRE -->
 <center class = "#" style="border: 2px solid white; padding: 30px; border-radius: 45px; width: 450px; margin: auto; background: rgba(243, 236, 236, 0.49); ">
    <h2 style="font-family: TIMES NEW ROMAN; font-size: 30px; margin-bottom: 30px; color:#C71585; text-shadow: 0px 10px 30px #C71585;">ANO_MESS<img src="ChatGPT Image 24 oct. 2025, 20_48_28.png" width="50px" height="50px" alt=""></h2>
  
<form action="ano_connexion_back.php" method="post" style ="width: 400px; font-family: TIMES NEW ROMAN; font-size: 20px; color: #C71585; ">
   

  <!-- IDENTIFIANT -->
    <label style="display: block; margin-bottom: 5px;">IDENTIFIANT_ID</label>
    <div style="margin-bottom: 20px; display: flex; align-items: center; background: #dd7ce0ff; border-radius: 10px;"  class="mb-3">
     
      <input type="text" name="identifiant" placeholder="IDENTIFICATION_ID" required
        style="flex: 1; padding: 10px; border: none; border-radius: 10px; background: transparent; color: #fff;">
    </div> 

 <!-- MOT DE PASSE -->
    <label style="display: block; margin-bottom: 5px;">PASSWORD</label>
    <div style="margin-bottom: 20px; display: flex; align-items: center; background: #dd7ce0ff; border-radius: 10px;"  class="mb-3">
     
      <input type="password" name="password" placeholder="MOT DE PASSE" required
        style="flex: 1; padding: 10px; border: none; border-radius: 10px; background: transparent; color: #fff;"  > <br>
    </div>  
   <div style="margin-bottom: 20px; display: flex; align-items: center; margin-left: 110px; "  class="mb-3">
     
      <a href="ano_inscription.php" class="_" style = "color: #C71585;">Creer un compte!</a> <br>
    </div>
   <?php
if (isset($_GET['error1000'])){
  echo "<p style = 'color: #eb1846ff; '>Mot de passe incorrect</p>";
} 
elseif(isset($_GET['error2000'])){
   echo "<pstyle = 'color: #eb1846ff; '>Identifiant et Mot de passe incorrect</p>";
}
?>
  <!-- Login Button -->
    <button type="submit" name="connecter"
      style="width: 100%; padding: 12px; border: none; border-radius: 10px; background-color: #C71585; color: white; font-weight: bold; cursor: pointer; transition: background 0.3s;">
      Se connecter
    </button>
</form>
</center>

<style>
  
</style>



<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js" integrity="sha384-ndDqU0Gzau9qJ1lfW4pNLlhNTkCfHzAVBReH9diLvGRem5+R9g2FzA8ZGN954O5Q" crossorigin="anonymous"></script>
</body>
</html>
