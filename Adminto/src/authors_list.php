<?php
include('includes/connect.php');

$sql = "SELECT 
    ba.id,
    ba.display_name,
    ba.first_name,
    ba.last_name,
    ba.email_id,
    ba.country,
    ba.gender,
    ba.profile_img,
    ba.added_date,
    COUNT(DISTINCT b.id) as total_blogs,
    COUNT(DISTINCT bl.id) as total_likes
FROM blog_author ba
LEFT JOIN blog b ON ba.id = b.blog_author_id
LEFT JOIN blog_likes bl ON b.id = bl.blog_id
GROUP BY ba.id
ORDER BY ba.id DESC";
$res = mysqli_query($dbc, $sql);

include('partials/html.php');
?>

<head>
    <?php $title = "Authors"; include('partials/title-meta.php'); ?>
    <?php include('partials/head-css.php'); ?>
</head>

<body>
    <div class="wrapper">
        <?php $title = "Authors"; include('partials/menu.php'); ?>

        <div class="page-content">
            <div class="page-container">
                <div class="container-fluid">
                    <div class="row">
                        <div class="col-12">
                            <div class="card">
                                <div class="card-header d-flex justify-content-between align-items-center">
                                    <h4 class="card-title">Authors</h4>
                                    <a href="author_add.php" class="btn btn-primary btn-sm">Add Author</a>
                                </div>
                                <div class="card-body">
                                    <div class="table-responsive">
                                        <table class="table table-bordered table-hover">
                                            <thead class="table-light">
                                                <tr>
                                                    <th>ID</th>
                                                    <th>Image</th>
                                                    <th>Name</th>
                                                    <th>Email</th>
                                                    <th>Country</th>
                                                    <th>Gender</th>
                                                    <th>Total Blogs</th>
                                                    <th>Total Likes</th>
                                                    <th>Added Date</th>
                                                    <th width="240">Action</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php if(mysqli_num_rows($res) > 0){
                                                    while($row = mysqli_fetch_assoc($res)){
                                                ?>
                                                <tr>
                                                    <td><?php echo $row['id']; ?></td>
                                                    <td>
                                                        <?php if(!empty($row['profile_img'])) { ?>
                                                            <img src="src/uploads/blog/<?php echo htmlspecialchars($row['profile_img']); ?>" width="70" alt="Author Image">
                                                        <?php } ?>
                                                    </td>
                                                    <td><?php echo htmlspecialchars($row['display_name'] ?: trim($row['first_name'] . ' ' . $row['last_name'])); ?></td>
                                                    <td><?php echo htmlspecialchars($row['email_id']); ?></td>
                                                    <td><?php echo htmlspecialchars($row['country']); ?></td>
                                                    <td><?php echo htmlspecialchars($row['gender']); ?></td>
                                                    <td><span class="badge bg-info"><?php echo $row['total_blogs']; ?></span></td>
                                                    <td><span class="badge bg-success"><?php echo $row['total_likes']; ?></span></td>
                                                    <td><?php echo date('d-m-Y', strtotime($row['added_date'])); ?></td>
                                                    <td>
                                                        <a href="blog_list.php?author_id=<?php echo $row['id']; ?>" class="btn btn-sm btn-info" title="View Blogs">
                                                            <i class="ti ti-file-text"></i> Blogs
                                                        </a>
                                                        <a href="author_edit.php?id=<?php echo $row['id']; ?>" class="btn btn-sm btn-primary">Edit</a>
                                                        <a href="author_delete.php?id=<?php echo $row['id']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure you want to delete this author?');">Delete</a>
                                                    </td>
                                                </tr>
                                                <?php }
                                                } else { ?>
                                                <tr>
                                                    <td colspan="10" class="text-center">No authors found.</td>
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
            <?php include('partials/footer.php'); ?>
        </div>
    </div>
    <?php include('partials/customizer.php'); ?>
    <?php include('partials/footer-scripts.php'); ?>
</body>
</html>
