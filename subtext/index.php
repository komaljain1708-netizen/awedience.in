<?php 
$title = "Blogs";
include('header.php'); 
include('config.php');

function blogImageUrl($path) {
    if (!$path) {
        return '../src/images/placeholder.jpg';
    }
    if (strpos($path, 'http') === 0 || strpos($path, '/') === 0) {
        return $path;
    }
    return '../Adminto/src/src/uploads/blog/' . ltrim($path, '/');
}

$query = "SELECT * FROM blog WHERE status = 1 ORDER BY blog_date DESC";
$result = mysqli_query($dbc, $query);

$blogsResult = executePreparedStatement($dbc, 
    "SELECT b.id, b.slug, b.short_title, b.short_desc, b.read_time, b.blog_image, b.blog_date, b.views, 
            ba.display_name as author_name, 
            COUNT(DISTINCT bl.id) as likes 
     FROM blog b 
     LEFT JOIN blog_author ba ON b.blog_author_id = ba.id 
     LEFT JOIN blog_likes bl ON b.id = bl.blog_id 
     WHERE b.status = 1 
     GROUP BY b.id 
     ORDER BY b.blog_date DESC", 
    [], ''
);

$allBlogs = [];
if ($blogsResult) {
    while ($row = $blogsResult->fetch_assoc()) {
        $allBlogs[] = $row;
    }
}

// $featuredBlog = [];
// if (!empty($allBlogs)) {
//     $featuredBlog = array_shift($allBlogs);
// }
?>

