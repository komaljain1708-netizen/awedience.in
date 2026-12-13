<?php
session_start();
include('config.php');
include_once('../api/detail.php');


function fetchRecommendedMovies($limit = 6) {
    global $dbc;

    $sql = "SELECT m.*,
                   COUNT(uf.id) AS recommend_count
            FROM movie_list m
            JOIN user_favorites uf ON uf.tmdb_id = m.tmdb_id
            WHERE uf.type = 'movie'
              AND uf.action = 'recommend'
              AND uf.status = 'active'
            GROUP BY m.tmdb_id
            ORDER BY recommend_count DESC
            LIMIT " . intval($limit);

    $result = mysqli_query($dbc, $sql);
    $movies = [];
    while ($row = mysqli_fetch_assoc($result)) {
        $movies[] = $row;
    }
    return $movies;
}



function fetchBlogMentionedMovies($blog_id, $limit = 6) {
    global $conn;

    $blog_id = (int)$blog_id;
    $limit = (int)$limit;

    $sql = "SELECT movie_id
            FROM blog_movie_mentions
            WHERE blog_id = $blog_id
            ORDER BY id ASC
            LIMIT $limit";

    $result = mysqli_query($conn, $sql);

    if (!$result) {
        error_log("Blog movie query error: " . mysqli_error($conn));
        return [];
    }

    $movies = [];

    while ($row = mysqli_fetch_assoc($result)) {

        $tmdb_id = (int)$row['movie_id'];

        // Fetch directly from TMDB
        $movie = detail('movie', $tmdb_id);

        if (!empty($movie) && !empty($movie['id'])) {
            $movies[] = $movie;
        }
    }

    return $movies;
}



// Handle AJAX requests for like/save
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    $action = $_POST['action'];
    $blog_id = (int)$_POST['blog_id'];
    $user_id = $_SESSION['id'] ?? 0;
    
    if (!$user_id) {
        header('Content-Type: application/json');
        echo json_encode(['status' => 'error', 'message' => 'Not logged in']);
        exit;
    }
    
    $result = blog_action($blog_id, $user_id, $action, 'blog');
    
    // Get updated data
    $like_count = 0;
    $like_query = "SELECT COUNT(*) as count FROM blog_likes WHERE blog_id = $blog_id";
    $like_result = mysqli_query($conn, $like_query);
    $like_row = mysqli_fetch_assoc($like_result);
    $like_count = $like_row['count'];
    
    $is_liked = false;
    $user_like_query = "SELECT id FROM blog_likes WHERE blog_id = $blog_id AND user_id = $user_id";
    $user_like_result = mysqli_query($conn, $user_like_query);
    $is_liked = mysqli_num_rows($user_like_result) > 0;
    
    $is_saved = false;
    $user_save_query = "SELECT id FROM blog_saves WHERE blog_id = $blog_id AND user_id = $user_id";
    $user_save_result = mysqli_query($conn, $user_save_query);
    $is_saved = mysqli_num_rows($user_save_result) > 0;
    
    header('Content-Type: application/json');
    echo json_encode([
        'status' => 'success',
        'action' => $action,
        'result' => $result,
        'like_count' => $like_count,
        'is_liked' => $is_liked,
        'is_saved' => $is_saved
    ]);
    exit;
}

/* ================= GET BLOG ================= */
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$params = $_GET;
$currentPage = basename($_SERVER['PHP_SELF']);
$query = "SELECT * FROM blog WHERE id = $id AND status = 1 LIMIT 1";
$result = mysqli_query($conn, $query);
$row = mysqli_fetch_assoc($result);

if (!$row) {
    echo "Blog not found";
    exit;
}
$user_id = $_SESSION['id'] ?? 0;
/* ================= AUTHOR ================= */
$blog_author_id = (int)$row['blog_author_id'];

$author_query = "
SELECT id, display_name, profile_img 
FROM blog_author 
WHERE id = $blog_author_id
LIMIT 1";

$author_result = mysqli_query($conn, $author_query);
$author = mysqli_fetch_assoc($author_result);

