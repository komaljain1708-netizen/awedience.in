<?php 
include('includes/connect.php');


$sql = "SELECT * FROM signup WHERE delete_status = 0 order by id desc";
$res = mysqli_query($dbc, $sql);

include('partials/html.php'); ?>

<head>
    <?php $title = "Add Blog"; include('partials/title-meta.php'); ?>

    <?php include('partials/head-css.php'); ?>
</head>

<body>
    <!-- Begin page -->
    <div class="wrapper">

        <?php $title = "Add Blog"; include('partials/menu.php'); ?>

        <!-- ============================================================== -->
        <!-- Start Page Content here -->
        <!-- ============================================================== -->
        <div class="page-content">

            <div class="page-container">
<div class="container-fluid">

    <div class="row">
        <div class="col-12">
            <div class="card">
                
                <div class="card-header">
                    <h4 class="card-title">Add Blog</h4>
                </div>

                <div class="card-body">

                    <form action="blog_insert.php" method="POST" enctype="multipart/form-data">

                        <div class="row">

                            <!-- Blog Title -->
                            <div class="col-md-6 mb-3">
                                <label>Blog Title</label>
                                <input type="text" name="short_title" class="form-control" required>
                            </div>

                            <!-- Author -->
                            <div class="col-md-6 mb-3">
                                <label>Author</label>
                                <select name="blog_author_id" class="form-control" >
                                    <option value="">Select Author</option>
                                    <?php
                                    $author = mysqli_query($dbc,"SELECT id,display_name FROM blog_author");
                                    while($a = mysqli_fetch_assoc($author)){
                                        echo '<option value="'.$a['id'].'">'.$a['display_name'].'</option>';
                                    }
                                    ?>
                                </select>
                            </div>

                            <!-- Category -->
                            <div class="col-md-6 mb-3">
                                <label>Category</label>
                                <select name="category_id" class="form-control" >
                                    <option value="">Select Category</option>
                                    <?php
                                    $cat = mysqli_query($dbc,"SELECT id,name FROM blog_category");
                                    while($c = mysqli_fetch_assoc($cat)){
                                        echo '<option value="'.$c['id'].'">'.$c['name'].'</option>';
                                    }
                                    ?>
                                </select>
                            </div>

                            <!-- Blog Date -->
                            <div class="col-md-6 mb-3">
                                <label>Blog Date</label>
                                <input type="date" name="blog_date" class="form-control" required>
                            </div>

                            <!-- Short Description -->
                            <div class="col-md-12 mb-3">
                                <label>Short Description</label>
                                <textarea name="short_desc" class="form-control" rows="3"></textarea>
                            </div>

                            <!-- Blog Content -->
                          <div class="col-md-12 mb-3">
                                <label>Blog Content</label>
                                <textarea id="blog_content" name="blog_content"></textarea>
                            </div>

                            <!-- Blog Image -->
                            <div class="col-md-6 mb-3">
                                <label>Blog Image</label>
                                <input type="file" name="blog_image" class="form-control" accept="image/*">
                            </div>

                            <!-- Status -->
                            <div class="col-md-6 mb-3">
                                <label>Status</label>
                                <select name="status" class="form-control">
                                    <option value="1">Active</option>
                                    <option value="0">Inactive</option>
                                </select>
                            </div>

                        </div>

                        <button type="submit" name="submit" class="btn btn-primary">
                            Save Blog
                        </button>

                    </form>

                </div>
            </div>
        </div>
    </div>

</div>

            </div> <!-- container -->

            <?php include('partials/footer.php'); ?>

        </div>
        <!-- ============================================================== -->
        <!-- End Page content -->
        <!-- ============================================================== -->

    </div>
    <!-- END wrapper -->

    <?php include('partials/customizer.php'); ?>

    <?php include('partials/footer-scripts.php'); ?>

</body>

</html>
<script src="https://cdn.ckeditor.com/ckeditor5/39.0.1/classic/ckeditor.js"></script>

<script>
// ClassicEditor
//     .create(document.querySelector('#blog_content'));
// console.log(ClassicEditor.builtinPlugins);
ClassicEditor.create(document.querySelector('#blog_content'), {
        ckfinder: {
            uploadUrl: 'upload.php'
        }
    })
    .catch(error => {
        console.error(error);
    });
    // console.log(ClassicEditor.builtinPlugins);
</script>