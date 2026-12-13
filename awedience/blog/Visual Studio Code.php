<?php
$title = "The Dark Knight: Blog";

include('config.php');
include('header.php');

/* -----------------------------
   SEARCH + AUTHOR QUERY
------------------------------*/
$search = "";

$sql = "SELECT * FROM blog_author WHERE 1";

if (!empty($_GET['search'])) {
    $search = mysqli_real_escape_string($conn, $_GET['search']);
    $sql .= " AND display_name LIKE '%$search%'";
}

$sql .= " ORDER BY id DESC";

$result = mysqli_query($conn, $sql);

/* Featured Authors */
$featured = mysqli_query($conn,
    "SELECT * FROM blog_author ORDER BY id DESC LIMIT 10"
);
?>

<main class="container mt-5 py-3">

<!-- ================= BLOG MENU ================= -->
 <section class="blogs-header d-flex" id="blog">
        <ul class="nav nav-pills mb-3 col-5" id="pills-tab" role="tablist">
          <li class="nav-item align-self-end" role="presentation">
            <button
              class="nav-link pb-0" 
            >
              <a href="./" class="nav-link pb-0">Blogs</a>
            </button>
          </li>
          <li class="nav-item align-self-end" role="presentation">
            <button
              class="nav-link active pb-0" 
            >
              <a href="./authors.php" class="nav-link pb-0"></a>Authors</a>
            </button>
          </li>
        </ul>
      </section>


<!-- ================= SEARCH ================= -->
<section class="search-authors">
<form method="GET">
<div class="search-container">

<input
type="text"
name="search"
class="search-input"
placeholder="Search Authors"
value="<?= htmlspecialchars($search); ?>"
/>

<button class="search-btn">
<img src="../src/images/icon/FiSearch.svg" alt="Search" />
</button>

</div>
</form>
</section>


<!-- ================= FEATURED AUTHORS ================= -->
<!-- Featured Authors Section -->
<section class="featured-authors-section">
  <h2 class="section-title">Featured Authors</h2>

  <div class="swiper mySwiper">
    <div class="swiper-wrapper">

<?php
// featured authors (latest 10 example)
$featured = mysqli_query($conn,
"SELECT id, display_name, profile_img 
 FROM blog_author 
 ORDER BY id DESC 
 LIMIT 10");

while($author = mysqli_fetch_assoc($featured)) {
?>

      <div class="author-card swiper-slide">
        <a href="./authors_details.php?id=<?= $author['id']; ?>">
          <span class="author-image">
              <img src="../Adminto/src/src/uploads/<?php echo $author['profile_img']; ?>"
           </span>
          <h3 class="author-card-name">
            <?= $author['display_name']; ?>
          </h3>
        </a>
      </div>

<?php } ?>

    </div>
  </div>
</section>

<!-- Favourite Authors Section -->
<section class="favourite-authors-section">
  <h2 class="section-title">Favourite Authors</h2>

  <div class="swiper mySwiper">
    <div class="swiper-wrapper">

<?php
// example: oldest authors or random
$favourite = mysqli_query($conn,
"SELECT id, display_name, profile_img 
 FROM blog_author 
 ORDER BY RAND()
 LIMIT 8");

while($author = mysqli_fetch_assoc($favourite)) {
?>

      <div class="author-card swiper-slide">

        <a href="./authors_details.php?id=<?= $author['id']; ?>">

          <span class="author-image">
                  <img src="../Adminto/src/src/uploads/<?php echo $author['profile_img']; ?>"

          </span>

          <h3 class="author-card-name">
            <?= $author['display_name']; ?>
          </h3>

        </a>

      </div>

<?php } ?>

    </div>
  </div>
</section>



<!-- ================= ALL AUTHORS ================= -->
<section class="all-authors-section">
<h2 class="section-title">All Authors</h2>

<div class="authors-list mb-4">

<?php if(mysqli_num_rows($result) > 0): ?>

<?php while($row = mysqli_fetch_assoc($result)): ?>

<a href="./authors_details.php?id=<?= $row['id']; ?>" class="author-item">

<div class="author-list-image">
    <img src="../Adminto/src/src/uploads/<?php echo $row['profile_img']; ?>"
    class="article-image"/>
</div>

<div class="author-list-info">
<h3 class="author-list-name">
<?= htmlspecialchars($row['display_name']); ?>
</h3>

<p class="author-list-handle">
@<?= strtolower(str_replace(' ','',$row['display_name'])); ?>
</p>
</div>

<div class="author-blog-count">
<?= rand(1,10); ?> blogs
</div>

</a>

<?php endwhile; ?>

<?php else: ?>

<p>No authors found.</p>

<?php endif; ?>

</div>
</section>

</main>

<?php include('footer.php'); ?>