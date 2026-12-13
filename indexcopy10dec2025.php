<?php
// error_reporting(E_ALL);
// ini_set('display_errors', 1);
include_once('./includes/connect.php');
require_once __DIR__ . '/vendor/autoload.php';
require_once __DIR__ . '/api/tmdb_api.php'; // 
require_once __DIR__ . '/api/detail.php'; // 
include_once('./includes/header.php');

function fetchRecommendedMovies($limit = 6) {
    global $dbc;

  $sql = "SELECT DISTINCT tmdb_id,type
            FROM user_favorites
            WHERE type IN ('movie', 'series')
              AND action = 'recommend'
              AND status = 'active'
            ORDER BY id DESC
            LIMIT " . intval($limit);

    $result = mysqli_query($dbc, $sql);
    $movies = [];
    while ($row = mysqli_fetch_assoc($result)) {
        $movies[] = $row;
    }
    return $movies;
}


function fetchSoftRecommendedMovies($limit = 6) {
    global $dbc;

  $sql = "SELECT DISTINCT tmdb_id
            FROM user_favorites
            WHERE type = 'movie'
              AND action = 'soft'
              AND status = 'active'
            ORDER BY id DESC
            LIMIT " . intval($limit);

    $result = mysqli_query($dbc, $sql);
    $movies = [];
    while ($row = mysqli_fetch_assoc($result)) {
        $movies[] = $row;
    }
    return $movies;
}

function fetchPopularBlogs($limit = 6) {
    global $dbc;
    $limit = intval($limit);

    $sql = "SELECT b.id, b.short_title, b.short_desc, b.blog_image, b.read_time, b.blog_date, b.views,
                   COALESCE(ba.display_name, 'Unknown') AS author_name,
                   COUNT(DISTINCT bl.id) AS likes
            FROM blog b
            LEFT JOIN blog_author ba ON b.blog_author_id = ba.id
            LEFT JOIN blog_likes bl ON b.id = bl.blog_id
            WHERE b.status = 1
            GROUP BY b.id
            ORDER BY likes ASC, b.views DESC, b.blog_date DESC
            LIMIT " . $limit;

    $result = mysqli_query($dbc, $sql);
    $blogs = [];
    while ($row = mysqli_fetch_assoc($result)) {
        $blogs[] = $row;
    }
    return $blogs;
}

function getBlogImageUrl($blogImage) {
    $default = 'src/images/blog-img.jpg';
    if (empty($blogImage)) {
        return $default;
    }

    if (preg_match('/<img[^>]+src=["\']([^"\']+)["\']/i', $blogImage, $match)) {
        return $match[1];
    }

    $blogImage = trim(strip_tags($blogImage));
    if (stripos($blogImage, 'http://') === 0 || stripos($blogImage, 'https://') === 0 || strpos($blogImage, '/') === 0) {
        return $blogImage;
    }

    $localPath = 'Adminto/src/src/uploads/blog/' . $blogImage;
    if (file_exists(__DIR__ . '/' . $localPath)) {
        return $localPath;
    }

    $localPath2 = 'src/uploads/' . $blogImage;
    if (file_exists(__DIR__ . '/' . $localPath2)) {
        return $localPath2;
    }

    return $default;
}
?>
  <!-- Main page start -->
    <div class="container-xxl w-93vh mt-5 pt-5">
      <div class="row">
        <!-- first fary wheel slider -->
        
   <section>
    <h4 class="mb-3 text-white">Trending Now !</h4>
    <div class="gallery d-flex gap-3 flex-wrap">
      <?php foreach (fetchMovies('week', 4,true) as $movie): ?>
        <img src="https://image.tmdb.org/t/p/w500<?php echo $movie['poster_path']; ?>"
             alt="<?php echo htmlspecialchars($movie['title']); ?>" />
      <?php endforeach; ?>
    </div>
  </section>


        <!-- first fary wheel slider -->

        <section>
          <div class="d-flex justify-content-left my-3">
            <!--<button type="button" class="btn btn-light mr-2 button_home " onclick="location.href='movies.php'">-->
            <!--  Find Movie-->
            <!--</button>-->
            <!--<button type="button" class="btn btn-light mx-2 button_home" onclick="location.href='series.php'">-->
            <!--  Find Series-->
            <!--</button>-->
            <?php 
