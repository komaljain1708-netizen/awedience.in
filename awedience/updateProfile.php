<?php

include_once('./includes/connect.php');
session_start();

$userId = $_SESSION['id'];

if(isset($_POST['image']) && !empty($_POST['image'])){
    $image = $_POST['image'];
    
     $update = "UPDATE signup SET cover_image='$image' WHERE id='$userId'";
    if($update_stmt = mysqli_query($dbc, $update)){
            echo "Cover image updated successfully!";
    } else {
        echo "Error updating Cover image!";
    
    }
}

if(isset($_POST['profileimage']) && !empty($_POST['profileimage'])){
    $image = $_POST['profileimage'];
    
     $update = "UPDATE signup SET profile_image='$image' WHERE id='$userId'";
    if($update_stmt = mysqli_query($dbc, $update)){
            echo "Profile image updated successfully!";
    } else {
        echo "Error updating profile image!";
    
    }
}