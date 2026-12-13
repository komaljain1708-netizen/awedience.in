<?php
include('includes/connect.php');
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$res = mysqli_query($dbc, "SELECT * FROM blog_author WHERE id='$id' LIMIT 1");
$author = mysqli_fetch_assoc($res);
if(!$author){
    header('Location: authors_list.php');
    exit;
}
include('partials/html.php');
?>

<head>
    <?php $title = "Edit Author"; include('partials/title-meta.php'); ?>
    <?php include('partials/head-css.php'); ?>
</head>

<body>
    <div class="wrapper">
        <?php $title = "Edit Author"; include('partials/menu.php'); ?>

        <div class="page-content">
            <div class="page-container">
                <div class="container-fluid">
                    <div class="row">
                        <div class="col-12">
                            <div class="card">
                                <div class="card-header">
                                    <h4 class="card-title">Edit Author</h4>
                                </div>
                                <div class="card-body">
                                    <form action="author_update.php" method="POST" enctype="multipart/form-data">
                                        <input type="hidden" name="id" value="<?php echo $author['id']; ?>">
                                        <div class="row">
                                            <div class="col-md-6 mb-3">
                                                <label>First Name</label>
                                                <input type="text" name="first_name" class="form-control" value="<?php echo htmlspecialchars($author['first_name']); ?>" required>
                                            </div>
                                            <div class="col-md-6 mb-3">
                                                <label>Last Name</label>
                                                <input type="text" name="last_name" class="form-control" value="<?php echo htmlspecialchars($author['last_name']); ?>">
                                            </div>
                                            <div class="col-md-6 mb-3">
                                                <label>Display Name</label>
                                                <input type="text" name="display_name" class="form-control" value="<?php echo htmlspecialchars($author['display_name']); ?>" required>
                                            </div>
                                            <div class="col-md-6 mb-3">
                                                <label>Email</label>
                                                <input type="email" name="email_id" class="form-control" value="<?php echo htmlspecialchars($author['email_id']); ?>">
                                            </div>
                                            <div class="col-md-6 mb-3">
                                                <label>Gender</label>
                                                <select name="gender" class="form-control">
                                                    <option value="">Select Gender</option>
                                                    <option value="Male" <?php echo $author['gender'] === 'Male' ? 'selected' : ''; ?>>Male</option>
                                                    <option value="Female" <?php echo $author['gender'] === 'Female' ? 'selected' : ''; ?>>Female</option>
                                                    <option value="Other" <?php echo $author['gender'] === 'Other' ? 'selected' : ''; ?>>Other</option>
                                                </select>
                                            </div>
                                            <div class="col-md-6 mb-3">
                                                <label>Date of Birth</label>
                                                <input type="date" name="dob" class="form-control" value="<?php echo htmlspecialchars($author['dob']); ?>">
                                            </div>
                                            <div class="col-md-6 mb-3">
                                                <label>Country</label>
                                                <input type="text" name="country" class="form-control" value="<?php echo htmlspecialchars($author['country']); ?>">
                                            </div>
                                            <div class="col-md-6 mb-3">
                                                <label>Profile Image</label>
                                                <input type="file" name="profile_img" class="form-control" accept="image/*">
                                                <?php if(!empty($author['profile_img'])){ ?>
                                                    <img src="src/uploads/blog/<?php echo htmlspecialchars($author['profile_img']); ?>" width="120" class="mt-2" alt="Author Image">
                                                <?php } ?>
                                            </div>
                                            <div class="col-md-6 mb-3">
                                                <label>Facebook URL</label>
                                                <input type="url" name="facebook" class="form-control" value="<?php echo htmlspecialchars($author['facebook']); ?>">
                                            </div>
                                            <div class="col-md-6 mb-3">
                                                <label>Youtube URL</label>
                                                <input type="url" name="youtube" class="form-control" value="<?php echo htmlspecialchars($author['youtube']); ?>">
                                            </div>
                                            <div class="col-md-6 mb-3">
                                                <label>Twitter URL</label>
                                                <input type="url" name="twitter" class="form-control" value="<?php echo htmlspecialchars($author['twitter']); ?>">
                                            </div>
                                            <div class="col-md-6 mb-3">
                                                <label>Instagram URL</label>
                                                <input type="url" name="instagram" class="form-control" value="<?php echo htmlspecialchars($author['instagram']); ?>">
                                            </div>
                                            <div class="col-md-6 mb-3">
                                                <label>Awedience URL</label>
                                                <input type="url" name="awedience" class="form-control" value="<?php echo htmlspecialchars($author['awedience']); ?>">
                                            </div>                                            
                                            <div class="col-md-6 mb-3">
                                                <label>Medium URL</label>
                                                <input type="url" name="medium" class="form-control" value="<?php echo htmlspecialchars($author['medium']); ?>">
                                            </div>
                                            <div class="col-md-6 mb-3">
                                                <label>Linkedin URL</label>
                                                <input type="url" name="linkedin" class="form-control" value="<?php echo htmlspecialchars($author['linkedin']); ?>">
                                            </div>
                                            <!-- Blog Content -->
                                            <div class="col-md-12 mb-3 blog-content">
                                            <label>Author Bio</label>
                                            <textarea id="bio" name="bio"><?php echo html_entity_decode($author['bio']); ?></textarea>
                                            </div>
                                        </div>
                                        <button type="submit" name="submit" class="btn btn-primary">Update Author</button>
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