// Check if user liked/saved this blog
$is_liked = false;
$like_count = 0;
$is_saved = false;

if ($user_id) {
    // Get like count
    $like_query = "SELECT COUNT(*) as count FROM blog_likes WHERE blog_id = $id";
    $like_result = mysqli_query($conn, $like_query);
    $like_row = mysqli_fetch_assoc($like_result);
    $like_count = $like_row['count'];
    
    // Check if user liked
    $user_like_query = "SELECT id FROM blog_likes WHERE blog_id = $id AND user_id = $user_id";
    $user_like_result = mysqli_query($conn, $user_like_query);
    $is_liked = mysqli_num_rows($user_like_result) > 0;
    
    // Check if user saved
    $user_save_query = "SELECT id FROM blog_saves WHERE blog_id = $id AND user_id = $user_id";
    $user_save_result = mysqli_query($conn, $user_save_query);
    $is_saved = mysqli_num_rows($user_save_result) > 0;
}
?>
<!doctype html>
<html lang="en" >

<head>
<meta charset="utf-8" />
<meta name="viewport" content="width=device-width,initial-scale=1" />

<title><?php echo htmlspecialchars($row['short_title']); ?></title>

<link rel="stylesheet" href="../src/css/blog.css" />
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet"/>
<link href="../src/css/style.css" rel="stylesheet" />
<!--<link href="../src/css/headers.css" rel="stylesheet" />-->
</head>

<body id="blog-details">
    
        
<style>
body{
    font-family: source-serif-pro, Georgia, Cambria, "Times New Roman", Times, serif;
}
.blog-content p:first-of-type::first-letter {
    font-size: 25px;
    font-weight: bold;
    float: left;
    line-height: 0.9;
    font-style:italic;
    /*margin-right: 10px;*/
    margin-bottom: -1px;
}
.blog-content h1,
.blog-content h2,
.blog-content h3{
    font-family: source-serif-pro, Georgia, Cambria, "Times New Roman", Times, serif;
    letter-spacing: 0.0em;
    font-weight: 600;
}
.blog-content p{
    font-size: 18px;
    font-family: source-serif-pro, Georgia, Cambria, "Times New Roman", Times, serif;
    font-style: normal;
    line-height: 28px;
    letter-spacing: -0.003em;
}
.blog-content table{

    width:100%;

    border-collapse:collapse;

    margin:20px 0;
}

.blog-content table th,
.blog-content table td{

    border:1px solid #ccc;

    padding:10px;

    text-align:left;
}

.blog-content table th{

    background:#f5f5f5;

    font-weight:bold;
}

.blog-content figure.table{

    overflow-x:auto;
}


.blog-content blockquote{

    position:relative;

    padding:15px 25px;

    margin:20px 0;

    background:#f8f9fa;

    border-left:5px solid #0d6efd;

    font-style:italic;

    color:#555;

    border-radius:5px;
}

.blog-content blockquote::before{

    content:'"';

    font-size:50px;

    position:absolute;

    left:10px;

    top:-10px;

    color:#0d6efd;
}

.blog-content blockquote::after{

    content:'"';

    font-size:50px;

    position:absolute;

    right:10px;

    bottom:-30px;

    color:#0d6efd;
}




.blog-content img{
    /*max-width:100%;*/
    /*height:auto;*/
            width:100%;
            max-width:650px;
        height:auto;

    object-fit:cover;
    border-radius:18px;
            display:block;
            margin:auto;
            pointer-events:none;
            user-select:none;
            -webkit-user-drag:none;
}

.blog-content figure.image{
    /*margin:15px 0;*/
     margin:20px 0;
         width:100%;
    text-align:center;


}
.blog-content a{
color: #066ffc;
}
</style>

<main class="container pt-3 pb-5">

<section class="blogs-header">

<!-- ================= HERO ================= -->
<div class="blog-hero">

<div class="hero-actions d-flex justify-content-between">
<button class="btn btn-link text" onclick="history.back()">← Back</button>
<button class="btn btn-link text-dark" aria-label="mode" onclick="toggleDarkMode()"></button>
</div>

