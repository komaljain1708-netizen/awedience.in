<?php
session_start();
include('config.php');

function resolve_blog_image($path) {
    if (empty($path)) {
        return rtrim(BASE_URL, '/') . '/src/images/placeholder.jpg';
        // return '../src/images/placeholder.jpg';
    }
    if (preg_match('/^https?:\/\//i', $path)) {
        return $path;
    }
    if (strpos($path, '../') === 0 || strpos($path, './') === 0) {
        return $path;
    }
        return rtrim(BASE_URL, '/') . '/Adminto/src/src/uploads/blog/' . ltrim($path, '/');
    // return '../Adminto/src/src/uploads/blog/' . ltrim($path, '/');
}

$author_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$user_id = $_SESSION['id'] ?? 0;

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    header('Content-Type: application/json');
    if (!$user_id) {
        echo json_encode(['status' => 'error', 'message' => 'Please login to save Favourite.']);
        exit;
    }

    $action = $_POST['action'];
    $author_id = isset($_POST['author_id']) ? (int)$_POST['author_id'] : 0;

    if ($action === 'toggle_favorite' && $author_id) {
        $result = toggle_author_favorite($user_id, $author_id);
        $is_favorite = author_is_favorite($user_id, $author_id);
        echo json_encode([
            'status' => 'success',
            'result' => $result,
            'is_favorite' => $is_favorite
        ]);
        exit;
    }

    echo json_encode(['status' => 'error', 'message' => 'Invalid request.']);
    exit;
}

$author_query = "SELECT * FROM blog_author WHERE id = $author_id LIMIT 1";
$author_result = mysqli_query($conn, $author_query);
$author = mysqli_fetch_assoc($author_result);
$display_tag =$author['display_name'];

function author_slug($name)
{
    $name = strtolower(trim($name));
    $name = preg_replace('/[^a-z0-9]+/', '-', $name);
    return trim($name, '-');
}

$newPath = "/subtext/authors/" .
           author_slug($author['display_name'] ?: trim($author['first_name'].' '.$author['last_name'])) .
           "-" . $author_id;

if (strpos($_SERVER['REQUEST_URI'], 'authors_details.php') !== false) {
    header("HTTP/1.1 301 Moved Permanently");
    header("Location: ".$newPath);
    exit;
}

if (!$author) {
    echo "Author not found";
    exit;
}

$is_favorite = $user_id ? author_is_favorite($user_id, $author_id) : false;

$stats_query = "SELECT COUNT(DISTINCT b.id) AS blog_count, COUNT(l.id) AS total_likes 
    FROM blog_author a 
    LEFT JOIN blog b ON b.blog_author_id = a.id AND b.status = 1 
    LEFT JOIN blog_likes l ON l.blog_id = b.id 
    WHERE a.id = $author_id";
$stats_result = mysqli_query($conn, $stats_query);
$stats = mysqli_fetch_assoc($stats_result);

// $recent_blogs_query = "SELECT id, short_title, short_desc, blog_image, blog_date FROM blog WHERE blog_author_id = $author_id AND status = 1 ORDER BY blog_date DESC LIMIT 6";
$recent_blogs_query = "SELECT id, slug, short_title, short_desc, blog_image, blog_date FROM blog WHERE blog_author_id = $author_id AND status = 1 ORDER BY blog_date DESC LIMIT 6";
$recent_blogs_result = mysqli_query($conn, $recent_blogs_query);

$author_full_name = htmlspecialchars($author['display_name'] ?: trim($author['first_name'] . ' ' . $author['last_name']));
// $profile_img = !empty($author['profile_img']) ? '../Adminto/src/src/uploads/blog/' . htmlspecialchars($author['profile_img']) : '../src/images/placeholder.jpg';
$profile_img = !empty($author['profile_img'])
    ? rtrim(BASE_URL, '/') . '/Adminto/src/src/uploads/blog/' . htmlspecialchars($author['profile_img'])
    : rtrim(BASE_URL, '/') . '/src/images/placeholder.jpg';
