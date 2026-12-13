<?php 
include('includes/connect.php');

// Check for author_id filter
$author_id = isset($_GET['author_id']) && $_GET['author_id'] > 0 ? (int)$_GET['author_id'] : 0;
$author_name = '';

if($author_id > 0){
    $author_q = mysqli_query($dbc, "SELECT display_name FROM blog_author WHERE id = '$author_id'");
    if($a = mysqli_fetch_assoc($author_q)){
        $author_name = $a['display_name'];
    }
}

include('partials/html.php'); ?>

<head>
<?php 
$title = ($author_id > 0 && !empty($author_name)) ? "Testimonials by " . htmlspecialchars($author_name) : "Testimonial List"; 
include('partials/title-meta.php'); 
?>
<?php include('partials/head-css.php'); ?>
</head>

<body>

<div class="wrapper">

<?php 
$title = ($author_id > 0 && !empty($author_name)) ? "Testimonials by " . htmlspecialchars($author_name) : "Testimonial List"; 
include('partials/menu.php'); 
?>

<div class="page-content">

<div class="page-container">

<div class="container-fluid">

<!-- Page Title -->
<div class="row">
<div class="col-12">

<div class="card">

<div class="card-header d-flex justify-content-between align-items-center">
<div>
<h4 class="card-title"><?php echo ($author_id > 0 && !empty($author_name)) ? "Testimonials by " . htmlspecialchars($author_name) : "Testimonial List"; ?></h4>
<?php if($author_id > 0) { ?>
<a href="testimonial_list.php" class="btn btn-sm btn-secondary mt-2">View All Testimonials</a>
<?php } ?>
</div>

<a href="testimonial_add.php" class="btn btn-primary btn-sm">
Add Testimonial
</a>

</div>

<div class="card-body">

    <div class="table-responsive">
        <table id="example" class="table table-striped table-bordered dt-responsive nowrap" cellspacing="0" width="100%">

            <thead>
                <tr>
                    <th>ID</th>
                    <th>User</th>
                    <th>Testimonial</th>
                    <th>Content Type</th>
                    <th>Status</th>
                    <th style="width:240px">Action</th>
                </tr>
            </thead>

            <tbody>
                <?php 
                
                $sql = "SELECT ut.*, u.username, u.email
                        FROM user_testimonial ut
                        LEFT JOIN signup u ON ut.user_id = u.id
                        ORDER BY ut.id DESC";
                
                $res = mysqli_query($dbc, $sql);
                
                while($row = mysqli_fetch_assoc($res)){ 
                    // Extract content name from testimonial if it starts with "About: "
                    $content_name = '';
                    $display_testimonial = $row['testimonial'];
                    if (strpos($row['testimonial'], 'About: ') === 0) {
                        $lines = explode("\n\n", $row['testimonial'], 2);
                        if (count($lines) >= 2) {
                            $content_name = str_replace('About: ', '', $lines[0]);
                            $display_testimonial = $lines[1];
                        }
                    }
                ?>

                <tr>
                    <td><?php echo $row['id']; ?></td>
                    <td>
                        <small>
                            <strong><?php echo htmlspecialchars($row['username'] ?? 'Unknown'); ?></strong><br>
                            <?php echo htmlspecialchars($row['email'] ?? ''); ?>
                        </small>
                    </td>
                    <td>
                        <small><?php echo substr(htmlspecialchars($display_testimonial), 0, 50) . (strlen($display_testimonial) > 50 ? '...' : ''); ?></small>
                    </td>
                    <td>
                        <span class="badge bg-info text-dark"><?php echo ucfirst($row['watch_type']); ?></span>
                        <?php if (!empty($content_name)): ?>
                        <br><small class="text-muted"><?php echo htmlspecialchars($content_name); ?></small>
                        <?php endif; ?>
                    </td>
                    <td>
                        <?php if($row['status'] == 'active'){ ?>
                            <span class="badge bg-success">Active</span>
                        <?php } else { ?>
                            <span class="badge bg-danger">Inactive</span>
                        <?php } ?>
                    </td>
                    <td>
                        <div class="btn-group" role="group">
                            <a href="testimonial_edit.php?id=<?php echo $row['id']; ?>" class="btn btn-sm btn-warning">
                                <i class="mdi mdi-pencil"></i> Edit
                            </a>
                            <a href="testimonial_delete.php?id=<?php echo $row['id']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure?')">
                                <i class="mdi mdi-delete"></i> Delete
                            </a>
                        </div>
                    </td>
                </tr>

                <?php } ?>
            </tbody>

        </table>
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

<script src="plugins/datatables/jquery.dataTables.min.js"></script>
<script src="plugins/datatables/dataTables.bootstrap5.min.js"></script>

<script type="text/javascript">
    $(function() {
        $('#example').DataTable();
    });
</script>

</body>

</html>
