<?php
session_start();
include('config.php');

function resolve_blog_image($path) {
    if (empty($path)) {
        return '../src/images/placeholder.jpg';
    }
    if (preg_match('/^https?:\/\//i', $path)) {
        return $path;
    }
    if (strpos($path, '../') === 0 || strpos($path, './') === 0) {
        return $path;
    }
    return '../Adminto/src/src/uploads/blog/' . ltrim($path, '/');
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

$recent_blogs_query = "SELECT id, short_title, short_desc, blog_image, blog_date FROM blog WHERE blog_author_id = $author_id AND status = 1 ORDER BY blog_date DESC LIMIT 6";
$recent_blogs_result = mysqli_query($conn, $recent_blogs_query);

$author_full_name = htmlspecialchars($author['display_name'] ?: trim($author['first_name'] . ' ' . $author['last_name']));
$profile_img = !empty($author['profile_img']) ? '../Adminto/src/src/uploads/blog/' . htmlspecialchars($author['profile_img']) : '../src/images/placeholder.jpg';
$handle = '@' . strtolower(str_replace(' ', '', $author_full_name));
$birth_date = $author['dob'] ? date('d M Y', strtotime($author['dob'])) : 'Unknown';
$country = !empty($author['country']) ? htmlspecialchars($author['country']) : 'Unknown';
$email = !empty($author['email_id']) ? htmlspecialchars($author['email_id']) : 'Not available';
$facebook = !empty($author['facebook']) ? trim($author['facebook']) : '';
$instagram = !empty($author['instagram']) ? trim($author['instagram']) : '';
$twitter = !empty($author['twitter']) ? trim($author['twitter']) : '';
$tiktok = !empty($author['tiktok']) ? trim($author['tiktok']) : '';
$youtube = !empty($author['youtube']) ? trim($author['youtube']) : '';
$bio = trim($author['bio'] ?? '');

$author_bio = $bio !== ''
    ? nl2br(htmlspecialchars($bio))
    : nl2br(htmlspecialchars($author_full_name . ' is a featured author on Awedience. Follow this author to read the latest stories and commentary.'));
// $author_bio = !empty($author['bio']) ? htmlspecialchars($author['bio']) : nl2br(htmlspecialchars($author_full_name . ' is a featured author on Awedience. Follow this author to read the latest stories and commentary.'));

?>
<!doctype html>
<html lang="en">

<head>
<meta charset="utf-8" />
<meta name="viewport" content="width=device-width,initial-scale=1" />
<title><?php echo $author_full_name; ?> — Author Details</title>
<link rel="stylesheet" href="../src/css/blog.css" />
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet"/>
<link href="../src/css/style.css" rel="stylesheet" />
<link href="../src/css/headers.css" rel="stylesheet" />
<style>
        .text {
        color: var(--text);
        text-decoration: none;
    }
</style>
</head>

<body id="author-details">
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
                <h3 class="author-detail-name mb-1"><?php echo $author_full_name; ?></h3>
                <a class="author-detail-handle d-block mb-2" href="#"><?php echo $handle; ?></a>
                <div class="author-meta mt-2">
                  <!--<div class="meta-item"><strong>Born:</strong> <?php echo $birth_date; ?></div>-->
                  <div class="meta-item"><strong>Location:</strong> <?php echo $country; ?></div>
                  <!--<div class="meta-item"><strong>Email:</strong> <?php echo $email; ?></div>-->
                </div>
                <!--<div class="author-stats mt-3 d-flex flex-wrap gap-3">-->
                <!--  <div class="meta-item"><strong>Stories:</strong> <?php echo intval($stats['blog_count']); ?></div>-->
                <!--  <div class="meta-item"><strong>Likes:</strong> <?php echo intval($stats['total_likes']); ?></div>-->
                <!--</div>-->
                <?php if ($facebook || $instagram || $twitter || $tiktok || $youtube): ?>
                <div class="social-row d-flex flex-wrap gap-2 mt-3">
                  <?php if ($facebook): ?>
                    <!--<a class="social-btn" href="<?php echo htmlspecialchars($facebook); ?>" target="_blank" rel="noopener noreferrer"><img src="../src/images/social-icon/facebook.svg" alt="Facebook"/></a>-->
                  <?php endif; ?>
                  <?php if ($instagram): ?>
                    <a class="social-btn" href="<?php echo htmlspecialchars($instagram); ?>" target="_blank" rel="noopener noreferrer"><img src="../src/images/social-icon/insta.svg" alt="Instagram"/></a>
                  <?php endif; ?>
                  <?php if ($twitter): ?>
                    <a class="social-btn" href="<?php echo htmlspecialchars($twitter); ?>" target="_blank" rel="noopener noreferrer"><svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="#fff" class="bi bi-twitter-x" viewBox="0 0 16 16">
  <path d="M12.6.75h2.454l-5.36 6.142L16 15.25h-4.937l-3.867-5.07-4.425 5.07H.316l5.733-6.57L0 .75h5.063l3.495 4.633L12.601.75Zm-.86 13.028h1.36L4.323 2.145H2.865z"/>
</svg></a>
                  <?php endif; ?>
                  <?php if ($tiktok): ?>
                    <!--<a class="social-btn" href="<?php echo htmlspecialchars($tiktok); ?>" target="_blank" rel="noopener noreferrer"><img src="../src/images/social-icon/tiktok.svg" alt="TikTok"/></a>-->
                  <?php endif; ?>
                  <?php if ($youtube): ?>
                    <a class="social-btn" href="<?php echo htmlspecialchars($youtube); ?>" target="_blank" rel="noopener noreferrer"><img src="../src/images/social-icon/youtube.svg" alt="YouTube"/></a>
                  <?php endif; ?>
                  <a class="social-btn" href=""><svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="#0077B5" class="bi bi-linkedin" viewBox="0 0 16 16">
  <path d="M0 1.146C0 .513.526 0 1.175 0h13.65C15.474 0 16 .513 16 1.146v13.708c0 .633-.526 1.146-1.175 1.146H1.175C.526 16 0 15.487 0 14.854zm4.943 12.248V6.169H2.542v7.225zm-1.2-8.212c.837 0 1.358-.554 1.358-1.248-.015-.709-.52-1.248-1.342-1.248S2.4 3.226 2.4 3.934c0 .694.521 1.248 1.327 1.248zm4.908 8.212V9.359c0-.216.016-.432.08-.586.173-.431.568-.878 1.232-.878.869 0 1.216.662 1.216 1.634v3.865h2.401V9.25c0-2.22-1.184-3.252-2.764-3.252-1.274 0-1.845.7-2.165 1.193v.025h-.016l.016-.025V6.169h-2.4c.03.678 0 7.225 0 7.225z"/>
</svg></a>
                </div>
                <?php endif; ?>
              </div>
              <div class="author-actions text-end w-100">
                <button id="favoriteButton" class="fav-btn d-flex <?php echo $is_favorite ? 'btn-danger' : 'btn-outline-danger'; ?> align-items-center gap-2" onclick="toggleFavoriteAuthor(<?php echo $author_id; ?>)">
                  <img src="../src/images/social-icon/heart.svg" alt="Favorite" style="width:18px;height:18px;" />
                  <span><?php echo $is_favorite ? 'Remove favourites' : 'Add to favourites'; ?></span>
                </button>
              </div>
            </div>
           
          </div>
           <p class="author-bio mt-3">
                <?php echo $author_bio; ?>
            </p>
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
                      <a href="./blog_details.php?id=<?php echo $blog['id']; ?>"><?php echo htmlspecialchars($blog['short_title']); ?></a>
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

<?php include('footer.php'); ?>

