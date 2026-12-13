<?php 
include('includes/connect.php');


$sql = "SELECT * FROM signup WHERE delete_status = 0 order by id desc";
$res = mysqli_query($dbc, $sql);

include('partials/html.php'); ?>

<head>
    <?php $title = "Add Blog"; include('partials/title-meta.php'); ?>

    <?php include('partials/head-css.php'); ?>
    
<style>
    
    

.blog-content table{

    width:100%;

    border-collapse:collapse;

    margin:20px 0;
}

.blog-content table th,
.blog-content table td{

    border:1px solid #ccc;

    padding:10px;

    text-align:left;
}

.blog-content table th{

    background:#f5f5f5;

    font-weight:bold;
}

.blog-content figure.table{

    overflow-x:auto;
}


.blog-content blockquote{

    position:relative;

    padding:15px 25px;

    margin:20px 0;

    background:#f8f9fa;

    border-left:5px solid #0d6efd;

    font-style:italic;

    color:#555;

    border-radius:5px;
}

.blog-content blockquote::before{

    content:'"';

    font-size:50px;

    position:absolute;

    left:10px;

    top:-10px;

    color:#0d6efd;
}

.blog-content blockquote::after{

    content:'"';

    font-size:50px;

    position:absolute;

    right:10px;

    bottom:-30px;

    color:#0d6efd;
}




.blog-content img{
    max-width:100%;
    height:auto;
}

.blog-content figure.image{
    margin:15px 0;
}

</style>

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
                            <div class="col-md-12 mb-3">
                                <label>Blog Title</label>
                                <input type="text" name="short_title"  id="short_title" class="form-control" required>
                            </div>
                            
                            
                            <!-- Blog Slug -->
                            <div class="col-md-12 mb-3">
                                <label>Blog Slug</label>
                                <input type="text" name="slug" id="slug" class="form-control"
                                       placeholder="example-blog-title" required>
                                <small class="text-muted">
                                    Example: example-blog-title
                                </small>
                            </div>
                            
                            <!-- H1 Title -->
                            <div class="col-md-12 mb-3">
                                <label>H1 Title</label>
                                <input type="text" name="h1_title" id="h1_title" class="form-control">
                            </div>
                            
                            <!-- Meta Title -->
                            <div class="col-md-12 mb-3">
                                <label>Meta Title</label>
                                <input type="text" name="meta_title" id="meta_title" class="form-control" maxlength="70">
                                <small class="text-muted">Recommended: 50-60 characters</small>
                            </div>
                            
                            <!-- Meta Description -->
                            <div class="col-md-12 mb-3">
                                <label>Meta Description</label>
                                <textarea name="meta_description"
                                          id="meta_description"
                                          class="form-control"
                                          rows="3"
                                          maxlength="160"></textarea>
                                <small class="text-muted">Recommended: 150-160 characters</small>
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
                            
                            <div class="col-md-6 mb-3">
                                <label>Blog Read Time</label>
                                <input type="number" name="read_time" class="form-control" required min="1">
                            </div>
                            <!-- Short Description -->
                            <!--<div class="col-md-12 mb-3">-->
                            <!--    <label>Short Description</label>-->
                            <!--    <textarea name="short_desc" class="form-control" rows="3"></textarea>-->
                            <!--</div>-->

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

                        <button type="button" class="btn btn-info me-2" id="previewBtn">
                        Preview
                        </button>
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
            
            
<div id="previewModal"
     style="display:none;
            position:fixed;
            top:0;
            left:0;
            width:100%;
            height:100%;
            background:rgba(0,0,0,0.7);
            z-index:9999;
            overflow:auto;">

    <div style="background:#fff;
                width:90%;
                max-width:1000px;
                margin:40px auto;
                padding:20px;
                border-radius:10px;
                position:relative;">

        <button type="button"
                id="closePreview"
                style="position:absolute;
                       right:15px;
                       top:10px;
                       border:none;
                       background:red;
                       color:#fff;
                       padding:5px 10px;
                       cursor:pointer;">

            X

        </button>

        <h3 id="previewTitle"></h3>

        <hr>

        <div id="previewContent" class="blog-content"></div>

    </div>

</div>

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

let editorInstance;

class MyUploadAdapter {

    constructor(loader) {
        this.loader = loader;
    }

    upload() {

        return this.loader.file.then(file => {

            return new Promise((resolve, reject) => {

                const data = new FormData();

                data.append('upload', file);

                fetch('/awedience/Adminto/blog_content_image_upload.php', {

                    method: 'POST',
                    body: data

                })

                .then(response => response.json())

                .then(result => {

                    if (result.url) {

                        resolve({
                            default: result.url
                        });

                    } else {

                        reject('Upload failed');

                    }

                })

                .catch(error => {

                    reject(error);

                });

            });

        });

    }
}

function MyCustomUploadAdapterPlugin(editor) {

    editor.plugins.get('FileRepository').createUploadAdapter = loader => {

        return new MyUploadAdapter(loader);

    };
}

ClassicEditor
.create(document.querySelector('#blog_content'), {

    extraPlugins: [MyCustomUploadAdapterPlugin],
image: {
        toolbar: [
            'imageTextAlternative',     // alt text
            '|',
            'imageStyle:inline',
            'imageStyle:block',
            'imageStyle:side',
            '|',
            'resizeImage'
        ],

        resizeOptions: [
            {
                name: 'resizeImage:original',
                label: 'Original',
                value: null
            },
            {
                name: 'resizeImage:50',
                label: '50%',
                value: '50'
            },
            {
                name: 'resizeImage:75',
                label: '75%',
                value: '75'
            }
        ],

        resizeUnit: '%'
    },
    toolbar: {
            items: [
                'undo', 'redo',
                '|',
                'heading',
                '|',
                'bold', 'italic', 
                'underline', 'strikethrough',
                '|',
                'fontSize', 'fontFamily', 
                'fontColor', 'fontBackgroundColor',
                '|',
                'link',
                'bulletedList',
                'numberedList',
                'todoList',
                '|',
                'outdent',
                'indent',
                '|',
                'alignment',
                '|',
                'insertTable',
                'blockQuote',
                'codeBlock',
                'horizontalLine',
                '|',
                'imageUpload',
                'mediaEmbed',
                '|',
                'specialCharacters',
                'removeFormat',
                'sourceEditing'
            ],
        }

})

.then(editor => {

    editorInstance = editor;

})

.catch(error => {

    console.error(error);

});

/* FORM SUBMIT */

document.querySelector('form').addEventListener('submit', function () {

    document.querySelector('#blog_content').value =
        editorInstance.getData();

});

/* PREVIEW */

document.getElementById('previewBtn').addEventListener('click', function () {

    document.getElementById('previewTitle').innerHTML =
        document.querySelector('[name="short_title"]').value;

    document.getElementById('previewContent').innerHTML =
        editorInstance.getData();

    document.getElementById('previewModal').style.display = 'block';

});

/* CLOSE PREVIEW */

document.getElementById('closePreview').addEventListener('click', function () {

    document.getElementById('previewModal').style.display = 'none';

});



</script>