if(isset($_SESSION['id']) && !empty($_SESSION['id'])){
     ?>
     
    <!--<button type="button" class="btn btn-light button_home" onclick="location.href='createProfile/watchingNow/editmovies.php'">-->
     <?php }else{
     ?>
     
    <button type="button" class="btn btn-light button_home" onclick="location.href='createProfile/personalInformation.php'">
          Create watchlist
            </button>
     <?php }?>
            
          </div>
        </section>
        
  <!-- ================= Latest Releases Carousel ================= -->
  <section class="mt-2">
    <h4 class="mb-3 text-white">Latest Releases</h4>
    <div id="carouselExampleCaptions" class="carousel slide carousel-fade" data-bs-ride="carousel">
      <div class="carousel-inner">
        <?php $a=0; foreach (fetchMovies('now_playing', 6) as $movie): $a++; ?>
        <div class="carousel-item <?php echo $a==1?'active':''; ?>">
          <div class="rectangle-with-oval-sides">
            <img src="https://image.tmdb.org/t/p/original<?php echo $movie['backdrop_path']; ?>"
                 class="d-block w-100"
                 alt="<?php echo htmlspecialchars($movie['title']); ?>" />
          </div>
          <div class="d-md-block text-white text-center">
            <div class="py-2">
              <p class="mb-0 font14" style="font-weight: bold;"><?php echo htmlspecialchars($movie['title']); ?></p>
              <span class="font12">CBFC: U/A · Action/Sci-Fi · <?php echo $movie['release_date']; ?></span>
            </div>
        <div class="d-flex py-2 row">
          <!-- Watch (Green, from vote_average) -->
          <div class="px-2 py-1 text-center col-6 text-success">
            <?php $positive = round($movie['vote_average'] * 10); ?>
            <div class="watch w-100"><?php echo $positive; ?>%</div>
            <div class="w-100">Watch</div>
            <!--<i class="bi bi-hand-thumbs-up"></i>-->
          </div>
        
          <!-- Do Not Watch (Red, inverse percentage) -->
          <div class="px-2 py-1 text-center col-6 text-danger">
            <?php $negative = 100 - $positive; ?>
            <div class="flop w-100"><?php echo $negative; ?>%</div>
            <div class="w-100">Skip</div>
            <!--<i class="bi bi-hand-thumbs-down"></i> -->
          </div>
        </div>

          </div>
        </div>
        <?php endforeach; ?>
      </div>

      <!-- Controls -->
      <button class="carousel-control-prev" type="button" data-bs-target="#carouselExampleCaptions" data-bs-slide="prev">
        <span class="carousel-control-prev-icon"></span>
        <span class="visually-hidden">Prev</span>
      </button>
      <button class="carousel-control-next" type="button" data-bs-target="#carouselExampleCaptions" data-bs-slide="next">
        <span class="carousel-control-next-icon"></span>
        <span class="visually-hidden">Next</span>
      </button>
    </div>
  </section>
  