$handle = '@' . strtolower(str_replace(' ', '', $author_full_name));
$birth_date = $author['dob'] ? date('d M Y', strtotime($author['dob'])) : 'Unknown';
$country = !empty($author['country']) ? htmlspecialchars($author['country']) : 'Unknown';
$email = !empty($author['email_id']) ? htmlspecialchars($author['email_id']) : 'Not available';
$facebook = !empty($author['facebook']) ? trim($author['facebook']) : '';
$instagram = !empty($author['instagram']) ? trim($author['instagram']) : '';
$twitter = !empty($author['twitter']) ? trim($author['twitter']) : '';
$tiktok = !empty($author['tiktok']) ? trim($author['tiktok']) : '';
$youtube = !empty($author['youtube']) ? trim($author['youtube']) : '';
$medium = !empty($author['medium']) ? trim($author['medium']) : '';
$awedience = !empty($author['awedience']) ? trim($author['awedience']) : '';
$bio = trim($author['bio'] ?? '');

// $author_bio = $bio !== ''
//     ? nl2br(htmlspecialchars($bio))
//     : nl2br(htmlspecialchars($author_full_name . ' is a featured author on Awedience. Follow this author to read the latest stories and commentary.'));
    
$author_bio = !empty($bio)
    ? html_entity_decode($bio)
    : '<p>'.$author_full_name.' is a featured author on Awedience.</p>';
?>
<!doctype html>
<html lang="en">

<head>
<meta charset="utf-8" />
<meta name="viewport" content="width=device-width,initial-scale=1" />
<title><?php echo $author_full_name; ?> | Subtext Author at Awedience</title>
<meta name="description" content="Read articles by <?php echo htmlspecialchars($author_full_name); ?> on cinema, streaming, audience behaviour, pop culture and the stories that stay with us, published on Subtext by Awedience.">
<!--<link rel="stylesheet" href="../src/css/blog.css" />-->
<link rel="stylesheet" href="<?php echo rtrim(BASE_URL, '/'); ?>/src/css/blog.css" />
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet"/>
<!--<link href="../src/css/style.css" rel="stylesheet" />-->

<!--<link href="../src/css/headers.css" rel="stylesheet" />-->
<link href="<?php echo rtrim(BASE_URL, '/'); ?>/src/css/style.css" rel="stylesheet" />
<link href="<?php echo rtrim(BASE_URL, '/'); ?>/src/css/headers.css" rel="stylesheet" />
<?php


$canonical = "https://awedience.in/subtext/authors/" .
             author_slug($author_full_name) . "-" . $author_id;
?>

<link rel="canonical" href="<?php echo $canonical; ?>">
<style>
        .text {
        color: var(--text);
        text-decoration: none;
    }
    
.social-btn img{
    width:20px;
    height:20px; 
}


.author-bio,
.author-bio p{
    color:#fff !important;
    opacity:1 !important;
    visibility:visible !important;
    font-size:12px;
    line-height:1.8;
}

.author-bio p{
    margin-bottom:16px;
}

</style>

<!-- Google Tag Manager -->
<script>
(function(w,d,s,l,i){w[l]=w[l]||[];w[l].push({'gtm.start':
new Date().getTime(),event:'gtm.js'});var f=d.getElementsByTagName(s)[0],
j=d.createElement(s),dl=l!='dataLayer'?'&l='+l:'';j.async=true;j.src=
'https://www.googletagmanager.com/gtm.js?id='+i+dl;
f.parentNode.insertBefore(j,f);
})(window,document,'script','dataLayer','GTM-NTDX5N22');
</script>
<!-- End Google Tag Manager -->

</head>

<body id="author-details">
        <!-- Google Tag Manager (noscript) --> <noscript> <iframe src="https://www.googletagmanager.com/ns.html?id=GTM-NTDX5N22" height="0" width="0" style="display:none;visibility:hidden"> </iframe> </noscript> <!-- End Google Tag Manager (noscript) -->

