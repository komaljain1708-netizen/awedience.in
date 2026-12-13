<?php
ob_start();
include('includes/connect.php');
include_once('includes/blog_movie_functions.php');

if(isset($_POST['submit'])){

    // ========================
    // GET FORM DATA
    // ========================
    $title            = mysqli_real_escape_string($dbc, $_POST['short_title']);
    $slug             = mysqli_real_escape_string($dbc, $_POST['slug']);
    $meta_title       = mysqli_real_escape_string($dbc, $_POST['meta_title']);
    $meta_description = mysqli_real_escape_string($dbc, $_POST['meta_description']);
    $h1_title         = mysqli_real_escape_string($dbc, $_POST['h1_title']);
    
    $author      = (int)$_POST['blog_author_id'];
    $category    = (int)$_POST['category_id'];
    $read_time   = (int)$_POST['read_time'];
    $blog_date   = $_POST['blog_date'];
    
    $short_desc  = mysqli_real_escape_string($dbc, $_POST['short_desc']);
    $content     = mysqli_real_escape_string($dbc, $_POST['blog_content']);
    
    $status      = (int)$_POST['status'];
    $created_date = date('Y-m-d H:i:s');
    

    // ========================
    // IMAGE UPLOAD
    // ========================
    $image = '';

    if(!empty($_FILES['blog_image']['name'])){
        $upload_dir = __DIR__ . '/src/uploads/blog/';

        if(!is_dir($upload_dir)){
            mkdir($upload_dir, 0777, true);
        }

        $ext = pathinfo($_FILES['blog_image']['name'], PATHINFO_EXTENSION);
        $image = time().'_blog.'.$ext;

        move_uploaded_file(
            $_FILES['blog_image']['tmp_name'],
            $upload_dir.$image
        );
    }


    // ========================
    // INSERT QUERY
    // ========================
      $sql = "INSERT INTO blog SET
            blog_author_id   = '$author',
            short_title      = '$title',
            slug             = '$slug',
            h1_title         = '$h1_title',
            meta_title       = '$meta_title',
            meta_description = '$meta_description',
            short_desc       = '$short_desc',
            blog_content     = '$content',
            read_time        = '$read_time',
            blog_date        = '$blog_date',
            blog_image       = '$image',
            category_id      = '$category',
            status           = '$status',
            created_date     = '$created_date'
    ";
    $res = mysqli_query($dbc,$sql);
// print_r($sql);exit;

    // ========================
    // REDIRECT
    // ========================
    if($res){
        // Get newly created blog ID
            $blog_id = mysqli_insert_id($dbc);
        
            // Save movie IDs from blog content
            $movieSaved = syncBlogMovieMentions(
                $dbc,
                $blog_id,
                $_POST['blog_content']
            );
        
            if (!$movieSaved) {
                die("Blog added, but movie mentions could not be saved. Please check the PHP error log.");
            }
        header("Location: blog_list.php?msg=added");
        exit;
    }else{
        echo "Error : ".mysqli_error($dbc);
    }

}else{
    header("Location: apps-blog.php");
    exit;
}
?>