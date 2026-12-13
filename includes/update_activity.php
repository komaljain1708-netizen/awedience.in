<?php
session_start();

include_once('./includes/connect.php');

if(isset($_SESSION['id'])){

    mysqli_query($dbc,"
        UPDATE users
        SET last_activity = NOW()
        WHERE id = ".$_SESSION['id']
    );
}
?>