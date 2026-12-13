<?php
ob_start();
include('includes/connect.php');

if(isset($_POST['submit'])){

    // ========================
    // GET FORM DATA
    // ========================
    $title          = ($_POST['short_title']);
    $author         = (int)$_POST['blog_author_id'];
    $category       = (int)$_POST['category_id'];
    $read_time      = (int)$_POST['read_time'];
    $blog_date      = $_POST['blog_date'];
    $short_desc     = ($_POST['short_desc']);
    $content        = urldecode($_POST['blog_content']); // CKEditor HTML
    // $content = mysqli_real_escape_string($dbc,$_POST['blog_content']);

    $status         = (int)$_POST['status'];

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
            blog_author_id = '$author',
            short_title    = '$title',
            short_desc     = '$short_desc',
            blog_content   = '$content',
            read_time   = '$read_time',
            blog_date      = '$blog_date',
            blog_image     = '$image',
            category_id    = '$category',
            status         = '$status',
            created_date   = '$created_date'
        ";
    $res = mysqli_query($dbc,$sql);
// print_r($sql);exit;

    // ========================
    // REDIRECT
    // ========================
    if($res){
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