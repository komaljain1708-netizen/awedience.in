<?php
ob_start();
include('includes/connect.php');

$id = $_GET['id'];

$q = mysqli_query($dbc,"SELECT blog_image FROM blog WHERE id='$id'");
$r = mysqli_fetch_assoc($q);

if(!empty($r['blog_image'])){
    $file = __DIR__ . '/../uploads/blog/' . $r['blog_image'];
    if(file_exists($file)){
        unlink($file);
    }
}

mysqli_query($dbc,"DELETE FROM blog WHERE id='$id'");

header("Location: blog_list.php");
?>