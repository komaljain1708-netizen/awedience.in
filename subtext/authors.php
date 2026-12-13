<?php
session_start();
$title = "Authors - Awedience";

include('config.php');
include('header.php');
function authorSlug($name)
{
    $name = strtolower(trim($name));
    $name = preg_replace('/[^a-z0-9]+/', '-', $name);
    return trim($name, '-');
}

$user_id = $_SESSION['id'] ?? 0;

/* -----------------------------
   SEARCH + AUTHOR QUERY
------------------------------*/
$search = "";

$sql = "SELECT a.*, 
        COALESCE(author_blogs.blog_count, 0) AS blog_count, 
        COALESCE(author_likes.total_likes, 0) AS total_likes 
    FROM blog_author a 
    LEFT JOIN (
        SELECT blog_author_id, COUNT(*) AS blog_count 
        FROM blog 
        WHERE status = 1 
        GROUP BY blog_author_id
    ) AS author_blogs ON author_blogs.blog_author_id = a.id 
    LEFT JOIN (
        SELECT b.blog_author_id, COUNT(l.id) AS total_likes 
        FROM blog b 
        JOIN blog_likes l ON l.blog_id = b.id 
        WHERE b.status = 1 
        GROUP BY b.blog_author_id
    ) AS author_likes ON author_likes.blog_author_id = a.id 
    WHERE 1";

if (!empty($_GET['search'])) {
    $search = mysqli_real_escape_string($conn, $_GET['search']);
    $sql .= " AND a.display_name LIKE '%$search%'";
}

$sql .= " ORDER BY a.id DESC";

$result = mysqli_query($conn, $sql);

/* Featured Authors */
$featured_authors = mysqli_query($conn,
    "SELECT id, display_name, profile_img, first_name, last_name FROM blog_author ORDER BY id DESC LIMIT 10"
);
?>

<main class="container mt-5 py-3">

<!-- ================= BLOG MENU ================= -->
 <section class="blogs-header d-flex" id="blog">
        <!--<ul class="nav nav-pills mb-3 col-5" id="pills-tab" role="tablist">-->
        <!--  <li class="nav-item" role="presentation">-->
        <!--    <a href="./" class="nav-link">Subtext</a>-->
        <!--  </li>-->
        <!--  <li class="nav-item" role="presentation">-->
        <!--    <a href="./authors.php" class="nav-link active">Authors</a>-->
        <!--  </li>-->
        <!--</ul>-->
        
        <ul class="nav nav-pills mb-3 col-5" id="pills-tab" role="tablist">
            <li class="nav-item p-0" >
              <button  class="nav-link" >
                 <a href="./" >Articles</a>
              </button>
            </li>
            <li class="nav-item  p-0" >
             <button  class="nav-link active"  >
                <a href="./authors.php">Authors</a>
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


<section class="featured-authors-section">
  <aside class="author-sidebar">
    <!-- <div class="author-panel-card search-authors">
      <div class="search-container">
        <input
          type="text"
          name="search"
          class="search-input"
          placeholder="Search authors"
          aria-label="Search authors"
          value="<?= htmlspecialchars($search); ?>"
        />
        <button class="search-btn" aria-label="Search">
          <img src="../src/images/icon/FiSearch.svg" alt="Search" />
        </button>
      </div>
    </div> -->

    <!--<div class="author-panel-card">-->
    <!--  <h2 class="section-title">Featured Authors</h2>-->
    <!--  <div class="swiper mySwiper swiper-initialized swiper-horizontal swiper-backface-hidden">-->
    <!--    <div class="swiper-wrapper">-->
          <?php
        //   while($author = mysqli_fetch_assoc($featured_authors)) {
        //       $display_name = trim($author['display_name'] ?: trim($author['first_name'] . ' ' . $author['last_name']));
        //       $author_handle = strtolower(str_replace(' ', '', $display_name));
        //      $author_image = !empty($author['profile_img']) ? '../Adminto/src/src/uploads/blog/' . htmlspecialchars($author['profile_img']) : '../src/images/placeholder.jpg';
          ?>
    <!--      <div class="author-card swiper-slide">-->
    <!--        <a href="./authors_details.php?id=<?= $author['id']; ?>">-->
    <!--          <div class="author-image">-->
    <!--            <img src="<?= $author_image ?>" alt="<?= htmlspecialchars($display_name) ?>" />-->
    <!--          </div>-->
    <!--          <h3 class="author-card-name"><?= htmlspecialchars($display_name); ?></h3>-->
    <!--          <p class="author-list-handle">@<?= htmlspecialchars($author_handle); ?></p>-->
    <!--        </a>-->
    <!--      </div>-->
       <?php //} ?>
    <!--    </div>-->
    <!--  </div>-->
    <!--</div>-->