<div class="article-image-wrapper">
<img src="<?php echo !empty($row['blog_image']) ? ('../Adminto/src/src/uploads/blog/' . $row['blog_image']) : '../src/images/placeholder.jpg'; ?>"
alt="<?php echo htmlspecialchars($row['short_title']); ?>"
class="article-image"
/>
</div>

</div>

<!-- ================= TITLE ================= -->
<div class="d-flex justify-content-between align-items-center blog-detail">

<h1 class="mt-3"><?php echo htmlspecialchars($row['short_title']); ?></h1>

<div class="side-icons d-flex gap-2">
                <button class="btn btn-sm <?php echo $is_liked ? 'btn-danger' : 'btn-outline-danger'; ?> like-btn" aria-label="like" data-blog-id="<?php echo $row['id']; ?>" title="Like this blog" onclick="toggleLike(<?php echo $row['id']; ?>)">
                    <span class="like-icon"><?php echo $is_liked ? '❤️' : '<svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="#111111"
                            class="bi bi-heart" viewBox="0 0 16 16">
                            <path
                                d="m8 2.748-.717-.737C5.6.281 2.514.878 1.4 3.053c-.523 1.023-.641 2.5.314 4.385.92 1.815 2.834 3.989 6.286 6.357 3.452-2.368 5.365-4.542 6.286-6.357.955-1.886.838-3.362.314-4.385C13.486.878 10.4.28 8.717 2.01zM8 15C-7.333 4.868 3.279-3.04 7.824 1.143q.09.083.176.171a3 3 0 0 1 .176-.17C12.72-3.042 23.333 4.867 8 15" />
                        </svg>'; ?></span>
                    <span class="like-count" style=" font-size: 10px; margin: 2px; vertical-align: top;"><?php echo $like_count; ?></span>
                </button>
                <button class="btn btn-sm <?php echo $is_saved ? 'btn-primary' : 'btn-outline-primary'; ?> save-btn" aria-label="bookmark" data-blog-id="<?php echo $row['id']; ?>" title="Save this blog" onclick="toggleSave(<?php echo $row['id']; ?>)">
                    <?php echo $is_saved ? '📌' : '📌'; ?>
                </button>
                <button aria-label="share" data-blog-id="<?php echo $row['id']; ?>" title="Share this blog" onclick="shareBlog()">
                   <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="#111111"
                            class="bi bi-share" viewBox="0 0 16 16">
                            <path
                                d="M13.5 1a1.5 1.5 0 1 0 0 3 1.5 1.5 0 0 0 0-3M11 2.5a2.5 2.5 0 1 1 .603 1.628l-6.718 3.12a2.5 2.5 0 0 1 0 1.504l6.718 3.12a2.5 2.5 0 1 1-.488.876l-6.718-3.12a2.5 2.5 0 1 1 0-3.256l6.718-3.12A2.5 2.5 0 0 1 11 2.5m-8.5 4a1.5 1.5 0 1 0 0 3 1.5 1.5 0 0 0 0-3m11 5.5a1.5 1.5 0 1 0 0 3 1.5 1.5 0 0 0 0-3" />
                        </svg>
                </button>
            </div> 
</div>

<!-- ================= SHORT DESC ================= -->
<p class="text-muted">
<?php echo nl2br(htmlspecialchars($row['short_desc'])); ?>
</p>

<!-- ================= AUTHOR ================= -->
<?php if($author){ ?>
<div class="author-row d-flex justify-content-between align-items-center mt-3">

<div class="d-flex align-items-center gap-2">
    <a href="authors_details.php?id=<?php echo (int)$author['id']; ?>"> 
<img
src="<?php echo BASE_URL; ?>Adminto/src/src/uploads/blog/<?php echo htmlspecialchars($author['profile_img']); ?>"
width="40"
height="40"
class="rounded-circle"
/>

<strong>
<?php echo htmlspecialchars($author['display_name']); ?>
</strong>
</a>
</div>
<div class="text-muted" style="font-size:0.9rem">
<?php echo date('d M Y', strtotime($row['blog_date'])); ?> 
</div>

</div>
<?php } ?>

