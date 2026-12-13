<?php
ob_start();

ini_set('display_errors', 1);
error_reporting(E_ALL);
include('includes/connect.php');

// print_r($_POST);exit;
if(isset($_POST['update'])){

    $id       = (int)$_POST['id'];

    $title    = mysqli_real_escape_string($dbc, $_POST['short_title']);

    $author   = (int)$_POST['blog_author_id'];

    $category = (int)$_POST['category_id'];
    
    $read_time = (int)$_POST['read_time'];

    $date     = mysqli_real_escape_string($dbc, $_POST['blog_date']);

    $content  = mysqli_real_escape_string($dbc, $_POST['blog_content']);

    $status   = (int)$_POST['status'];

    $oldImage = '';

    /* OLD IMAGE */
    $oldQuery = mysqli_query($dbc, "SELECT blog_image FROM blog WHERE id='$id' LIMIT 1");

    if($oldQuery && mysqli_num_rows($oldQuery) > 0){

        $oldRow = mysqli_fetch_assoc($oldQuery);

        $oldImage = $oldRow['blog_image'];
    }

    /* IMAGE UPLOAD */
    if(!empty($_FILES['blog_image']['name'])){

        $upload_dir = __DIR__ . '/src/uploads/blog/';

        if(!is_dir($upload_dir)){
            mkdir($upload_dir, 0777, true);
        }

        $ext = strtolower(pathinfo($_FILES['blog_image']['name'], PATHINFO_EXTENSION));

        $allowed = ['jpg','jpeg','png','webp'];

        if(!in_array($ext, $allowed)){
            die("Invalid image format");
        }

        $image = time().'_blog.'.$ext;

        move_uploaded_file($_FILES['blog_image']['tmp_name'], $upload_dir.$image);

        /* DELETE OLD IMAGE */
        if(!empty($oldImage) && file_exists($upload_dir.$oldImage)){
            unlink($upload_dir.$oldImage);
        }

        $sql = "UPDATE blog SET
                    short_title='$title',
                    blog_author_id='$author',
                    category_id='$category',
                    blog_date='$date',
                    read_time = $read_time,
                    blog_content='$content',
                    blog_image='$image',
                    status='$status'
                WHERE id='$id'";

    }else{

        $sql = "UPDATE blog SET
                    short_title='$title',
                    blog_author_id='$author',
                    category_id='$category',
                    read_time = $read_time,
                    blog_date='$date',
                    blog_content='$content',
                    status='$status'
                WHERE id='$id'";
    }

    $result = mysqli_query($dbc, $sql);

    if($result){

        header("Location: blog_list.php?msg=updated");
        exit;

    }else{

        echo "Database Error : " . mysqli_error($dbc);
    }
}
?>