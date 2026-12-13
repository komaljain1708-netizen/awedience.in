<?php 
include('includes/connect.php');

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($id <= 0) {
    header("Location: testimonial_list.php?error=Invalid testimonial ID");
    exit;
}

// Fetch testimonial
$sql = "SELECT * FROM user_testimonial WHERE id = '$id'";
$res = mysqli_query($dbc, $sql);
$testimonial = mysqli_fetch_assoc($res);

if (!$testimonial) {
    header("Location: testimonial_list.php?error=Testimonial not found");
    exit;
}

// Extract content name from testimonial if it starts with "About: "
$content_name = '';
if (strpos($testimonial['testimonial'], 'About: ') === 0) {
    $lines = explode("\n\n", $testimonial['testimonial'], 2);
    if (count($lines) >= 2) {
        $content_name = str_replace('About: ', '', $lines[0]);
        $testimonial['testimonial'] = $lines[1];
    }
}
$testimonial['content_name'] = $content_name;

include('partials/html.php'); ?>

<head>
    <?php $title = "Edit Testimonial"; include('partials/title-meta.php'); ?>
    <?php include('partials/head-css.php'); ?>
</head>

<body>
    <!-- Begin page -->
    <div class="wrapper">

        <?php $title = "Edit Testimonial"; include('partials/menu.php'); ?>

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
                    <h4 class="card-title">Edit Testimonial</h4>
                </div>

                <div class="card-body">

                    <form action="testimonial_update.php" method="POST">

                        <input type="hidden" name="id" value="<?php echo $id; ?>">

                        <div class="row">

                            <!-- User -->
                            <div class="col-md-6 mb-3">
                                <label>User <span class="text-danger">*</span></label>
                                <select name="user_id" class="form-control" required>
                                    <option value="">Select User</option>
                                    <?php
                                    $user = mysqli_query($dbc,"SELECT id, username, email FROM signup WHERE delete_status = 0 ORDER BY username ASC");
                                    while($u = mysqli_fetch_assoc($user)){
                                        $selected = ($u['id'] == $testimonial['user_id']) ? 'selected' : '';
                                        echo '<option value="'.$u['id'].'" '.$selected.'>'.htmlspecialchars($u['username']).' ('.$u['email'].')</option>';
                                    }
                                    ?>
                                </select>
                            </div>

                            <!-- Content Type -->
                            <div class="col-md-6 mb-3">
                                <label>Content Type</label>
                                <select name="watch_type" class="form-control">
                                    <option value="movie" <?php echo ($testimonial['watch_type'] == 'movie') ? 'selected' : ''; ?>>Movie</option>
                                    <option value="series" <?php echo ($testimonial['watch_type'] == 'series') ? 'selected' : ''; ?>>Series</option>
                                </select>
                            </div>

                            <!-- Content Name -->
                            <div class="col-md-6 mb-3">
                                <label>Content Name or Description</label>
                                <input type="text" name="content_name" class="form-control" placeholder="e.g., Movie name, Series name, etc." value="<?php echo htmlspecialchars($testimonial['content_name'] ?? ''); ?>">
                                <input type="hidden" name="watch_id" value="0">
                            </div>

                            <!-- Status -->
                            <div class="col-md-6 mb-3">
                                <label>Status</label>
                                <select name="status" class="form-control">
                                    <option value="1" <?php echo ($testimonial['status'] == 1) ? 'selected' : ''; ?>>Active</option>
                                    <option value="0" <?php echo ($testimonial['status'] == 0) ? 'selected' : ''; ?>>Inactive</option>
                                </select>
                            </div>

                            <!-- Testimonial -->
                            <div class="col-md-12 mb-3">
                                <label>Testimonial <span class="text-danger">*</span></label>
                                <textarea name="testimonial" class="form-control" rows="5" required><?php echo htmlspecialchars($testimonial['testimonial']); ?></textarea>
                            </div>

                        </div>

                        <button type="submit" name="submit" class="btn btn-primary">
                            Update Testimonial
                        </button>
                        <a href="testimonial_list.php" class="btn btn-secondary">Cancel</a>

                    </form>

                </div>
            </div>

        </div>
    </div>

</div>

</div>

</div>

</div>

<?php include('partials/footer.php'); ?>
<?php include('partials/footer-js.php'); ?>

</body>

</html>
