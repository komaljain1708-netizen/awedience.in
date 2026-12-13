<?php 
ob_start();

include('includes/connect.php');

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

$sql = "SELECT * FROM blog WHERE id='$id' LIMIT 1";
$res = mysqli_query($dbc, $sql);

if(mysqli_num_rows($res) == 0){
    die("Invalid Blog ID");
}

$row = mysqli_fetch_assoc($res);

include('partials/html.php'); 
?>

<head>

<?php $title = "Edit Blog"; include('partials/title-meta.php'); ?>
<?php include('partials/head-css.php'); ?>

</head>

<body>

<div class="wrapper">

<?php $title = "Edit Blog"; include('partials/menu.php'); ?>

<div class="page-content">
<div class="page-container">
<div class="container-fluid">

<div class="row">
<div class="col-12">

<div class="card">

<div class="card-header">
<h4 class="card-title">Edit Blog</h4>
</div>

<div class="card-body">

<form action="blog_update.php"
      method="POST"
      enctype="multipart/form-data">

<input type="hidden"
       name="id"
       value="<?php echo $row['id']; ?>">

<div class="row">

<!-- BLOG TITLE -->
<div class="col-md-6 mb-3">

<label>Blog Title</label>

<input type="text"
       name="short_title"
       class="form-control"
       value="<?php echo htmlspecialchars($row['short_title']); ?>"
       required>

</div>

<!-- AUTHOR -->
<div class="col-md-6 mb-3">

<label>Author</label>

<select name="blog_author_id"
        class="form-control">

<option value="">Select Author</option>

<?php

$author = mysqli_query($dbc,"SELECT id,display_name FROM blog_author");

while($a = mysqli_fetch_assoc($author)){

    $selected = ($a['id'] == $row['blog_author_id']) ? "selected" : "";

    echo '<option value="'.$a['id'].'" '.$selected.'>'.
            htmlspecialchars($a['display_name']).
         '</option>';
}

?>

</select>

</div>

<!-- CATEGORY -->
<div class="col-md-6 mb-3">

<label>Category</label>

<select name="category_id"
        class="form-control">

<option value="">Select Category</option>

<?php

$cat = mysqli_query($dbc,"SELECT id,name FROM blog_category");

while($c = mysqli_fetch_assoc($cat)){

    $selected = ($c['id'] == $row['category_id']) ? "selected" : "";

    echo '<option value="'.$c['id'].'" '.$selected.'>'.
            htmlspecialchars($c['name']).
         '</option>';
}

?>

</select>

</div>

<!-- BLOG DATE -->
<div class="col-md-6 mb-3">

<label>Blog Date</label>

<input type="date"
       name="blog_date"
       class="form-control"
       value="<?php echo $row['blog_date']; ?>">

</div>

<!-- BLOG CONTENT -->
<div class="col-md-12 mb-3">

<label>Blog Content</label>

<textarea name="blog_content"
          id="blog_content"
          class="form-control"><?php echo htmlspecialchars($row['blog_content']); ?></textarea>
</div>

<!-- BLOG IMAGE -->
<div class="col-md-6 mb-3">

<label>Blog Image</label>

<input type="file"
       name="blog_image"
       class="form-control">

<br>

<?php if(!empty($row['blog_image'])){ ?>

<img src="./src/uploads/blog/<?php echo $row['blog_image']; ?>"
     width="120">

<?php } ?>

</div>

<!-- STATUS -->
<div class="col-md-6 mb-3">

<label>Status</label>

<select name="status"
        class="form-control">

<option value="1"
<?php if($row['status'] == 1) echo "selected"; ?>>
Active
</option>

<option value="0"
<?php if($row['status'] == 0) echo "selected"; ?>>
Inactive
</option>

</select>

</div>

</div>

<button type="submit"
        name="update"
        class="btn btn-primary">

Update Blog

</button>

</form>

</div>
</div>

</div>
</div>

</div>
</div>

<?php include('partials/footer.php'); ?>

</div>
</div>

<?php include('partials/customizer.php'); ?>
<?php include('partials/footer-scripts.php'); ?>


<!-- CKEDITOR -->

<script src="https://cdn.tiny.cloud/1/c8gkeu35u9b15c46r3zu4sjcdriytheapnzr2ji92njb4kwp/tinymce/6/tinymce.min.js"
referrerpolicy="origin"></script>

<script>



tinymce.init({

    selector:'#blog_content',

    height:400,

    plugins:'image link table code lists',

    toolbar:'undo redo | bold italic | alignleft aligncenter alignright | bullist numlist | image link table | code',

    automatic_uploads:true,

    images_upload_url:'upload.php',

    images_reuse_filename:true

});

</script>




</script>

</body>
</html>