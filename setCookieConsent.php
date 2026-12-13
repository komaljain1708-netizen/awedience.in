<?php 
if (isset($_POST['consent'])) {
  setcookie("cookie_consent", $_POST['consent'], time() + (365*24*60*60), "/");
}
?>