<!-- ================= Community Recommendations Section ================= -->
<section class="Watch mt-3">
    <div class="d-flex justify-content-between py-2 my-2">
        <h4 class="mb-0 text-white">Community Recommendations</h4>

        <div class="col p-0 d-flex justify-content-end">
            <a href="communityRecommendations.php">View All</a>
        </div>
    </div>

    <div class="swiper mySwiper">
        <div class="swiper-wrapper">

            <?php
            $recommendedMovies = fetchRecommendedMovies(15);


            if (empty($recommendedMovies)) {

                // Fallback: popular movies
                $recommendedMovies = fetchMovies('popular', 15);

                foreach ($recommendedMovies as $movie):

                    $posterpath = detail('movie', $movie['tmdb_id']);

                    if (empty($posterpath['poster_path'])) {
                        continue;
                    }
            ?>

                    <div class="swiper-slide"
                         onclick="goToMovieDetails('<?php echo (int)$movie['tmdb_id']; ?>')">

                        <img src="https://image.tmdb.org/t/p/w500<?php echo $posterpath['poster_path']; ?>"
                             alt="<?php echo htmlspecialchars($posterpath['title']); ?>"
                             data-img="https://image.tmdb.org/t/p/w500<?php echo $posterpath['poster_path']; ?>">
                    </div>

            <?php
                endforeach;

            } else {

                foreach ($recommendedMovies as $movie):

                    $tmdbId = (int)$movie['tmdb_id'];
                    $type   = $movie['type'];

                    // Get TMDB details according to type
                    $posterpath = detail($type, $tmdbId);

                    if (empty($posterpath['poster_path'])) {
                        continue;
                    }

                    // Movie / Series detail page
                    if ($type == 'series') {
                        $detailUrl = 'seriesDetailPage.php?series_id=' . $tmdbId;
                        $name = $posterpath['name'];
                    } else {
                        $detailUrl = 'movieDetailPage.php?movie_id=' . $tmdbId;
                        $name = $posterpath['title'];
                    }
            ?>

                    <div class="swiper-slide"
                         onclick="window.location.href='<?php echo $detailUrl; ?>'">

                        <img src="https://image.tmdb.org/t/p/w500<?php echo $posterpath['poster_path']; ?>"
                             alt="<?php echo htmlspecialchars($name); ?>"
                             data-img="https://image.tmdb.org/t/p/w500<?php echo $posterpath['poster_path']; ?>">
                    </div>

            <?php
                endforeach;
            }
            ?>

        </div>
    </div>
