<?php
ob_start();
include('includes/connect.php');

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if($id <= 0) {
    header("Location: testimonial_list.php?error=Invalid testimonial ID");
    exit;
}

// Delete the testimonial
$sql = "DELETE FROM user_testimonial WHERE id = '$id'";
$res = mysqli_query($dbc, $sql);

if($res){
    header("Location: testimonial_list.php?success=Testimonial deleted successfully");
} else {
    header("Location: testimonial_list.php?error=Error deleting testimonial: " . mysqli_error($dbc));
}

ob_end_flush();
?>