<main class="container pb-5 pt-0">
  <section class="blogs-header" id="blog">
    <div class="blog-hero">
      <div class="hero-actions d-flex justify-content-between">
        <button aria-label="back" class="btn btn-link text" onclick="history.back()">
          ← Back
        </button>
      </div>

      <div class="author-detail-card py-3 px-0">
        <div class="d-flex gap-3 flex-wrap">
          <div class="col">
            <img src="<?php echo $profile_img; ?>" alt="<?php echo $author_full_name; ?>" class="rounded w-100" />
          </div>
          <div class="author-detail-body flex-grow-1 col-5">
            <div class="d-flex align-items-start justify-content-between flex-wrap">
              <div>
               <h1 class="author-detail-name mb-1"><?php echo $author_full_name; ?></h1>
                <!--<a class="author-detail-handle d-block mb-2" href="#"><?php //echo $handle; ?></a>-->
                <div class="author-meta mt-2">
                  <!--<div class="meta-item"><strong>Born:</strong> <?php echo $birth_date; ?></div>-->
                  <div class="meta-item"><strong>Location:</strong> <?php echo $country; ?></div>
                  <!--<div class="meta-item"><strong>Email:</strong> <?php echo $email; ?></div>-->
                </div>
                <!--<div class="author-stats mt-3 d-flex flex-wrap gap-3">-->
                <!--  <div class="meta-item"><strong>Stories:</strong> <?php echo intval($stats['blog_count']); ?></div>-->
                <!--  <div class="meta-item"><strong>Likes:</strong> <?php echo intval($stats['total_likes']); ?></div>-->
                <!--</div>-->
                <?php if ($facebook || $instagram || $twitter || $tiktok || $youtube ||$medium ||$awedience): ?>
                <div class="social-row d-flex flex-wrap gap-2 mt-3">
              
                  <?php if ($instagram): ?>
                    <a class="social-btn" href="<?php echo htmlspecialchars($instagram); ?>" target="_blank" rel="noopener noreferrer"><svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="#111111" class="bi bi-instagram" viewBox="0 0 16 16">
  <path d="M8 0C5.829 0 5.556.01 4.703.048 3.85.088 3.269.222 2.76.42a3.9 3.9 0 0 0-1.417.923A3.9 3.9 0 0 0 .42 2.76C.222 3.268.087 3.85.048 4.7.01 5.555 0 5.827 0 8.001c0 2.172.01 2.444.048 3.297.04.852.174 1.433.372 1.942.205.526.478.972.923 1.417.444.445.89.719 1.416.923.51.198 1.09.333 1.942.372C5.555 15.99 5.827 16 8 16s2.444-.01 3.298-.048c.851-.04 1.434-.174 1.943-.372a3.9 3.9 0 0 0 1.416-.923c.445-.445.718-.891.923-1.417.197-.509.332-1.09.372-1.942C15.99 10.445 16 10.173 16 8s-.01-2.445-.048-3.299c-.04-.851-.175-1.433-.372-1.941a3.9 3.9 0 0 0-.923-1.417A3.9 3.9 0 0 0 13.24.42c-.51-.198-1.092-.333-1.943-.372C10.443.01 10.172 0 7.998 0zm-.717 1.442h.718c2.136 0 2.389.007 3.232.046.78.035 1.204.166 1.486.275.373.145.64.319.92.599s.453.546.598.92c.11.281.24.705.275 1.485.039.843.047 1.096.047 3.231s-.008 2.389-.047 3.232c-.035.78-.166 1.203-.275 1.485a2.5 2.5 0 0 1-.599.919c-.28.28-.546.453-.92.598-.28.11-.704.24-1.485.276-.843.038-1.096.047-3.232.047s-2.39-.009-3.233-.047c-.78-.036-1.203-.166-1.485-.276a2.5 2.5 0 0 1-.92-.598 2.5 2.5 0 0 1-.6-.92c-.109-.281-.24-.705-.275-1.485-.038-.843-.046-1.096-.046-3.233s.008-2.388.046-3.231c.036-.78.166-1.204.276-1.486.145-.373.319-.64.599-.92s.546-.453.92-.598c.282-.11.705-.24 1.485-.276.738-.034 1.024-.044 2.515-.045zm4.988 1.328a.96.96 0 1 0 0 1.92.96.96 0 0 0 0-1.92m-4.27 1.122a4.109 4.109 0 1 0 0 8.217 4.109 4.109 0 0 0 0-8.217m0 1.441a2.667 2.667 0 1 1 0 5.334 2.667 2.667 0 0 1 0-5.334"/>
