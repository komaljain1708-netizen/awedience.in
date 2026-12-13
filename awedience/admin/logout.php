<?php

session_start();

if(isset($_SESSION["username"])) {
    unset($_SESSION['username']);
//   unset($_SESSION['Apass']);
   unset($_SESSION['userid']);
   unset($_SESSION['access']);
   echo '<script>window.location="index.php"</script>';

}
?>