<?php
include_once('../includes/connect.php');

global $dbc;

$user_id = $_SESSION['id'];
$movie_id = $_POST['movie_id'];
$type = 'movie';
$action = $_POST['action'];

$sql = "SELECT * FROM user_favorites
        WHERE user_id='$user_id'
        AND tmdb_id='$movie_id'
        AND action='$action'
        AND type='$type'";

$result = mysqli_query($dbc, $sql);

if(mysqli_num_rows($result) == 0){

    $create_date = date("Y-m-d H:i:s");

    $insert = "INSERT INTO user_favorites
    (user_id, type, action, type_id, tmdb_id, status, create_date)
    VALUES
    ('$user_id','$type','$action','$movie_id','$movie_id','active','$create_date')";

    mysqli_query($dbc, $insert);

    exit('success');

}else{

    $delete = "DELETE FROM user_favorites
               WHERE user_id='$user_id'
               AND tmdb_id='$movie_id'
               AND action='$action'
               AND type='$type'";

    mysqli_query($dbc, $delete);

    exit('removed');
}