<!-- ================= BLOG CONTENT ================= -->
<article class="mt-4">

<div class="blog-content">
<?php echo replaceMovieLinksWithGallery($row['blog_content']); ?>
</div>

  <!-- ================= Recommended Movies Section ================= -->
  <section class="Watch my-3">
    <div class="d-flex justify-content-between py-2 my-2">
      <h4 class="mb-0">Feature Movies</h4>
    </div>
    <div class="swiper mySwiper">
      <div class="swiper-wrapper">
        <?php
          $recommendedMovies = fetchRecommendedMovies(6);
          if (empty($recommendedMovies)) {
              $recommendedMovies = fetchMovies('popular', 6);
          }
          foreach ($recommendedMovies as $movie):
        ?>
          <div class="swiper-slide" onclick="goToMovieDetails('<?php echo (int)$movie['id']; ?>')">
            <img src="https://image.tmdb.org/t/p/w500<?php echo $movie['poster_path']; ?>"
                 alt="<?php echo htmlspecialchars($movie['title']); ?>" data-img="https://image.tmdb.org/t/p/w500<?php echo $movie['poster_path']; ?>" />
          </div>
        <?php endforeach; ?>
      </div>
    </div>
  </section>
  
  

<?php
$recommendedMovies = fetchBlogMentionedMovies($row['id'], 6);
?>

<?php if (!empty($recommendedMovies)): ?>
<section class="Watch my-3">

    <div class="d-flex justify-content-between py-2 my-2">
        <h4 class="mb-0">Feature Movies</h4>
    </div>

    <div class="swiper mySwiper">
        <div class="swiper-wrapper">

            <?php foreach ($recommendedMovies as $movie): ?>

                <div class="swiper-slide"
                     onclick="goToMovieDetails('<?php echo (int)$movie['id']; ?>')">

                    <img
                        src="<?php echo !empty($movie['poster_path'])
                            ? 'https://image.tmdb.org/t/p/w500' . htmlspecialchars($movie['poster_path'])
                            : '../src/images/placeholder.jpg'; ?>"
                        alt="<?php echo htmlspecialchars($movie['title'] ?? 'Movie'); ?>"
                    />

                </div>

            <?php endforeach; ?>

        </div>
    </div>

</section>
<?php endif; ?>


<!-- ================= RELATED BLOGS ================= -->

<div class="d-grid gap-3">

<h5 class="mb-0">More on subtext</h5>

<?php
$cat_id = (int)$row['category_id'];

$related_query = "
SELECT * FROM blog
WHERE category_id = $cat_id
AND id != $id
AND status = 1
LIMIT 3";

$related_result = mysqli_query($conn, $related_query);
?>

<div id="carouselInner" class="carousel slide" data-bs-ride="carousel">

    <!-- Indicators -->
    <div class="carousel-indicators">

        <?php
        $count = mysqli_num_rows($related_result);

        for($i = 0; $i < $count; $i++) {
        ?>
            <button
                type="button"
                data-bs-target="#carouselInner"
                data-bs-slide-to="<?php echo $i; ?>"
                class="<?php echo ($i == 0) ? 'active' : ''; ?>"
                aria-current="<?php echo ($i == 0) ? 'true' : 'false'; ?>"
                aria-label="Slide <?php echo $i + 1; ?>">
            </button>
        <?php } ?>

    </div>

    <!-- Slides -->
    <div class="carousel-inner">

        <?php
        mysqli_data_seek($related_result, 0);

        $active = true;

        while($rel = mysqli_fetch_assoc($related_result)) {
        ?>

        <div class="carousel-item <?php echo $active ? 'active' : ''; ?>">

            <div class="article-card p-2">

                <div class="d-flex gap-3">

                    <div class="article-content">

                        <h3 class="article-title">
                            <a href="blog_details.php?id=<?php echo $rel['id']; ?>">
                                <?php echo htmlspecialchars($rel['short_title']); ?>
                            </a>
                        </h3>

                        <p class="article-description">
                            <?php echo substr(strip_tags($rel['short_desc']),0,120); ?>
                        </p>

                        <span class="text-muted">
                            <?php echo $rel['read_time']; ?> min read
                        </span>

                    </div>

                    <div class="col-5">
                        <img
                            src="<?php echo !empty($rel['blog_image']) 
                                ? ('../Adminto/src/src/uploads/blog/' . $rel['blog_image']) 
                                : '../src/images/placeholder.jpg'; ?>"
                            class="article-image"
                            width="90"
                        />
                    </div>

                </div>

            </div>

        </div>

        <?php
        $active = false;
        } ?>

    </div>

    <!-- Prev -->
    <button class="carousel-control-prev" type="button" data-bs-target="#carouselInner" data-bs-slide="prev">
        <span class="carousel-control-prev-icon"></span>
    </button>

    <!-- Next -->
    <button class="carousel-control-next" type="button" data-bs-target="#carouselInner" data-bs-slide="next">
        <span class="carousel-control-next-icon"></span>
    </button>