</section>


  <!--blog -->
  <?php $popularBlogs = fetchPopularBlogs(6); ?>
  <article class="mt-3"> 
        <div class="d-flex justify-content-between py-2">
      <h4 class="mb-0 text-white">subtext</h4>
    </div>
        <div class="d-grid gap-3" id="relatedBlogs">
            <?php if (!empty($popularBlogs)): ?>
                <div id="carouselInner" class="carousel slide" data-bs-ride="carousel">
                    <div class="carousel-indicators">
                        <?php foreach ($popularBlogs as $index => $blog): ?>
                            <button type="button"
                                    data-bs-target="#carouselInner"
                                    data-bs-slide-to="<?php echo $index; ?>"
                                    class="<?php echo $index === 0 ? 'active' : ''; ?>"
                                    aria-current="<?php echo $index === 0 ? 'true' : 'false'; ?>"
                                    aria-label="Slide <?php echo $index + 1; ?>">
                            </button>
                        <?php endforeach; ?>
                    </div>
                    <div class="carousel-inner">
                        <?php foreach ($popularBlogs as $index => $blog): ?>
                            <div class="carousel-item <?php echo $index === 0 ? 'active' : ''; ?>">
                                <div class="mt-2">
                                    <article class="article-card p-2">
                                        <div class="d-flex gap-3 align-items-stretch">  
                                        <div class="article-row row p-2">
                                            <div class="article-content col">
                                                <h3 class="article-title">
                                                    <?php
                                                        $slug = strtolower($blog['short_title']);
                                                        $slug = preg_replace('/[^a-z0-9]+/i', '-', $slug);
                                                        $slug = trim($slug, '-');
                                                        $blog_url = "/subtext/" . $slug . "-" . (int)$blog['id'];
                                                        ?>
                                                    <a href="<?php echo $blog_url; ?>"><?php echo htmlspecialchars($blog['short_title']); ?></a>    
                                                    
                                                </h3>
                                                <p class="article-description">
                                                    <?php //echo htmlspecialchars(substr(strip_tags($blog['short_desc'] ?? ''), 0, 160)); ?><?php //echo strlen(strip_tags($blog['short_desc'] ?? '')) > 160 ? '...' : ''; ?>
                                                </p>
                                                <div class="article-meta d-flex align-items-center justify-content-between flex-wrap gap-2">
                                                    <small class="text-muted">By <?php echo htmlspecialchars($blog['author_name']); ?></small>
                                                    <small class="text-muted pl-0"><?php echo $blog['read_time']; ?> min read</small>
                                                </div>
                                                
                                            </div>
                                            <div class="article-image-wrapper article-image-fixed col">
                                    
                                                 <a href="<?php echo $blog_url; ?>">
                                                        <img src="<?php echo htmlspecialchars(getBlogImageUrl($blog['blog_image'])); ?>"
                                                             alt="<?php echo htmlspecialchars($blog['short_title']); ?>"
                                                             class="article-image" />
                                                    </a>
                                            </div>
                                        </div>
                                        </div>
                                    </article>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            <?php else: ?>
                <p class="text-center text-muted">No Subtext available yet.</p>
            <?php endif; ?>
        </div>
 


  <!-- ================= High Rated Section (Top Rated) ================= -->
  <!--<section class="Watch mt-2">-->
  <!--  <div class="d-flex justify-content-between py-2 my-2">-->
  <!--    <h4 class="my-3 text-white">Highly Rated Movies</h4>-->
      <!--<span class="green">&gt; 75% Positives</span>-->
  <!--  </div>-->
  <!--  <div class="swiper mySwiper">-->
  <!--    <div class="swiper-wrapper">-->
  <!--      <?php //foreach (fetchMovies('top_rated', 6) as $movie): ?>-->
  <!--        <div class="swiper-slide" onclick="goToMovieDetails('<?php //echo (int)$movie['id']; ?>')">-->
  <!--          <img src="https://image.tmdb.org/t/p/w500<?php //echo $movie['poster_path']; ?>" -->
  <!--               alt="<?php //echo htmlspecialchars($movie['title']); ?>" />-->
  <!--        </div>-->
  <!--      <?php //endforeach; ?>-->
  <!--    </div>-->
  <!--  </div>-->
  <!--</section>-->
  
 <section class="Watch mt-3">
    <div class="d-flex justify-content-between py-2 my-2">
      <h4 class="mb-0 text-white">Soft Discoveries</h4>
       <div class="col p-0 d-flex justify-content-end"><a href="softdiscoveries.php">View All</a></div>
    </div>
    <div class="swiper mySwiper">
      <div class="swiper-wrapper">
        <?php
          $recommendedMovies = fetchSoftRecommendedMovies(15);
          if (empty($recommendedMovies)) {
              $recommendedMovies = fetchMovies('soft', 15);
              $posterpath = detail('movie',$movie['tmdb_id']);
            //   print_r($posterpath);exit;

          }
          foreach ($recommendedMovies as $movie):
              $posterpath = detail('movie',$movie['tmdb_id']);
            //   print_r($posterpath);exit;
        ?>
          <div class="swiper-slide" onclick="goToMovieDetails('<?php echo (int)$movie['tmdb_id']; ?>')">
            <img src="https://image.tmdb.org/t/p/w500<?php echo $posterpath['poster_path']; ?>"
                 alt="<?php echo htmlspecialchars($posterpath['name']); ?>" data-img="https://image.tmdb.org/t/p/w500<?php echo $posterpath['poster_path']; ?>" />
          </div>
        <?php endforeach; ?>
      </div>
    </div>
  </section>

        <!--<hr class="my-2"/>-->
         <?php
         //if(isset($_SESSION['id']) && $_SESSION['id'] != ''){
         ?>
        <!--<section class="profile-completion my-4">-->
        <!--  <div class="completion-card d-flex align-items-center justify-content-between px-3 py-2">-->
        <!--    <span class="text-white">Complete your profile</span>-->
        <!--    <div class="d-flex align-items-center">-->
        <!--      <div class="loader-circle"></div>-->
        <!--      <span class="text-white ms-2">50%</span>-->
        <!--    </div>-->
        <!--  </div>-->
        <!--</section>-->
        <?php //} ?>
          <!--<hr class="my-2"/>-->
        <!--<section class="mb-5">-->
        <!--  <p class="mb-3 text-white mt-3">Testimonials</p>-->
        <!--  <div id="carouselTestimonials" class="carousel slide" data-bs-ride="carousel">-->
        <!--    <div class="carousel-indicators">-->
        <!--      <button type="button" data-bs-target="#carouselTestimonials" data-bs-slide-to="0" class="active"-->
        <!--        aria-current="true" aria-label="Slide 1"></button>-->
        <!--      <button type="button" data-bs-target="#carouselTestimonials" data-bs-slide-to="1"-->
        <!--        aria-label="Slide 2"></button>-->
        <!--      <button type="button" data-bs-target="#carouselTestimonials" data-bs-slide-to="2"-->
        <!--        aria-label="Slide 3"></button>-->
        <!--    </div>-->

        <!--    <div class="carousel-inner">-->
        <!--      <div class="carousel-item active">-->
        <!--        <div class="d-md-block text-white text-justify">-->
        <!--          <p>-->
        <!--            Awedience has completely changed the way I interact with-->
        <!--            movies and shows. I love how my reviews and opinions-->
        <!--            actually influence what’s trending. It’s like being part of-->
        <!--            a huge community where every voice counts!-->
        <!--          </p>-->
        <!--          <em>– Sarah Taylor</em>-->
        <!--        </div>-->
        <!--      </div>-->
        <!--      <div class="carousel-item">-->
        <!--        <div class="d-md-block text-white text-justify">-->
        <!--          <p>-->
        <!--            Awedience has completely changed the way I interact with-->
        <!--            movies and shows. I love how my reviews and opinions-->
        <!--            actually influence what’s trending. It’s like being part of-->
        <!--            a huge community where every voice counts!-->
        <!--          </p>-->
        <!--          <em>– Sarah Taylor</em>-->
        <!--        </div>-->
        <!--      </div>-->
        <!--      <div class="carousel-item">-->
        <!--        <div class="d-md-block text-white text-justify">-->
        <!--          <p>-->
        <!--            Awedience has completely changed the way I interact with-->
        <!--            movies and shows. I love how my reviews and opinions-->
        <!--            actually influence what’s trending. It’s like being part of-->
        <!--            a huge community where every voice counts!-->
        <!--          </p>-->
        <!--          <em>– Sarah Taylor</em>-->
        <!--        </div>-->
        <!--      </div>-->
        <!--    </div>-->
        <!--  </div>-->
        <!--</section>-->
      </div>
    </div>
  </main>
  <?php  include_once('./includes/footer.php'); ?>
  <!-- Cookie Consent Banner -->
