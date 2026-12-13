<?php 
ob_start();

include('includes/connect.php');

$id = $_GET['id'];

$sql = "SELECT * FROM blog WHERE id='$id'";
$res = mysqli_query($dbc,$sql);
$row = mysqli_fetch_assoc($res);

include('partials/html.php'); 
?>

<head>
<?php $title = "Edit Blog"; include('partials/title-meta.php'); ?>
<?php include('partials/head-css.php'); ?>
</head>

<body>
    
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

<form action="https://awedience.in/Adminto/src/blog_update.php" method="POST"
 enctype="multipart/form-data">
<input type="hidden" name="id" value="<?php echo $row['id']; ?>">

<div class="row">

<!-- Blog Title -->
<div class="col-md-12 mb-3">
<label>Blog Title</label>
<input type="text" name="short_title" class="form-control"
value="<?php echo $row['short_title']; ?>" required>
</div>

<!-- Blog Slug -->
<div class="col-md-12 mb-3">
    <label>Blog Slug</label>
    <input type="text" name="slug" class="form-control"
           value="<?php echo $row['slug']; ?>">
</div>

<!-- H1 Title -->
<div class="col-md-12 mb-3">
    <label>H1 Title</label>
    <input type="text" name="h1_title" class="form-control"
           value="<?php echo $row['h1_title']; ?>">
</div>

<!-- Meta Title -->
<div class="col-md-12 mb-3">
    <label>Meta Title</label>
    <input type="text" name="meta_title" class="form-control"
           value="<?php echo $row['meta_title']; ?>" maxlength="70">
</div>

<!-- Meta Description -->
<div class="col-md-12 mb-3">
    <label>Meta Description</label>
    <textarea name="meta_description"
              class="form-control"
              rows="4"
              maxlength="160"><?php echo $row['meta_description']; ?></textarea>
</div>

<!-- Author -->
<div class="col-md-6 mb-3">
<label>Author</label>
<select name="blog_author_id" class="form-control">

<option value="">Select Author</option>

<?php
$author = mysqli_query($dbc,"SELECT id,display_name FROM blog_author");
while($a = mysqli_fetch_assoc($author)){
$selected = ($a['id']==$row['blog_author_id']) ? "selected" : "";
echo '<option value="'.$a['id'].'" '.$selected.'>'.$a['display_name'].'</option>';
}
?>

</select>
</div>

<!-- Category -->
<div class="col-md-6 mb-3">
<label>Category</label>
<select name="category_id" class="form-control">

<option value="">Select Category</option>

<?php
$cat = mysqli_query($dbc,"SELECT id,name FROM blog_category");
while($c = mysqli_fetch_assoc($cat)){
$selected = ($c['id']==$row['category_id']) ? "selected" : "";
echo '<option value="'.$c['id'].'" '.$selected.'>'.$c['name'].'</option>';
}
?>

</select>
</div>

<!-- Blog Date -->
<div class="col-md-6 mb-3">
<label>Blog Date</label>
<input type="date" name="blog_date" class="form-control"
value="<?php echo $row['blog_date']; ?>">
</div>

<div class="col-md-6 mb-3">
<label>Blog Read Time</label>
<input type="number" name="read_time" class="form-control"
value="<?php echo $row['read_time']; ?>" required min="1">
</div>
<!-- Short Desc -->
<!--<div class="col-md-12 mb-3">-->
<!--<label>Short Description</label>-->
<!--<textarea name="short_desc" class="form-control" rows="3"><?php echo $row['short_desc']; ?></textarea>-->
<!--</div>-->

<!-- Blog Content -->
<div class="col-md-12 mb-3 blog-content">
<label>Blog Content</label>
<textarea id="blog_content" name="blog_content"><?php echo html_entity_decode($row['blog_content']); ?></textarea>
</div>


<!-- Image -->
<div class="col-md-6 mb-3">
<label>Blog Image</label>
<input type="file" name="blog_image" class="form-control">

<br>

<?php if($row['blog_image']!=''){ ?>

<img src="src/uploads/blog/<?php echo $row['blog_image']; ?>" width="120">
<?php } ?>

</div>

<!-- Status -->
<div class="col-md-6 mb-3">
<label>Status</label>
<select name="status" class="form-control">

<option value="1" <?php if($row['status']==1) echo "selected"; ?>>Active</option>
<option value="0" <?php if($row['status']==0) echo "selected"; ?>>Inactive</option>

</select>
</div>

</div>

<button type="button" class="btn btn-info me-2" id="previewBtn">
Preview
</button>

<button type="submit" name="update" class="btn btn-primary">
Update Blog
</button>

</form>

</div>
</div>
</div>
</div>

</div>
</div>

<!-- PREVIEW MODAL -->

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

</div>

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
                'bold', 'italic', 'underline', 'strikethrough',
                'fontSize', 'fontFamily', 'fontColor', 'fontBackgroundColor',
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
            shouldNotGroupWhenFull: true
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