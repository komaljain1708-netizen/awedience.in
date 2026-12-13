<?php
ob_start();
include('includes/connect.php');

if(isset($_POST['submit'])){

    // ========================
    // GET FORM DATA
    // ========================
    $id = (int)$_POST['id'];
    $user_id = (int)$_POST['user_id'];
    $watch_type = isset($_POST['watch_type']) && !empty($_POST['watch_type']) ? $_POST['watch_type'] : 'movie'; // Default to movie
    $content_name = isset($_POST['content_name']) ? trim($_POST['content_name']) : '';
    $watch_id = 0; // Always 0 since we're using content_name instead
    $testimonial = $_POST['testimonial'];
    $status = isset($_POST['status']) && $_POST['status'] == '0' ? 'inactive' : 'active'; // Convert to enum values

    // If content name is provided, prepend it to testimonial
    if (!empty($content_name)) {
        $testimonial = "About: " . $content_name . "\n\n" . $testimonial;
    }

    // ========================
    // VALIDATION
    // ========================
    if(empty($id) || empty($user_id) || empty($testimonial)){
        header("Location: testimonial_edit.php?id=$id&error=User and Testimonial are required");
        exit;
    }

    // ========================
    // UPDATE QUERY
    // ========================
    $sql = "UPDATE user_testimonial SET
            user_id = '$user_id',
            watch_type = '$watch_type',
            watch_id = '$watch_id',
            testimonial = '$testimonial',
            status = '$status'
            WHERE id = '$id'
        ";
    
    $res = mysqli_query($dbc, $sql);

    if($res){
        header("Location: testimonial_list.php?success=Testimonial updated successfully");
    } else {
        header("Location: testimonial_edit.php?id=$id&error=Error updating testimonial: " . mysqli_error($dbc));
    }

} else {
    header("Location: testimonial_list.php");
}

ob_end_flush();
?>
