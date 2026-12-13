<?php
include('includes/connect.php');
include('partials/html.php');
?>

<head>
    <?php $title = "Add Author"; include('partials/title-meta.php'); ?>
    <?php include('partials/head-css.php'); ?>
</head>

<body>
    <div class="wrapper">
        <?php $title = "Add Author"; include('partials/menu.php'); ?>

        <div class="page-content">
            <div class="page-container">
                <div class="container-fluid">
                    <div class="row">
                        <div class="col-12">
                            <div class="card">
                                <div class="card-header">
                                    <h4 class="card-title">Add Author</h4>
                                </div>
                                <div class="card-body">
                                    <form action="author_insert.php" method="POST" enctype="multipart/form-data">
                                        <div class="row">
                                            <div class="col-md-6 mb-3">
                                                <label>First Name</label>
                                                <input type="text" name="first_name" class="form-control" required>
                                            </div>
                                            <div class="col-md-6 mb-3">
                                                <label>Last Name</label>
                                                <input type="text" name="last_name" class="form-control">
                                            </div>
                                            <div class="col-md-6 mb-3">
                                                <label>Display Name</label>
                                                <input type="text" name="display_name" class="form-control" required>
                                            </div>
                                            <div class="col-md-6 mb-3">
                                                <label>Email</label>
                                                <input type="email" name="email_id" class="form-control">
                                            </div>
                                            <div class="col-md-6 mb-3">
                                                <label>Gender</label>
                                                <select name="gender" class="form-control">
                                                    <option value="">Select Gender</option>
                                                    <option value="Male">Male</option>
                                                    <option value="Female">Female</option>
                                                    <option value="Other">Other</option>
                                                </select>
                                            </div>
                                            <div class="col-md-6 mb-3">
                                                <label>Date of Birth</label>
                                                <input type="date" name="dob" class="form-control">
                                            </div>
                                            <div class="col-md-6 mb-3">
                                                <label>Country</label>
                                                <input type="text" name="country" class="form-control">
                                            </div>
                                            <div class="col-md-6 mb-3">
                                                <label>Profile Image</label>
                                                <input type="file" name="profile_img" class="form-control" accept="image/*">
                                            </div>
                                            <div class="col-md-6 mb-3">
                                                <label>Facebook URL</label>
                                                <input type="url" name="facebook" class="form-control">
                                            </div>
                                            <div class="col-md-6 mb-3">
                                                <label>Youtube URL</label>
                                                <input type="url" name="youtube" class="form-control">
                                            </div>
                                            <div class="col-md-6 mb-3">
                                                <label>Twitter URL</label>
                                                <input type="url" name="twitter" class="form-control">
                                            </div>
                                            <div class="col-md-6 mb-3">
                                                <label>Instagram URL</label>
                                                <input type="url" name="instagram" class="form-control">
                                            </div>
                                            <div class="col-md-6 mb-3">
                                                <label>Awedience URL</label>
                                                <input type="url" name="awedience" class="form-control">
                                            </div>
                                            <div class="col-md-6 mb-3">
                                                <label>Medium URL</label>
                                                <input type="url" name="medium" class="form-control">
                                            </div>
                                            <div class="col-md-6 mb-3">
                                                <label>Linkedin URL</label>
                                                <input type="url" name="linkedin" class="form-control">
                                            </div>
                                             <div class="col-md-12 mb-3 blog-content">
                                            <label>Author Bio</label>
                                            <textarea id="bio" name="bio"></textarea>
                                            </div>
                                        </div>
                                        <button type="submit" name="submit" class="btn btn-primary">Save Author</button>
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
     <script src="https://cdn.ckeditor.com/ckeditor5/39.0.1/classic/ckeditor.js"></script>
<script>
    ClassicEditor
.create(document.querySelector('#bio'), {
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
</script>
</body>
</html>
