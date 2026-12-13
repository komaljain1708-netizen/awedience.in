<?php 
include('includes/connect.php');

include('partials/html.php'); ?>

<head>
    <?php $title = "Add Testimonial"; include('partials/title-meta.php'); ?>
    <?php include('partials/head-css.php'); ?>
</head>

<body>
    <!-- Begin page -->
    <div class="wrapper">

        <?php $title = "Add Testimonial"; include('partials/menu.php'); ?>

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
                    <h4 class="card-title">Add Testimonial</h4>
                </div>

                <div class="card-body">

                    <form action="testimonial_insert.php" method="POST">

                        <div class="row">

                            <!-- User -->
                            <div class="col-md-6 mb-3">
                                <label>User <span class="text-danger">*</span></label>
                                <select name="user_id" class="form-control" required>
                                    <option value="">Select User</option>
                                    <?php
                                    $user = mysqli_query($dbc,"SELECT id, username, email FROM signup WHERE delete_status = 0 ORDER BY username ASC");
                                    while($u = mysqli_fetch_assoc($user)){
                                        echo '<option value="'.$u['id'].'">'.htmlspecialchars($u['username']).' ('.$u['email'].')</option>';
                                    }
                                    ?>
                                </select>
                            </div>

                            <!-- Content Type -->
                            <div class="col-md-6 mb-3">
                                <label>Content Type</label>
                                <select name="watch_type" class="form-control">
                                    <option value="movie">Movie</option>
                                    <option value="series">Series</option>
                                </select>
                            </div>

                            <!-- Content Name -->
                            <div class="col-md-6 mb-3">
                                <label>Content Name or Description</label>
                                <input type="text" name="content_name" class="form-control" placeholder="e.g., Movie name, Series name, etc.">
                                <input type="hidden" name="watch_id" value="0">
                            </div>

                            <!-- Status -->
                            <div class="col-md-6 mb-3">
                                <label>Status</label>
                                <select name="status" class="form-control">
                                    <option value="1">Active</option>
                                    <option value="0">Inactive</option>
                                </select>
                            </div>

                            <!-- Testimonial -->
                            <div class="col-md-12 mb-3">
                                <label>Testimonial <span class="text-danger">*</span></label>
                                <textarea name="testimonial" class="form-control" rows="5" required placeholder="Enter the testimonial text"></textarea>
                            </div>

                        </div>

                        <input type="submit" name="submit" value="Save Testimonial" class="btn btn-primary">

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
