<?php
ob_start();
include('includes/connect.php');

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if($id){
    $q = mysqli_query($dbc, "SELECT profile_img FROM blog_author WHERE id='$id'");
    $r = mysqli_fetch_assoc($q);
    if(!empty($r['profile_img'])){
        $file = __DIR__ . '/src/uploads/' . $r['profile_img'];
        if(file_exists($file)){
            unlink($file);
        }
    }
    mysqli_query($dbc, "DELETE FROM blog_author WHERE id='$id'");
}

header('Location: /Adminto/src/authors_list.php');
exit;
?>