<!-- Cookie Consent Modal -->
<div id="cookieOverlay" class="cookie-overlay">
  <div class="cookie-box">
    <h3>🍪 We Value Your Privacy</h3>
    <p>
      We use cookies to improve your experience and analyze traffic.  
      You can choose to accept or reject cookies.  
      See our <a href="<?php echo BASE_URL; ?>cookie.php" target="_blank">Cookie & Tracker Policy.</a>
    </p>
    <div class="cookie-actions">
      <button id="acceptCookies">Accept</button>
      <button id="rejectCookies">Reject</button>
    </div>
  </div>
</div>
</body>

</html>
<style>

/* Slider Card Fixed Size */
.article-card{
    width:100%;
    max-width:700px;
    min-height:220px;
    height:220px;
    margin:auto;
    border-radius:18px;
    overflow:hidden;
    background:#111;
}

/* Row full height */
.article-row{
    height:100%;
}

/* Content section */
.article-content{
    display:flex;
    flex-direction:column;
    justify-content:space-between;
    overflow:hidden;
}

/* Image wrapper fixed size */
.article-image-fixed{
    width:220px;
    min-width:220px;
    max-width:220px;
    height:180px;
    overflow:hidden;
    border-radius:14px;
}

/* Image fixed */
.article-image{
    width:100%;
    height:100%;
    object-fit:cover;
    border-radius:14px;
    display:block;
}

/* Title limit */
.article-title{
    font-size:18px;
    line-height:1.4;
    max-height:52px;
    overflow:hidden;
}