</svg></a>
                  <?php endif; ?>
                  <?php if ($twitter): ?>
                    <a class="social-btn" href="<?php echo htmlspecialchars($twitter); ?>" target="_blank" rel="noopener noreferrer"><svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="#111" class="bi bi-twitter-x" viewBox="0 0 16 16">
                      <path d="M12.6.75h2.454l-5.36 6.142L16 15.25h-4.937l-3.867-5.07-4.425 5.07H.316l5.733-6.57L0 .75h5.063l3.495 4.633L12.601.75Zm-.86 13.028h1.36L4.323 2.145H2.865z"/>
                    </svg></a>
                  <?php endif; ?>
                  <?php if ($medium): ?>
                    <a class="social-btn"
                       href="<?php echo htmlspecialchars($medium); ?>"
                       target="_blank"
                       rel="noopener noreferrer">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="#111" class="bi bi-medium" viewBox="0 0 16 16">
  <path d="M9.025 8c0 2.485-2.02 4.5-4.513 4.5A4.506 4.506 0 0 1 0 8c0-2.486 2.02-4.5 4.512-4.5A4.506 4.506 0 0 1 9.025 8m4.95 0c0 2.34-1.01 4.236-2.256 4.236S9.463 10.339 9.463 8c0-2.34 1.01-4.236 2.256-4.236S13.975 5.661 13.975 8M16 8c0 2.096-.355 3.795-.794 3.795-.438 0-.793-1.7-.793-3.795 0-2.096.355-3.795.794-3.795.438 0 .793 1.699.793 3.795"/>
</svg>
                    </a>
                    <?php endif; ?>
                    
                    <?php if ($awedience): ?>
                    <a class="social-btn"
                       href="<?php echo htmlspecialchars($awedience); ?>"
                       target="_blank"
                       rel="noopener noreferrer">
                        <!--<img src="../src/images/logo.svg" alt="Awedience" />-->
                        <img src="<?php echo rtrim(BASE_URL, '/'); ?>/src/images/logo.svg" alt="Awedience" />

                    </a>
                    <?php endif; ?>
              
                  <?php if ($youtube): ?>
                    <a class="social-btn" href="<?php echo htmlspecialchars($youtube); ?>" target="_blank" rel="noopener noreferrer"><img src="../src/images/social-icon/youtube.svg" alt="YouTube"/></a>
                  <?php endif; ?>
                  <a class="social-btn" href=""><svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="#111" class="bi bi-linkedin" viewBox="0 0 16 16">
                  <path d="M0 1.146C0 .513.526 0 1.175 0h13.65C15.474 0 16 .513 16 1.146v13.708c0 .633-.526 1.146-1.175 1.146H1.175C.526 16 0 15.487 0 14.854zm4.943 12.248V6.169H2.542v7.225zm-1.2-8.212c.837 0 1.358-.554 1.358-1.248-.015-.709-.52-1.248-1.342-1.248S2.4 3.226 2.4 3.934c0 .694.521 1.248 1.327 1.248zm4.908 8.212V9.359c0-.216.016-.432.08-.586.173-.431.568-.878 1.232-.878.869 0 1.216.662 1.216 1.634v3.865h2.401V9.25c0-2.22-1.184-3.252-2.764-3.252-1.274 0-1.845.7-2.165 1.193v.025h-.016l.016-.025V6.169h-2.4c.03.678 0 7.225 0 7.225z"/>
                </svg></a>
                </div>
                <?php endif; ?>
                
                
                
              </div>
              <div class="author-actions d-flex text-end w-100">
                <button style="border: none;background: none;" id="favoriteButton" class="fav-btn d-flex <?php echo $is_favorite ? 'btn-danger' : 'btn-outline-danger'; ?> align-items-center gap-2" onclick="toggleFavoriteAuthor(<?php echo $author_id; ?>)">
                  <img src="<?php echo rtrim(BASE_URL, '/'); ?>/src/images/social-icon/heart.svg" alt="Favorite" style="width:18px;height:18px;" />
                  <!--<span><?php //echo $is_favorite ? 'Remove favourites' : 'Add to favourites'; ?></span>-->
                </button>
                <button  style="border: none;background: none;" aria-label="share" data-blog-id="<?php echo $row['id']; ?>" title="Share this blog" onclick="shareBlog()">
                   <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="#fff"
                            class="bi bi-share" viewBox="0 0 16 16">
                            <path
                                d="M13.5 1a1.5 1.5 0 1 0 0 3 1.5 1.5 0 0 0 0-3M11 2.5a2.5 2.5 0 1 1 .603 1.628l-6.718 3.12a2.5 2.5 0 0 1 0 1.504l6.718 3.12a2.5 2.5 0 1 1-.488.876l-6.718-3.12a2.5 2.5 0 1 1 0-3.256l6.718-3.12A2.5 2.5 0 0 1 11 2.5m-8.5 4a1.5 1.5 0 1 0 0 3 1.5 1.5 0 0 0 0-3m11 5.5a1.5 1.5 0 1 0 0 3 1.5 1.5 0 0 0 0-3" />
                        </svg>
                </button>
              </div>
            </div>
           
          </div>
         <div class="author-bio">
            <?php echo html_entity_decode($author['bio']); ?>
        </div>
        </div>
      </div>
    </div>

    <article class="mt-3">
      <div class="d-flex justify-content-between align-items-center mb-3">
        <h5 class="mb-0" style="color: #fff;display: block;width: 100%;">Recent subtext</h5> 
      </div>
      <div class="d-grid gap-3" id="relatedBlogs">
        <?php if (mysqli_num_rows($recent_blogs_result) > 0): ?>
          <?php while ($blog = mysqli_fetch_assoc($recent_blogs_result)): ?>
            <div class="mt-2">
              <article class="article-card p-2">
                <div class=" gap-3 flex-wrap">
                  <div class="article-content flex-grow-1">
                    <h3 class="article-title">
                      <!--<a href="./blog_details.php?id=<?php echo $blog['id']; ?>"><?php echo htmlspecialchars($blog['short_title']); ?></a>-->
                      <a href="<?php echo htmlspecialchars(blog_url($blog)); ?>"><?php echo htmlspecialchars($blog['short_title']); ?></a>
                    </h3>
                  </div>
                  <div>
                    <img src="<?php echo resolve_blog_image($blog['blog_image']); ?>" alt="<?php echo htmlspecialchars($blog['short_title']); ?>" class="article-image" />
                  </div>
                </div>
                <div class="article-meta d-flex align-items-center justify-content-between mt-2">
                  <div class="article-author d-flex align-items-center gap-2">
                    <img src="<?php echo $profile_img; ?>" alt="<?php echo $author_full_name; ?>" class="article-author-avatar" />
                    <span class="article-author-name"><?php echo $author_full_name; ?></span>
                  </div>
                  <span class="article-read-time"><?php echo $blog['blog_date'] ? date('d M Y', strtotime($blog['blog_date'])) : 'Published'; ?></span>
                </div>
              </article>
            </div>
          <?php endwhile; ?>
        <?php else: ?>
          <!--<p class="text-muted">No recent blogs found for this author.</p>-->
        <?php endif; ?>
      </div>
    </article>
  </section>
