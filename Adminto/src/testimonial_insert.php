<?php
ob_start();
include('includes/connect.php');

if(isset($_POST['submit'])){

    // ========================
    // GET FORM DATA
    // ========================
    $user_id = (int)$_POST['user_id'];
    $watch_type = isset($_POST['watch_type']) && !empty($_POST['watch_type']) ? $_POST['watch_type'] : 'movie'; // Default to movie if empty
    $content_name = isset($_POST['content_name']) ? trim($_POST['content_name']) : '';
    $watch_id = 0; // Always 0 since we're using content_name instead
    $testimonial = $_POST['testimonial'];
    $status = isset($_POST['status']) && $_POST['status'] == '0' ? 'inactive' : 'active'; // Convert to enum values

    // If content name is provided, prepend it to testimonial
    if (!empty($content_name)) {
        $testimonial = "About: " . $content_name . "\n\n" . $testimonial;
    }

    $created_date = date('Y-m-d H:i:s');

    // ========================
    // VALIDATION
    // ========================
    if(empty($user_id) || empty($testimonial)){
        header("Location: testimonial_list.php?error=User and Testimonial are required");
        exit;
    }

    // ========================
    // INSERT QUERY
    // ========================
    $sql = "INSERT INTO user_testimonial SET
            user_id = '$user_id',
            watch_type = '$watch_type',
            watch_id = '$watch_id',
            testimonial = '$testimonial',
            status = '$status',
            created_date = '$created_date'
        ";
    
    $res = mysqli_query($dbc, $sql);

    if($res){
        header("Location: testimonial_list.php?success=Testimonial added successfully");
    } else {
        $error = mysqli_error($dbc);
        error_log("Testimonial insert error: " . $error . " | SQL: " . $sql);
        header("Location: testimonial_list.php?error=Error adding testimonial: " . urlencode($error));
    }

} else {
    header("Location: testimonial_list.php");
}

ob_end_flush();
?>