</section>
<section class="favourite-authors-section">
    <div class="author-panel-card">
      <h2 class="section-title">Favourite Authors</h2>
      <div class="swiper mySwiper">
        <div class="swiper-wrapper">
          <?php
          if ($user_id) {
              $favourite_authors = get_user_favorite_authors($user_id);
              if (mysqli_num_rows($favourite_authors) === 0) {
                //   $favourite_authors = mysqli_query($conn,
                //       "SELECT id, display_name, profile_img, first_name, last_name 
                //       FROM blog_author 
                //       ORDER BY RAND() 
                //       LIMIT 8");
              }
          } else {
            //   $favourite_authors = mysqli_query($conn,
            //       "SELECT id, display_name, profile_img, first_name, last_name 
            //       FROM blog_author 
            //       ORDER BY RAND() 
            //       LIMIT 8");
          }

          while($author = mysqli_fetch_assoc($favourite_authors)) {
              $display_name = trim($author['display_name'] ?: trim($author['first_name'] . ' ' . $author['last_name']));
              $author_handle = strtolower(str_replace(' ', '', $display_name));
              $author_image = !empty($author['profile_img']) ? '../Adminto/src/src/uploads/blog/' . htmlspecialchars($author['profile_img']) : '../src/images/placeholder.jpg';
          ?>
          <div class="author-card swiper-slide">
            <!--<a href="./authors_details.php?id=<?= $author['id']; ?>">-->
            <a href="/subtext/authors/<?= authorSlug($display_name) ?>-<?= $author['id']; ?>">
              <div class="author-image">
                <img src="<?= $author_image ?>" alt="<?= htmlspecialchars($display_name) ?>" />
              </div>
              <h3 class="author-card-name"><?= htmlspecialchars($display_name); ?></h3>
              <p class="author-list-handle">@<?= htmlspecialchars($author_handle); ?></p>
            </a>
          </div>
          <?php } ?>
        </div>
      </div>
    </div>
  </aside>
</section>
  <div class="author-main">
    <section class="all-authors-section">
      <h2 class="section-title">All Authors</h2>
      <div class="authors-list mb-4">

<?php if(mysqli_num_rows($result) > 0): ?>

<?php while($row = mysqli_fetch_assoc($result)): 
    $display_name = trim($row['display_name'] ?: trim($row['first_name'] . ' ' . $row['last_name']));
    $author_handle = strtolower(str_replace(' ', '', $display_name));
    $author_image = !empty($row['profile_img']) ? '../Adminto/src/src/uploads/blog/' . htmlspecialchars($row['profile_img']) : '../src/images/placeholder.jpg';
    $blog_count = intval($row['blog_count']);
    $total_likes = intval($row['total_likes']);
?>

<!--<a href="./authors_details.php?id=<?= $row['id']; ?>" class="author-item">-->
<a href="/subtext/authors/<?= authorSlug($display_name) ?>-<?= $row['id']; ?>" class="author-item">

<div class="author-list-image">
    <img src="<?= $author_image ?>" class="article-image"/>
</div>

<div class="author-list-info">
<h3 class="author-list-name">
<?= htmlspecialchars($display_name); ?>
</h3>

<p class="author-list-handle">
@<?= htmlspecialchars($author_handle); ?>
</p>
</div>

<div class="author-blog-count">
<?= $blog_count; ?> articles 
</div>

</a>

<?php endwhile; ?>

<?php else: ?>

<p>No authors found.</p>

<?php endif; ?>

</div>
</section>
  </div>
<!-- </section> -->

</main>

<?php include('footer.php'); ?>