</main>

<script>
async function toggleFavoriteAuthor(authorId) {
    try {
        const response = await fetch(window.location.pathname + '?id=' + authorId, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/x-www-form-urlencoded',
            },
            body: `action=toggle_favorite&author_id=${authorId}`
        });
        const data = await response.json();
        if (data.status === 'success') {
            const button = document.getElementById('favoriteButton');
            if (data.is_favorite) {
                button.classList.remove('btn-outline-danger');
                button.classList.add('btn-danger');
                button.querySelector('span').textContent = 'Remove Favourites';
            } else {
                button.classList.remove('btn-danger');
                button.classList.add('btn-outline-danger');
                button.querySelector('span').textContent = 'Add to Favourites';
            }
        } else {
            alert(data.message || 'Unable to update Favourites author.');
        }
    } catch (error) {
        console.error(error);
        alert('Unable to update Favourites author.');
    }
}
</script>
<script type="application/ld+json">
{
 "@context":"https://schema.org",
 "@type":"ProfilePage",
 "url":"<?=$canonical?>",
 "mainEntity":{
    "@type":"Person",
    "name":"<?=$author['name']?>",
    "url":"<?=$canonical?>",
    "description":"<?=strip_tags($author['bio'])?>",
    "image":"<?=$authorImage?>"
 }
}
</script>
<?php include('footer.php'); ?>

<script>window.dataLayer=window.dataLayer||[];window.dataLayer.push({event:'author_view',author_id:'<?php echo $author_id ?>',author_name:'<?php echo $display_tag ?>'});</script>