</div>

</div>
</article>

</section>
 
</main>

<!-- ================= FOOTER ================= -->
<!--<footer class="site-footer text-center">-->
<!--© 2026 awedience — All rights reserved-->
<!--</footer>-->

<!-- ================= NAV ================= -->
<!--<nav class="bottom-nav">-->
<!--<a href="../index.html" class="nav-item">Home</a>-->
<!--<a href="./index.html" class="nav-item active">Blogs</a>-->
<!--<a href="#" class="nav-item">Community</a>-->
<!--<a href="../profilePage.html" class="nav-item">Profile</a>-->
<!--</nav>-->

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.min.js"></script>

<script>

// function urlreturn(){
//     cont link = <?php echo $currentPage.'?'.http_build_query(array_merge($params, ['action' => 'like'])); ?>
    
//     link:window.location.href;
// }
/* ================= DARK MODE ================= */

const moonSVG=`<svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="#000" class="bi bi-brightness-high" viewBox="0 0 16 16">
  <path d="M8 11a3 3 0 1 1 0-6 3 3 0 0 1 0 6m0 1a4 4 0 1 0 0-8 4 4 0 0 0 0 8M8 0a.5.5 0 0 1 .5.5v2a.5.5 0 0 1-1 0v-2A.5.5 0 0 1 8 0m0 13a.5.5 0 0 1 .5.5v2a.5.5 0 0 1-1 0v-2A.5.5 0 0 1 8 13m8-5a.5.5 0 0 1-.5.5h-2a.5.5 0 0 1 0-1h2a.5.5 0 0 1 .5.5M3 8a.5.5 0 0 1-.5.5h-2a.5.5 0 0 1 0-1h2A.5.5 0 0 1 3 8m10.657-5.657a.5.5 0 0 1 0 .707l-1.414 1.415a.5.5 0 1 1-.707-.708l1.414-1.414a.5.5 0 0 1 .707 0m-9.193 9.193a.5.5 0 0 1 0 .707L3.05 13.657a.5.5 0 0 1-.707-.707l1.414-1.414a.5.5 0 0 1 .707 0m9.193 2.121a.5.5 0 0 1-.707 0l-1.414-1.414a.5.5 0 0 1 .707-.707l1.414 1.414a.5.5 0 0 1 0 .707M4.464 4.465a.5.5 0 0 1-.707 0L2.343 3.05a.5.5 0 1 1 .707-.707l1.414 1.414a.5.5 0 0 1 0 .708"/>
</svg>`;
const sunSVG=`<svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-moon" viewBox="0 0 16 16">
  <path d="M6 .278a.77.77 0 0 1 .08.858 7.2 7.2 0 0 0-.878 3.46c0 4.021 3.278 7.277 7.318 7.277q.792-.001 1.533-.16a.79.79 0 0 1 .81.316.73.73 0 0 1-.031.893A8.35 8.35 0 0 1 8.344 16C3.734 16 0 12.286 0 7.71 0 4.266 2.114 1.312 5.124.06A.75.75 0 0 1 6 .278M4.858 1.311A7.27 7.27 0 0 0 1.025 7.71c0 4.02 3.279 7.276 7.319 7.276a7.32 7.32 0 0 0 5.205-2.162q-.506.063-1.029.063c-4.61 0-8.343-3.714-8.343-8.29 0-1.167.242-2.278.681-3.286"/>
</svg>`;

