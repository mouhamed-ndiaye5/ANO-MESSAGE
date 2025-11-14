<?php
session_start();

unset($_SESSION['TOKEN_PRIVATE']);
session_destroy();
header("Location: ano_connexion.php");
exit();

?>