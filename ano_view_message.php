<?php 
session_start(); 


error_reporting (E_ALL);
ini_set('display_errors',1);

if (isset($_GET[$_SESSION['TOKEN_PUBLIC']])){
     if (isset($_POST['envoyer'])):
  include "ano_bd.php";
 $private_token = bin2hex(random_bytes(32));
$public_token = $_SESSION['TOKEN_PUBLIC'];
$message = $_POST['message'];
$sql = "INSERT INTO MESSAGES(TOKEN_PUBLIC, MESSAGES, TOKEN_PRIVATE) VALUES (?, ?, ?)";
$stmt = mysqli_prepare($connect, $sql);
mysqli_stmt_bind_param($stmt, "sss", $public_token, $message, $private_token);
mysqli_stmt_execute($stmt);



 
mysqli_stmt_close($stmt);
mysqli_close($connect);

     endif;
}


?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
     <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-LN+7fdVzj6u52u30Kp6M/trliBMCMKTyK833zpbD+pXdCLuTusPj697FH4R/5mcr" crossorigin="anonymous">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
    <title>VIEW MESSAGE ANO</title>
</head>
<body style="background-image: url(ba1450646317e33a8daa0865aeaa9ed0.jpg); background-size: cover; background-position: center; height: 100vh; font-family: 'Times New Roman', Times, serif;"> <br>
    
<center><div style = "display: flex;background: #e78ec7ff; width:1200px; height : 100px;padding: 10px; border: 5px solid white; border-radius: 50px; justify-content: space-between; align-items: center; font-family: TIMES NEW ROMAN;">
    <h2  style="border: 1px solid black; border-radius: 50%; padding : 20px;  color: white; background: #ce3c98ff;"> </h2>
          <h1  style="color: #d12291ff;text-shadow: 0px 10px 30px #C71585;"> ANO_MESS<img src="ChatGPT Image 24 oct. 2025, 20_48_28.png" height="30" width="30" alt=""> </h1>
    <h2  style="border: 1px solid black; border-radius: 50%; padding : 20px; color: white; "></h2>
  </div></center>

    
    
   <br>
<center style="border: 2px solid white; padding: 30px; border-radius: 45px; width: 800px; margin: auto; background: rgba(243, 236, 236, 0.49); position: relative; top: 150px;">
    <h1 style="color:#C71585; text-shadow: 0px 10px 30px #f0edefff; text-shadow: 0px 10px 30px #C71585;">Envoie moi un message anonyme</h1> <br>
 <form action="" method="post">
   <textarea name="message" placeholder="ANANYMOUS" style="width: 320px; height: 150px;
    background: #C71585;color: white; border: 4px solid white; border-radius: 16px;"> </textarea> <br><br>
    <input type="submit" name = "envoyer" value = "ENVOYER" class="btn" style=" border: 4px solid white; color: white; background:; padding: 10px 20px; border-radius: 5px; font-size: 16px; cursor: pointer;">
 </form>
</center> <br><br><br><br><br><br><br>
<center><a href="ano_connexion.php"><button  class="btn" style=" border: 4px solid white; color: white; background: ; padding: 10px 20px; border-radius: 5px; font-size: 16px; cursor: pointer;"><h4>Recevoir mes propres messages anonymous</h2></button></a></center>


<img src="ChatGPT Image 24 oct. 2025, 20_48_28.png" style="position: absolute; top: 130px; left: 900px; " height="200" width="200" alt=""> </h1>
<img src="ChatGPT Image 24 oct. 2025, 20_48_28.png" style="position: absolute; top: 740px; left: 1000px; " height="200" width="200" alt=""> </h1>
<img src="ChatGPT Image 24 oct. 2025, 20_48_28.png" style="position: absolute; top: 640px; left: 200px;" height="200" width="200" alt=""> </h1>
<img src="ChatGPT Image 24 oct. 2025, 20_48_28.png" style="position: absolute; top: 130px; left: 10px; " height="200" width="200" alt=""> </h1>








<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js" integrity="sha384-ndDqU0Gzau9qJ1lfW4pNLlhNTkCfHzAVBReH9diLvGRem5+R9g2FzA8ZGN954O5Q" crossorigin="anonymous"></script>

</body>
</html>  
<style>
   .btn:hover {
    background-color: #C71585;
    }
</style>