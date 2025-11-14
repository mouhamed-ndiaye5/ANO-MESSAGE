<?php

    
    if (isset($_GET['date']) && isset($_GET['year'])){
        include "ano_bd.php";
        $date = $_GET['date'];
        
        $year = $_GET['year'];
        $sql = "DELETE FROM MESSAGES WHERE TOKEN_PRIVATE = ? ";
        $stmt = mysqli_prepare($connect, $sql);
        mysqli_stmt_bind_param($stmt, "s", $date);
        mysqli_stmt_execute($stmt);
      
        header("Location: ano_message.php?$year"); exit();
        mysqli_stmt_close($stmt);
        mysqli_close($connect);
 
    }
 


?>