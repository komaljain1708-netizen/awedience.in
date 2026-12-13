<?php
include('config.php');

/* ================= GET AUTHOR ================= */
$author_id = isset($_GET['author_id']) ? (int)$_GET['author_id'] : 0;

/* ================= AUTHOR DATA ================= */
$author_sql = "SELECT * FROM blog_author WHERE id = $author_id LIMIT 1";
$author_q = mysqli_query($conn,$author_sql);
$author = mysqli_fetch_assoc($author_q);

if(!$author){
    die("Author not found");
}

$title = $author['display_name']." : Subtext";
include('header.php');
?>

<main class="container pb-5 pt-0">
<section class="blogs-header" id="blog">

<div class="blog-hero">
<div class="hero-actions d-flex justify-content-between">

<button aria-label="back" class="btn btn-link text" onclick="history.back()">
<svg xmlns="http://www.w3.org/2000/svg" width="16" height="16"
fill="var(--text)" class="bi bi-arrow-left-short" viewBox="0 0 16 16">
<path fill-rule="evenodd"
d="M12 8a.5.5 0 0 1-.5.5H5.707l2.147 2.146a.5.5 0 0 1-.708.708l-3-3a.5.5 0 0 1 0-.708l3-3a.5.5 0 1 1 .708.708L5.707 7.5H11.5a.5.5 0 0 1 .5.5"/>
</svg>
back
</button>

</div>
</div>

<!-- ================= AUTHOR NAME ================= -->
<article class="mt-3">

<div class="d-flex justify-content-between align-items-center mb-3">
<h5 style="color: #fff;display: block;width: 100%;" class="mb-0">
<?php echo htmlspecialchars($author['display_name']); ?>
</h5>

<a href="../blog/authors_details.php?id=<?php echo urlencode($author_id); ?>">
All Subtext
</a>
</div>

<div class="d-grid gap-3" id="relatedBlogs">

<?php
/* ================= BLOG LIST ================= */
$blog_sql = "
SELECT b.*, a.display_name, a.profile_img
FROM blog b
LEFT JOIN blog_author a ON a.id = b.blog_author_id
WHERE b.blog_author_id = $author_id
AND b.status = 1
ORDER BY b.id DESC";

$blog_q = mysqli_query($conn,$blog_sql);

while($blog = mysqli_fetch_assoc($blog_q)){

$words = str_word_count(strip_tags($blog['short_desc']));
$read_time = ceil($words/200);
?>

<div class="mt-2">
<article class="article-card p-2">

<div class="gap-3">

<div class="article-content">
<h3 class="article-title">
<!--<a href="blog_details.php?id=<?php echo $blog['id']; ?>">-->
<a href="<?php echo htmlspecialchars(blog_url($blog)); ?>">
<?php echo htmlspecialchars($blog['short_title']); ?>
</a>
</h3>


</div>

<div>
<img
src="/Adminto/src/src/uploads/<?php echo $blog['blog_image']; ?>"
alt="<?php echo htmlspecialchars($blog['short_title']); ?>"
class="article-image"
/>
</div>

</div>

<div class="article-meta d-flex align-items-center justify-content-between pt-2">

<div class="article-author d-flex align-items-center gap-2">
<img
src="/Adminto/src/src/uploads/<?php echo $blog['profile_img']; ?>"
class="article-author-avatar"
/>

<span class="article-author-name">
<?php echo htmlspecialchars($blog['display_name']); ?>
</span>
</div>

<span class="article-read-time">
<?php echo $blog['read_time']; ?> min read
</span>

</div>

</article>
</div>

<?php } ?>

</div>
</article>

</section>
</main>
<?php include('footer.php'); ?>