function toggleDarkMode(){
const html=document.documentElement;
const button=document.querySelector('button[aria-label="mode"]');
const dark=html.getAttribute('data-theme');

if(dark ==='dark'){
html.removeAttribute('data-theme');

html.setAttribute('data-theme','light');
localStorage.setItem('theme','light');
button.innerHTML=sunSVG;
}else{
    
html.removeAttribute('data-theme');
html.setAttribute('data-theme','dark');
localStorage.setItem('theme','dark');
button.innerHTML=moonSVG;
}
}

window.addEventListener('DOMContentLoaded',()=>{
const saved=localStorage.getItem('theme')||'dark';
const button=document.querySelector('button[aria-label="mode"]');

if(saved==='dark'){
document.documentElement.setAttribute('data-theme','dark');
button.innerHTML=moonSVG;
}else{
button.innerHTML=sunSVG;
}
});

/* ================= LIKE/SAVE ================= */
async function toggleLike(blogId) {
    const userId = <?php echo isset($user_id) ? (int)$user_id : 0; ?>;
    if (!userId) {
        alert('Please login to like blogs');
        return;
    }

    try {
        const response = await fetch(window.location.pathname + '?id=' + blogId, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/x-www-form-urlencoded',
            },
            body: `action=like&blog_id=${blogId}`
        });
        const data = await response.json();
        if (data.status === 'success') {
            updateLikeButton(data);
        } else {
            alert(data.message || 'Could not like blog');
        }
    } catch (error) {
        console.error('Error:', error);
    }
}

async function toggleSave(blogId) {
    const userId = <?php echo isset($user_id) ? (int)$user_id : 0; ?>;
    if (!userId) {
        alert('Please login to save blogs');
        return;
    }

    try {
        const response = await fetch(window.location.pathname + '?id=' + blogId, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/x-www-form-urlencoded',
            },
            body: `action=save&blog_id=${blogId}`
        });
        const data = await response.json();
        if (data.status === 'success') {
            updateSaveButton(data);
        } else {
            alert(data.message || 'Could not save blog');
        }
    } catch (error) {
        console.error('Error:', error);
    }
}

function updateLikeButton(data) {
    const likeBtn = document.querySelector('.like-btn');
    const likeIcon = likeBtn.querySelector('.like-icon');
    const likeCount = likeBtn.querySelector('.like-count');

    if (likeCount) {
        likeCount.textContent = data.like_count;
    }

    if (data.is_liked) {
        likeBtn.classList.remove('btn-outline-danger');
        likeBtn.classList.add('btn-danger');
        likeIcon.textContent = '❤️';
    } else {
        likeBtn.classList.remove('btn-danger');
        likeBtn.classList.add('btn-outline-danger');
        likeIcon.textContent = '🤍';
    }
}

function updateSaveButton(data) {
    const saveBtn = document.querySelector('.save-btn');
    if (!saveBtn) return;

    if (data.is_saved) {
        saveBtn.classList.remove('btn-outline-primary');
        saveBtn.classList.add('btn-primary');
    } else {
        saveBtn.classList.remove('btn-primary');
        saveBtn.classList.add('btn-outline-primary');
    }
}

/* ================= SHARE ================= */
function shareBlog(){
    const url = window.location.href;
    const title = document.title;
    const text = `Check out this blog: ${title} - ${url}`;
    const whatsappUrl = `https://wa.me/?text=${encodeURIComponent(text)}`;
    window.open(whatsappUrl, '_blank');
}
</script>
<script>
document.addEventListener('contextmenu', function(e) {
    e.preventDefault();
});
</script>
   <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />

<?php include('footer.php'); ?>