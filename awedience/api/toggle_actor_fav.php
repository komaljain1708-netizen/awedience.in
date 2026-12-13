<?php
session_start();
include_once('../includes/connect.php');

if (!isset($_SESSION['id'])) {
    echo "not_logged_in";
    exit;
}

$user_id = $_SESSION['id'];
$actor_id = intval($_POST['actor_id']);
$action = $_POST['action'];

if ($action == "add") {
    mysqli_query($dbc,
        "INSERT IGNORE INTO user_favorites (user_id, type_id, tmdb_id, type, status)
         VALUES ('$user_id', '$actor_id', '$actor_id', 'actor', 'active')"
    );
    echo "added";
}

if ($action == "remove") {
    mysqli_query($dbc,
        "DELETE FROM user_favorites 
         WHERE user_id='$user_id' AND tmdb_id='$actor_id' AND type='actor'"
    );
    echo "removed";
}
?>