<main class="container blog-index-page mt-5 py-3">

  <!-- HEADER -->
   <section class="blogs-header" id="blog">
        <!--<ul class="nav nav-pills mb-3 col-5" id="pills-tab" role="tablist">-->
        <!--  <li class="nav-item align-self-end" role="presentation">-->
        <!--    <button class="nav-link active pb-0">-->
        <!--      <a href="./">Subtext</a>-->
        <!--    </button>-->
        <!--  </li>-->
        <!--  <li class="nav-item align-self-end" role="presentation">-->
        <!--    <button class="nav-link pb-0">-->
        <!--      <a href="./authors.php">Authors</a>-->
        <!--    </button>-->
        <!--  </li>-->
        <!--</ul>-->
    <!--   <div class="row"> -->
       <h2 style="color: #fff;
    display: block;
    width: 100%;text-align: center;" class="py-3">subtext</h2></div>
    
        <ul class="nav nav-pills col-5 my-2" id="pills-tab" role="tablist">
            <li class="nav-item p-0" >
              <button class="nav-link active" >
                 <a href="./">Articles</a>
              </button>
            </li>
            <li class="nav-item  p-0"> 
              <button  class="nav-link"   >
                <a href="./authors.php">Authors</a>
              </button>
            </li>
          </ul>
      </section>

  <!-- FEATURED BLOG -->
  
  <!--<section class="featured-blog">-->
  <!--  <span class="Featuredbadge mb-3">Featured Subtext</span>-->

  <!--  <div id="carouselExampleRide" class="carousel slide" data-bs-ride="carousel">-->
  <!--    <div class="carousel-inner">-->

      <?php
     $i = 0;
        while($row = mysqli_fetch_assoc($result)) { 
        ?>
        
  <!--      <div class="carousel-item <?php echo ($i == 0) ? 'active' : ''; ?>">-->
  <!--        <article class="blog-card my-3"-->
  <!--          style="background-image: url('/Adminto/src/src/uploads/<?php echo $row['blog_image']; ?>'); background-size: cover;">-->
            
  <!--          <div class="over-lay">-->
  <!--            <div class="blog-content p-2">-->

  <!--              <h2 class="blog-title">-->
  <!--                <?php echo $row['short_title']; ?>-->
  <!--              </h2>-->

  <!--              <p class="blog-description">-->
  <!--                <?php echo substr($row['short_desc'], 0, 120); ?>...-->
  <!--              </p>-->

  <!--              <div class="meta-row mt-3">-->
  <!--                <span class="read-time">-->
  <!--                  <?php echo date('d M Y', strtotime($row['blog_date'])); ?>-->
  <!--                </span>-->
  <!--              </div>-->

  <!--              <a href="blog_details.php?id=<?php echo $row['id']; ?>">-->
  <!--                <button class="read-btn mt-2">Read Now</button>-->
  <!--              </a>-->

  <!--            </div>-->
  <!--          </div>-->

  <!--        </article>-->
  <!--      </div>-->

       <?php 
        $i++;
       } 
        ?>

  <!--    </div>-->
  <!--  </div>-->
  <!--</section>-->


  <!--<section class="featured-blog mt-4">-->
  <!--    <?php if ($featuredBlog): ?>-->
  <!--    <article class="featured-card rounded-4 overflow-hidden position-relative">-->
  <!--        <img src="<?php echo blogImageUrl($featuredBlog['blog_image']); ?>" alt="<?php echo htmlspecialchars($featuredBlog['short_title']); ?>" class="featured-image" />-->
  <!--        <div class="featured-overlay"></div>-->
  <!--        <div class="featured-body">-->
  <!--            <span class="Featuredbadge mb-3">Featured Blog</span>-->
  <!--            <h1 class="featured-title"><?php echo htmlspecialchars($featuredBlog['short_title']); ?></h1>-->
  <!--            <p class="featured-excerpt"><?php echo htmlspecialchars(substr($featuredBlog['short_desc'], 0, 180)); ?>...</p>-->
  <!--            <div class="featured-meta d-flex flex-wrap gap-2 align-items-center">-->
  <!--                <span class="badge bg-secondary"><?php echo htmlspecialchars($featuredBlog['author_name'] ?? 'Unknown'); ?></span>-->
  <!--                <span><?php echo date('d M Y', strtotime($featuredBlog['blog_date'])); ?></span>-->
  <!--                <span>❤️ <?php echo $featuredBlog['likes']; ?></span>-->
  <!--                <span>👁️ <?php echo $featuredBlog['views']; ?></span>-->
  <!--            </div>-->
  <!--            <a href="blog_details.php?id=<?php echo $featuredBlog['id']; ?>" class="read-btn mt-3 d-inline-block">Read Now</a>-->
  <!--        </div>-->
  <!--    </article>-->
  <!--    <?php else: ?>-->
  <!--    <p class="text-center text-muted">No featured blog available.</p>-->
  <!--    <?php endif; ?>-->
  <!--</section>-->

  <!-- BLOG LIST -->
  <section class="blog-articles mt-3 pb-4 mb-1">
    <?php if (!empty($allBlogs)): ?>
        <?php foreach ($allBlogs as $row): ?>
            <!--<a href="blog_details.php?id=<?php echo $row['id']; ?>" class="article-card-link">-->
                        <a href="<?php echo htmlspecialchars(blog_url($row)); ?>" class="article-card-link">
                <article class="article-card p-3 mb-3">
                    <div class="article-image-wrapper">
                        <img src="<?php echo blogImageUrl($row['blog_image']); ?>" class="article-image" alt="<?php echo htmlspecialchars($row['short_title']); ?>" />
                    </div>
                    <div class="article-content">
                        <h3 class="article-title"><?php echo htmlspecialchars($row['short_title']); ?></h3>
                        <p class="article-description"><?php //echo htmlspecialchars(substr($row['short_desc'], 0, 150)); ?></p>
                        <div class="article-meta d-flex justify-content-between align-items-center flex-wrap gap-2">
                            <small class="text-muted">By <?php echo htmlspecialchars($row['author_name'] ?? 'Unknown'); ?></small>
                             <small class="text-muted pl-0"><?php echo $row['read_time']; ?> min read</small>
                        </div>
                        <!--<div class="article-stats mt-3 d-flex gap-2 flex-wrap">-->
                        <!--    <span class="badge bg-light text-dark">❤️ <?php echo $row['likes']; ?></span>-->
                        <!--    <span class="badge bg-light text-dark">👁️ <?php echo $row['views']; ?></span>-->
                        <!--</div>-->
                    </div>
                </article>
            </a>
        <?php endforeach; ?>
    <?php else: ?>
        <p class="text-center">No blogs found</p>
    <?php endif; ?>
  </section>

</main>
<?php include('footer.php'); ?>