/* Description limit */
.article-description{
    font-size:14px;
    line-height:1.5;
    max-height:65px;
    overflow:hidden;
}

/* Mobile */
@media(max-width:768px){

    .article-card{
        height:auto;
        min-height:auto;
    }

    .article-row{
        flex-direction:column-reverse;
    }

    .article-image-fixed{
        width:100%;
        max-width:100%;
        height:220px;
        margin-bottom:15px;
    }
}
 /* --- Overlay background (frozen screen) --- */
.cookie-overlay {
  position: fixed;
  top: 0; left: 0;
  width: 100%; height: 100%;
  background: rgba(0, 0, 0, 0.8);
  display: none; /* hidden by default */
  align-items: center;
  justify-content: center;
  z-index: 9999;
  backdrop-filter: blur(6px);
  animation: fadeIn 0.6s ease forwards;
}

/* --- Cookie box --- */
.cookie-box {
  background: rgba(30, 30, 30, 0.9);
  color: #fff;
  max-width: 400px;
  padding: 25px;
  border-radius: 14px;
  text-align: center;
  box-shadow: 0 8px 20px rgba(0,0,0,0.5);
  font-family: "Segoe UI", Roboto, sans-serif;
  transform: scale(0.9);
  opacity: 0;
  animation: popUp 0.5s ease forwards;
}

.cookie-box h3 {
  margin-top: 0;
  font-weight: 600;
  color: #00e6a8;
}

.cookie-box p {
  font-size: 14px;
  margin-bottom: 20px;
  line-height: 1.5;
  color: #ccc;
}

.cookie-box a {
  color: #00e6a8;
  text-decoration: none;
}

.cookie-actions {
  display: flex;
  justify-content: space-between;
  gap: 10px;
}

.cookie-actions button {
  flex: 1;
  border: none;
  padding: 10px 15px;
  border-radius: 6px;
  cursor: pointer;
  font-weight: 600;
  transition: background 0.3s, transform 0.2s;
}

#acceptCookies {
  background-color: #00e676;
  color: #111;
}

#rejectCookies {
  background-color: #ff5252;
  color: #fff;
}

.cookie-actions button:hover {
  transform: translateY(-2px);
  opacity: 0.9;
}



@media (min-width: 768px) {
  #relatedBlogs .article-row {
    flex-direction: row;
    align-items: flex-start;
    flex-wrap: nowrap;
  }
}


@keyframes popUp {
  from { opacity: 0; transform: scale(0.8); }
  to { opacity: 1; transform: scale(1); }
}
</style>
<script>    
function goToMovieDetails(id) {
    const loader = document.getElementById("pageLoader");
    loader.style.display = "flex";
  window.location.href = "movieDetailPage.php?movie_id=" + id;
}
</script>
<script>
  document.addEventListener("DOMContentLoaded", function () {
    const overlay = document.getElementById("cookieOverlay");
    const acceptBtn = document.getElementById("acceptCookies");
    const rejectBtn = document.getElementById("rejectCookies");

    // Check if the user has already made a choice
    if (!localStorage.getItem("cookieConsent")) {
      overlay.style.display = "flex"; // Show the overlay
      document.body.style.overflow = "hidden"; // Freeze background scroll
    }
    function saveConsent(value) {
  fetch("setCookieConsent.php", {
    method: "POST",
    headers: { "Content-Type": "application/x-www-form-urlencoded" },
    body: "consent=" + value
  });
}

acceptBtn.addEventListener("click", () => {
  localStorage.setItem("cookieConsent", "accepted");
  saveConsent("accepted");
  overlay.style.display = "none";
  document.body.style.overflow = "auto";
});

rejectBtn.addEventListener("click", () => {
  localStorage.setItem("cookieConsent", "rejected");
  saveConsent("rejected");
  overlay.style.display = "none";
  document.body.style.overflow = "auto";
});
  });

</script>
<script>
document.querySelectorAll("img").forEach(function(img){
  img.addEventListener("contextmenu", function(e){
    e.preventDefault();
  });
  img.setAttribute("draggable","false");
});
</script>

