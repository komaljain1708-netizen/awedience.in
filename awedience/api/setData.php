<?php
include_once('../includes/connect.php');

function movie_action($movie_id, $user_id, $action, $type) {
    global $dbc; 
    
    $sql = "SELECT * FROM user_favorites where user_id = '$user_id' AND tmdb_id = '$movie_id' AND action = '$action' AND type = '$type'";
    $result = mysqli_query($dbc, $sql);
    if(mysqli_num_rows($result) == 0){
         $create_date = date("Y-m-d H:i:s"); 
         $insert = "INSERT INTO `user_favorites`(`user_id`, `type`, `action`, `type_id`, `tmdb_id`, `status`, `create_date`) 
        VALUES ('$user_id','$type','$action','$movie_id','$movie_id','active','$create_date')";
        $result = mysqli_query($dbc, $insert);
        $return = 1;
    }else{
        $delete = "DELETE FROM `user_favorites` WHERE user_id = '$user_id' AND tmdb_id = '$movie_id' AND action = '$action' AND type = '$type'";
        $result = mysqli_query($dbc, $delete);
        $return = 2;
    }
    return $return;
}

function get_favorites_by_id($movie_id, $user_id, $action, $type){
    global $dbc; 
    $sql = "SELECT * FROM user_favorites where user_id = '$user_id' AND tmdb_id = '$movie_id' AND type = '$type' AND action = '$action'";
    $result = mysqli_query($dbc, $sql);
    if(mysqli_num_rows($result) > 0){
        return 'color_yellow';
    }else{
        return 'color_white';
    }
}

function get_favorites_by_eye($movie_id, $user_id, $action, $type){
    global $dbc; 
    $sql1 = "SELECT * FROM user_favorites where user_id = '$user_id' AND tmdb_id = '$movie_id' AND type = '$type' AND action = '$action'";
    $result = mysqli_query($dbc, $sql1);
    //print_r($result);
    if(mysqli_num_rows($result) > 0){
        return 'eye_green_line.svg';
    }else{
        return 'eye_white_line.svg';
    }
}

function get_favorites_by_id_cast($movie_id, $user_id, $action, $type){
    global $dbc; 
    
    $sql = "SELECT 1 FROM user_favorites 
            WHERE user_id = '$user_id' 
            AND tmdb_id = '$movie_id' 
            AND type = '$type' 
            AND action = '$action' 
            LIMIT 1";

    $result = mysqli_query($dbc, $sql);

    return (mysqli_num_rows($result) > 0) ? true : false;
}


