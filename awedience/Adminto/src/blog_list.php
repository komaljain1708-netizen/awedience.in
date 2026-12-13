<?php 
include('includes/connect.php');

// Check if filtering by author
$author_id = isset($_GET['author_id']) ? (int)$_GET['author_id'] : 0;
$author_name = '';

if($author_id > 0) {
    // Get author name
    $author_result = mysqli_query($dbc, "SELECT display_name FROM blog_author WHERE id = $author_id LIMIT 1");
    if($author_result && mysqli_num_rows($author_result) > 0) {
        $author_row = mysqli_fetch_assoc($author_result);
        $author_name = $author_row['display_name'];
    }
    
    $sql = "SELECT b.*, 
    a.display_name AS author_name, 
    c.name AS category_name
    FROM blog b
    LEFT JOIN blog_author a ON b.blog_author_id = a.id
    LEFT JOIN blog_category c ON b.category_id = c.id
    WHERE b.blog_author_id = $author_id
    ORDER BY b.id DESC";
} else {
    $sql = "SELECT b.*, 
    a.display_name AS author_name, 
    c.name AS category_name
    FROM blog b
    LEFT JOIN blog_author a ON b.blog_author_id = a.id
    LEFT JOIN blog_category c ON b.category_id = c.id
    ORDER BY b.id DESC";
}

$res = mysqli_query($dbc, $sql);

include('partials/html.php'); 
?>

<head>
<?php 
$title = ($author_id > 0 && !empty($author_name)) ? "Blogs by " . htmlspecialchars($author_name) : "Blog List"; 
include('partials/title-meta.php'); 
?>
<?php include('partials/head-css.php'); ?>
</head>

<body>

<div class="wrapper">

<?php 
$title = ($author_id > 0 && !empty($author_name)) ? "Blogs by " . htmlspecialchars($author_name) : "Blog List"; 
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
<h4 class="card-title"><?php echo ($author_id > 0 && !empty($author_name)) ? "Blogs by " . htmlspecialchars($author_name) : "Blog List"; ?></h4>
<?php if($author_id > 0) { ?>
<a href="blog_list.php" class="btn btn-sm btn-secondary mt-2">View All Blogs</a>
<?php } ?>
</div>

<a href="blog_add.php" class="btn btn-primary btn-sm">
Add Blog
</a>

</div>

<div class="card-body">

<div class="table-responsive">

<table class="table table-bordered table-hover">

<thead class="table-light">
<tr>
<th>ID</th>
<th>Image</th>
<th>Title</th>
<th>Author</th>
<th>Category</th>
<th>Date</th>
<th>Status</th>
<th width="150">Action</th>
</tr>
</thead>

<tbody>

<?php
if(mysqli_num_rows($res) > 0){

while($row = mysqli_fetch_assoc($res)){
?>

<tr>

<td><?php echo $row['id']; ?></td>

<td>
<?php if($row['blog_image'] != ''){ ?>
<img src="./src/uploads/blog/<?php echo $row['blog_image']; ?>" width="70">
<?php } ?>
</td>

<td><?php echo $row['short_title']; ?></td>

<td><?php echo $row['author_name']; ?></td>

<td><?php echo $row['category_name']; ?></td>

<td><?php echo date("d-m-Y", strtotime($row['blog_date'])); ?></td>

<td>

<?php if($row['status']==1){ ?>

<span class="badge bg-success">Active</span>

<?php } else { ?>

<span class="badge bg-danger">Inactive</span>

<?php } ?>

</td>

<td>

<a href="blog_edit.php?id=<?php echo $row['id']; ?>" 
class="btn btn-sm btn-primary">
Edit
</a>

<a href="blog_delete.php?id=<?php echo $row['id']; ?>" 
class="btn btn-sm btn-danger"
onclick="return confirm('Are you sure to delete?')">
Delete
</a>

</td>

</tr>

<?php
}
}
?>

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