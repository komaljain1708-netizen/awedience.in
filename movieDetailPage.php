<?php
include_once('./includes/connect.php');
include_once('./api/detail.php');
include_once('./api/making.php');
include_once('./api/setData.php');
require_once __DIR__ . '/api/tmdb_api.php';

$params = $_GET;
// $params['action'] = 'watchlist';
// $query = http_build_query($params);
$currentPage = basename($_SERVER['PHP_SELF']);

$id = isset($_GET['movie_id']) ? (int) $_GET['movie_id'] : 0;
$user_id = $_SESSION['id'] ?? 0;
$type = 'movie'; 
$movieMarkedWatched = false;
$movieUnmarkedWatched = false;


// echo $getaction = get_favorites_by_id($id, $user_id, $action, $type);
if ($user_id > 0 && isset($_GET['action'])) {
   $action = $_GET['action']; 
  // movie_action($id, $user_id, $action, $type);
  $actionResult = movie_action($id, $user_id, $action, $type);
  $movieMarkedWatched = $action === 'watched' && $actionResult === 1;
  $movieUnmarkedWatched = $action === 'watched' && $actionResult === 2;

}

$id = isset($_GET['movie_id']) ? (int) $_GET['movie_id'] : 0;
$rowmov = detail('movie', $id);
// echo "<pre>";
// print_r($rowmov);exit;
$moviename = $rowmov['title'];
$canonicalMovieUrl = movie_url($moviename, $id);
$pageCanonical = 'https://awedience.in' . $canonicalMovieUrl;
$pageTitle = $moviename . ': Cast, Trailer and Where to Watch | Awedience';

// Use the locally stored overview for the SEO description, rather than API text.
$movieOverview = '';
$overviewStmt = mysqli_prepare($dbc, 'SELECT title, overview, poster_path, release_date, genre_names, original_language FROM movie_list WHERE tmdb_id = ? LIMIT 1');
if ($overviewStmt) {
    mysqli_stmt_bind_param($overviewStmt, 'i', $id);
    mysqli_stmt_execute($overviewStmt);
    $overviewResult = mysqli_stmt_get_result($overviewStmt);
    $overviewRow = mysqli_fetch_assoc($overviewResult);
    $movieOverview = $overviewRow['overview'] ?? '';
    mysqli_stmt_close($overviewStmt);
}

function movie_meta_description($title, $overview) {
    $title = trim(preg_replace('/\s+/', ' ', strip_tags(html_entity_decode($title, ENT_QUOTES, 'UTF-8'))));
    $overview = trim(preg_replace('/\s+/', ' ', strip_tags(html_entity_decode($overview, ENT_QUOTES, 'UTF-8'))));
    $fallback = 'Explore ' . $title . ', including its cast, trailer, runtime and where to watch. Save it to your Awedience watchlist.';

    if ($overview === '') {
        return mb_substr($fallback, 0, 160);
    }

    $prefix = 'Explore ' . $title . ', ';
    $suffix = '. View the cast, trailer, runtime and where to watch.';
    $available = max(20, 160 - mb_strlen($prefix) - mb_strlen($suffix));

    if (mb_strlen($overview) > $available) {
        $overview = rtrim(mb_substr($overview, 0, $available - 1));
        $lastSpace = mb_strrpos($overview, ' ');
        if ($lastSpace !== false) {
            $overview = mb_substr($overview, 0, $lastSpace);
        }
        $overview .= '…';
    }

    return $prefix . $overview . $suffix;
}

$pageDescription = movie_meta_description($moviename, $movieOverview);

// Only direct legacy PHP requests redirect. Rewritten /movies/... requests
// retain their clean URL and therefore never create a redirect chain.
$requestPath = parse_url($_SERVER['REQUEST_URI'] ?? '', PHP_URL_PATH);
if ($requestPath === '/movieDetailPage.php' && empty($_GET['action'])) {
    header('Location: ' . $canonicalMovieUrl, true, 301);
    exit;
}

// Build structured Movie data from the stored movie record and the existing
// detail/credits data already used by this page for runtime, cast and director.
$movieRecord = $overviewRow ?? [];
$schemaOverview = trim(preg_replace('/\s+/', ' ', strip_tags(html_entity_decode($movieRecord['overview'] ?? $rowmov['overview'] ?? '', ENT_QUOTES, 'UTF-8'))));
$schemaPosterPath = $movieRecord['poster_path'] ?? $rowmov['poster_path'] ?? '';
$schemaImage = preg_match('/^https?:\/\//i', $schemaPosterPath)
    ? $schemaPosterPath
    : (!empty($schemaPosterPath) ? 'https://image.tmdb.org/t/p/w500' . $schemaPosterPath : '');
$schemaGenres = array_values(array_filter(array_map('trim', explode(',', $movieRecord['genre_names'] ?? ''))));
if (!$schemaGenres && !empty($rowmov['genres'])) {
    $schemaGenres = array_values(array_filter(array_map(function ($genre) {
        return $genre['name'] ?? '';
    }, $rowmov['genres'])));
}
$movieCredits = moviecast($id);
$schemaActors = [];
foreach (array_slice($movieCredits['cast'] ?? [], 0, 10) as $castMember) {
    if (!empty($castMember['name'])) {
        $schemaActors[] = ['@type' => 'Person', 'name' => $castMember['name']];
    }
}
$schemaDirectors = [];
foreach ($movieCredits['crew'] ?? [] as $crewMember) {
    if (($crewMember['job'] ?? '') === 'Director' && !empty($crewMember['name'])) {
        $schemaDirectors[] = ['@type' => 'Person', 'name' => $crewMember['name']];
    }
}
$movieJsonLd = [
    '@context' => 'https://schema.org',
    '@type' => 'Movie',
    '@id' => $pageCanonical . '#movie',
    'url' => $pageCanonical,
    'name' => $movieRecord['title'] ?? $moviename,
    'description' => $schemaOverview,
    'image' => $schemaImage,
    'dateCreated' => $movieRecord['release_date'] ?? $rowmov['release_date'] ?? null,
    'duration' => !empty($rowmov['runtime']) ? 'PT' . (int) $rowmov['runtime'] . 'M' : null,
    'genre' => $schemaGenres,
    'director' => $schemaDirectors,
    'actor' => $schemaActors,
    'isPartOf' => ['@id' => 'https://awedience.in/#website'],
    'inLanguage' => $movieRecord['original_language'] ?? $rowmov['original_language'] ?? 'en'
];
$movieJsonLd = array_filter($movieJsonLd, function ($value) {
    return $value !== null && $value !== '' && $value !== [];
});

$backdrops = movieimage($id);
// echo "<pre>";print_r($backdrops);exit;
//$bts = searchMovieWithVideos($moviename);
$movieimg = $rowmov['poster_path'];
$path = "http://image.tmdb.org/t/p/w500/" . $movieimg;
$imgBase = "https://image.tmdb.org/t/p/w500";
// $sql = "SELECT * FROM movie_list WHERE tmdb_id = $id";
// $res = mysqli_query($dbc, $sql);
// $movie = mysqli_fetch_assoc($res);

$posterPath = !empty($movie['poster_path']) 
    ? 'https://image.tmdb.org/t/p/w500' . $movie['poster_path'] 
    : SITE_URL . 'src/images/cover-pic.jpg';
    
$protocol = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off' 
            || $_SERVER['SERVER_PORT'] == 443) ? "https://" : "http://";

// Host (domain)
$host = $_SERVER['HTTP_HOST'];

// Request URI (path + query string)
$requestUri = $_SERVER['REQUEST_URI'];

$url =  $protocol . $host . $requestUri;

$whatsappURL = "https://wa.me/?text=" . urlencode($url);

?>
  
 <?php  include_once('./includes/header.php'); ?>
 
     <?php if ($movieMarkedWatched) { ?>
    <script>
      window.dataLayer = window.dataLayer || [];
      window.dataLayer.push({
        event: 'movie_mark_watched',
        movie_id: <?= json_encode((string) $id) ?>,
        movie_title: <?= json_encode($moviename) ?>
      });
    </script>
    <?php } ?>
    
    <?php if ($movieUnmarkedWatched) { ?>
    <script>
      window.dataLayer = window.dataLayer || [];
      window.dataLayer.push({
        event: 'movie_unmark_watched',
        movie_id: <?= json_encode((string) $id) ?>,
        movie_title: <?= json_encode($moviename) ?>
      });
    </script>
    <?php } ?>
    
    <meta property="og:type" content="website">
    <meta property="og:title" content="<?= htmlspecialchars($moviename) ?>">
    <meta property="og:url" content="https://awedience.in<?= htmlspecialchars($canonicalMovieUrl) ?>">
    <meta property="og:image" content="<?= $posterPath ?>">

    <meta property="og:image:secure_url" content="<?= $posterPath ?>">
    <meta property="og:image:type" content="image/jpeg">
    <meta property="og:image:width" content="1200">
    <meta property="og:image:height" content="630">

    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:image" content="<?= $posterPath ?>">
<style>
.toggleTab {
  cursor: pointer;
  opacity: 0.6;
  border-bottom: 2px solid transparent;
}

.toggleTab.active {
  opacity: 1;
  border-bottom: 2px solid #fff;
}
  .movie-overview::first-letter {
    color: #f4c51b;            /* Highlight color */
    text-transform: uppercase;
    font-weight: 700;          /* Bold first letter */
    font-size: 2.2em;          /* Larger first letter */
    font-family: "Playfair Display", serif; /* Elegant serif style */
  }
</style>

  <div class="container-xxl mt-5 pt-4">
    <div class="row">

      <!-- Movie Header Section -->
      <?php
$trailer = null;

foreach (($rowmov['videos']['results'] ?? []) as $video) {
    if (
        ($video['type'] ?? '') === 'Trailer' &&
        ($video['site'] ?? '') === 'YouTube'
    ) {
        $trailer = $video;
        break;
    }
}

$backdropPath = $rowmov['backdrop_path'] ?? '';
$hasTrailer = !empty($trailer['key']);
$hasBackdrop = !empty($backdropPath);

if ($hasTrailer || $hasBackdrop) {
?>

<!-- Movie Header Section -->
<section class="py-2 position-relative clearfix py-1">
    <div class="youTube">

        <?php if ($hasTrailer) { ?>

            <iframe
                id="trailerFrame"
                width="100%"
                height="200"
                src="https://www.youtube.com/embed/<?php echo htmlspecialchars($trailer['key']); ?>?enablejsapi=1&autoplay=0&mute=1"
                allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture">
            </iframe>

        <?php } elseif ($hasBackdrop) {

            $imgpath = $imgBase . $backdropPath;
        ?>

            <img
                id="trailerPoster"
                src="<?php echo htmlspecialchars($imgpath); ?>"
                width="100%"
                height="200"
                class="w-100 rounded"
                alt="<?php echo htmlspecialchars($moviename); ?>"
                style="object-fit:cover;"
            />

        <?php } ?>

    </div>
</section>

<?php
}
?>


      <section class="color_white d-flex">
        <div class="me-3 flex-shrink-0 col postion-relative">
            <?php
            if(isset($rowmov['poster_path']) && !empty($rowmov['poster_path'])){
                $img = $imgBase . $rowmov['poster_path'];
            }else{
                $img = "https://ui-avatars.com/api/?name=NA&background=ccc&color=555&size=300";
            }
            ?>
          <img id="moviePoster" src="<?php echo $img; ?>" alt="" class="w-100 rounded border profile-option1" data-img=<?php echo $img; ?>/>
          <div id="contextMenu1">
    <button id="setProfileBtn">Set as Profile Image</button>
</div>
        </div>
        <div class="col-8 movie_rate">
          <h2 class="mb-1 movie_color" id="movieTitle"><?php echo htmlspecialchars($rowmov['title']??''); ?></h2>
     
          <span class="font12 imdb_color" id="movieMeta">
              <?php $year = explode('-', $rowmov['release_date']); ?>
              <strong>Year:</strong> <?php echo $year[0]; ?><br>
              <strong>Genre:</strong> <?php echo implode(', ', array_column($rowmov['genres'], 'name')); ?><br>
              <strong>Feature Type:</strong> Movie<br>
              <strong>Duration:</strong> <?php echo $rowmov['runtime']; ?> min <br>
              <strong>Rating:</strong> <?php echo number_format($rowmov['vote_average'], 1); ?>/10 ⭐
          </span>
          <!--<span class="font12 imdb_color" id="movieRating"></span> -->
          <!--<div class="w-100 text-right">-->
              
               <!--<a href="<?php echo $whatsappURL; ?>" class="btn p-0 border-0 bg-transparent" target="_blank">-->
                 
          <!--<button class="btn p-0 border-0 bg-transparent" data-toggle="modal" data-target="#exampleModal">-->
            <!--<img src="./src/images/shar-movie.png" alt="" /></a>-->
<!--                <a href="https://www.facebook.com/sharer/sharer.php?u=<?php echo $url; ?>" class="btn p-0 border-0 bg-transparent" target="_blank">Facebook-->
<!--</a>-->
<!--  <a href="https://t.me/share/url?url=<?php echo $url; ?>" target="_blank">Telegram</a><br>-->
<!--<a href="#" onclick="shareOnInstagram()">-->
<!--    <img src="instagram-icon.png" alt="Instagram" width="24">-->
<!--  </a>-->
          <!--</div>-->
          
           <div class="d-flex justify-content-start gap-3 py-1">
        <button class="btn p-0 border-0 bg-transparent" onclick="shareOnWhatsApp('<?php echo $url; ?>')" target="_blank">
                <img src="./src/images/shar-movie.svg"/>
              </button>
              
            <?php if(isset($_SESSION['id']) && !empty($_SESSION['id'])){ ?>
<!--              <button class="btn p-0 border-0 bg-transparent" data-toggle="modal" data-target="#movieDetailModal" >-->
<!--            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="#f4c51b" class="bi bi-plus-circle" viewBox="0 0 16 16">-->
<!--  <path d="M8 15A7 7 0 1 1 8 1a7 7 0 0 1 0 14m0 1A8 8 0 1 0 8 0a8 8 0 0 0 0 16"/>-->
<!--  <path d="M8 4a.5.5 0 0 1 .5.5v3h3a.5.5 0 0 1 0 1h-3v3a.5.5 0 0 1-1 0v-3h-3a.5.5 0 0 1 0-1h3v-3A.5.5 0 0 1 8 4"/>-->
<!--</svg>-->
<!--             </button>-->

<?php
$isSelected =
    get_favorites_by_id($_GET['movie_id'], $user_id, 'watchlist', $type) == 'color_yellow' ||
    get_favorites_by_id($_GET['movie_id'], $user_id, 'recommend', $type) == 'color_yellow' ||
    get_favorites_by_id($_GET['movie_id'], $user_id, 'watchingnow', $type) == 'color_yellow';
?>



<button class="btn p-0 border-0 bg-transparent"
        data-toggle="modal"
        data-target="#movieDetailModal">

    <svg xmlns="http://www.w3.org/2000/svg"
         width="24"
         height="24"
         fill="<?php echo $isSelected ? '#f4c51b' : '#ffffff'; ?>"
         class="bi bi-plus-circle"
         viewBox="0 0 16 16">
        <path d="M8 15A7 7 0 1 1 8 1a7 7 0 0 1 0 14m0 1A8 8 0 1 0 8 0a8 8 0 0 0 0 16"/>
        <path d="M8 4a.5.5 0 0 1 .5.5v3h3a.5.5 0 0 1 0 1h-3v3a.5.5 0 0 1-1 0v-3h-3a.5.5 0 0 1 0-1h3v-3A.5.5 0 0 1 8 4"/>
    </svg>

</button>
            
              <!--<button class="btn p-0 border-0 bg-transparent"  id="eyeButton">-->
              <!--  <img src="./src/images/<?php //echo get_favorites_by_eye($_GET['movie_id'], $user_id, 'watched', $type); ?>" alt="" id="eyeToggle" style="cursor: pointer; height: 24px;" />-->
              <!--</button>-->
              <a href="<?php echo $currentPage.'?'.http_build_query(array_merge($params, ['action' => 'watched'])); ?>" class="btn p-0 border-0 bg-transparent">
                  <img src="./src/images/<?php echo get_favorites_by_eye($_GET['movie_id'], $user_id, 'watched', $type); ?>" alt="" id="eyeToggle" style="cursor: pointer; height: 24px;" />
              </a>
              <?php if(isset($_SESSION['id']) && ($_SESSION['id'] == 1 || $_SESSION['id'] == 2 || $_SESSION['id'] == 9 || $_SESSION['id'] == 7)){
              $thatSelected = get_favorites_by_id($_GET['movie_id'], 7, 'soft', $type) == 'color_yellow';
              ?>
              <a href="<?php echo $currentPage.'?'.http_build_query(array_merge($params, ['action' => 'soft'])); ?>"><svg xmlns="http://www.w3.org/2000/svg" width="23" height="23" fill="<?php echo $thatSelected ? '#f4c51b' : '#ffffff'; ?>" class="bi bi-feather" viewBox="0 0 16 16">
  <path d="M15.807.531c-.174-.177-.41-.289-.64-.363a3.8 3.8 0 0 0-.833-.15c-.62-.049-1.394 0-2.252.175C10.365.545 8.264 1.415 6.315 3.1S3.147 6.824 2.557 8.523c-.294.847-.44 1.634-.429 2.268.005.316.05.62.154.88q.025.061.056.122A68 68 0 0 0 .08 15.198a.53.53 0 0 0 .157.72.504.504 0 0 0 .705-.16 68 68 0 0 1 2.158-3.26c.285.141.616.195.958.182.513-.02 1.098-.188 1.723-.49 1.25-.605 2.744-1.787 4.303-3.642l1.518-1.55a.53.53 0 0 0 0-.739l-.729-.744 1.311.209a.5.5 0 0 0 .443-.15l.663-.684c.663-.68 1.292-1.325 1.763-1.892.314-.378.585-.752.754-1.107.163-.345.278-.773.112-1.188a.5.5 0 0 0-.112-.172M3.733 11.62C5.385 9.374 7.24 7.215 9.309 5.394l1.21 1.234-1.171 1.196-.027.03c-1.5 1.789-2.891 2.867-3.977 3.393-.544.263-.99.378-1.324.39a1.3 1.3 0 0 1-.287-.018Zm6.769-7.22c1.31-1.028 2.7-1.914 4.172-2.6a7 7 0 0 1-.4.523c-.442.533-1.028 1.134-1.681 1.804l-.51.524zm3.346-3.357C9.594 3.147 6.045 6.8 3.149 10.678c.007-.464.121-1.086.37-1.806.533-1.535 1.65-3.415 3.455-4.976 1.807-1.561 3.746-2.36 5.31-2.68a8 8 0 0 1 1.564-.173"/>
</svg></a>
                    </div>
                <?php } ?>
              <script>
              const eyeButton = document.getElementById('eyeButton');
              const eyeToggle = document.getElementById('eyeToggle');
              let isWatched = false;

            //   eyeButton.addEventListener('click', function() {
               
                
                // isWatched = !isWatched;
                // eyeToggle.src = isWatched 
                // ? './src/images/eye_green_line.svg' 
                // : './src/images/eye_white_line.svg';
                
                 <?php //$acbe =  movie_action($_GET['movie_id'], $user_id, 'watched', 'movie'); ?>;
            //   });
              </script>
              <?php }else{ ?>
            
            <?php } ?>
            </div>
          
        </div>
      </section>
 <!-- model 2 -->
 
 <div class="modal fade" id="movieDetailModal" tabindex="-1" role="dialog"
            aria-labelledby="movieDetailModalLabel" aria-hidden="true">
            <div class="modal-dialog fixed-bottom" role="document">
              <div class="modal-content">
                <div class="bg_blac p-2">
                  <ul class="list-unstyled m-0 d-flex ">
                       <li class="text-center py-3 col">
                      <a href="<?php echo $currentPage.'?'.http_build_query(array_merge($params, ['action' => 'watchlist'])); ?>"  class="text-decoration-none <?php echo get_favorites_by_id($_GET['movie_id'], $user_id, 'watchlist', $type); ?>">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="currentColor"
                          class="bi bi-clock-fill" viewBox="0 0 16 16">
                          <path
                            d="M16 8A8 8 0 1 1 0 8a8 8 0 0 1 16 0M8 3.5a.5.5 0 0 0-1 0V9a.5.5 0 0 0 .252.434l3.5 2a.5.5 0 0 0 .496-.868L8 8.71z" />
                        </svg>
                        <div class="mt-1">Watchlist</div>
                      </a>
                    </li>
                  
                    <li class="text-center py-3 col">

                      <a href="<?php echo $currentPage.'?'.http_build_query(array_merge($params, ['action' => 'recommend'])); ?>" class="text-decoration-none <?php echo get_favorites_by_id($_GET['movie_id'], $user_id, 'recommend', $type); ?>">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="currentColor" class="bi bi-plus-circle" viewBox="0 0 16 16">
                            <path d="M8 15A7 7 0 1 1 8 1a7 7 0 0 1 0 14m0 1A8 8 0 1 0 8 0a8 8 0 0 0 0 16"/>
                            <path d="M8 4a.5.5 0 0 1 .5.5v3h3a.5.5 0 0 1 0 1h-3v3a.5.5 0 0 1-1 0v-3h-3a.5.5 0 0 1 0-1h3v-3A.5.5 0 0 1 8 4"/>
                        </svg>
                        <div class="mt-1">Recommend</div>
                      </a>
                    </li>
                     <li class="text-center py-3 col">
                      <a href="<?php echo $currentPage.'?'.http_build_query(array_merge($params, ['action' => 'watchingnow'])); ?>" class="text-decoration-none <?php echo get_favorites_by_id($_GET['movie_id'], $user_id, 'watchingnow', $type); ?>">
                       <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="currentColor" class="bi bi-play-fill" viewBox="0 0 16 16">
                         <path d="m11.596 8.697-6.363 3.692c-.54.313-1.233-.066-1.233-.697V4.308c0-.63.692-1.01 1.233-.696l6.363 3.692a.802.802 0 0 1 0 1.393"/>
                        </svg>
                        <div class="mt-1">Watching Now</div>
                      </a>
                    </li>
                  </ul>
                </div>
              </div>
            </div>
          </div>
          
          
          <!--<div class="modal fade" id="movieDetailModal" tabindex="-1" role="dialog"-->
          <!--  aria-labelledby="movieDetailModalLabel" aria-hidden="true">-->
          <!--  <div class="modal-dialog fixed-bottom" role="document">-->
          <!--    <div class="modal-content">-->
          <!--      <div class="bg_blac p-2">-->
          <!--        <ul class="list-unstyled m-0 d-flex ">-->
          <!--             <li class="text-center py-3 col">-->
          <!--            <a href="javascript:void(0)" data-action="watchlist" data-movie-id="<?php echo $_GET['movie_id']; ?>" class="text-decoration-none  movie-action-btn <?php echo get_favorites_by_id($_GET['movie_id'], $user_id, 'watchlist', $type); ?>">-->
          <!--              <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="currentColor"-->
          <!--                class="bi bi-clock-fill" viewBox="0 0 16 16">-->
          <!--                <path-->
          <!--                  d="M16 8A8 8 0 1 1 0 8a8 8 0 0 1 16 0M8 3.5a.5.5 0 0 0-1 0V9a.5.5 0 0 0 .252.434l3.5 2a.5.5 0 0 0 .496-.868L8 8.71z" />-->
          <!--              </svg>-->
          <!--              <div class="mt-1">Watchlist</div>-->
          <!--            </a>-->
          <!--          </li>-->
                  
          <!--          <li class="text-center py-3 col">-->

          <!--            <a href="javascript:void(0)" data-action="recommend" data-movie-id="<?php echo $_GET['movie_id']; ?>" class="text-decoration-none movie-action-btn <?php echo get_favorites_by_id($_GET['movie_id'], $user_id, 'recommend', $type); ?>">-->
          <!--              <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="currentColor" class="bi bi-plus-circle" viewBox="0 0 16 16">-->
          <!--                  <path d="M8 15A7 7 0 1 1 8 1a7 7 0 0 1 0 14m0 1A8 8 0 1 0 8 0a8 8 0 0 0 0 16"/>-->
          <!--                  <path d="M8 4a.5.5 0 0 1 .5.5v3h3a.5.5 0 0 1 0 1h-3v3a.5.5 0 0 1-1 0v-3h-3a.5.5 0 0 1 0-1h3v-3A.5.5 0 0 1 8 4"/>-->
          <!--              </svg>-->
          <!--              <div class="mt-1">Recommend</div>-->
          <!--            </a>-->
          <!--          </li>-->
          <!--           <li class="text-center py-3 col">-->
          <!--            <a href="javascript:void(0)" data-action="watchingnow" data-movie-id="<?php //echo $_GET['movie_id']; ?>" class="text-decoration-none movie-action-btn <?php echo get_favorites_by_id($_GET['movie_id'], $user_id, 'watchingnow', $type); ?>">-->
          <!--             <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="currentColor" class="bi bi-play-fill" viewBox="0 0 16 16">-->
          <!--               <path d="m11.596 8.697-6.363 3.692c-.54.313-1.233-.066-1.233-.697V4.308c0-.63.692-1.01 1.233-.696l6.363 3.692a.802.802 0 0 1 0 1.393"/>-->
          <!--              </svg>-->
          <!--              <div class="mt-1">Watching Now</div>-->
          <!--            </a>-->
          <!--          </li>-->
          <!--        </ul>-->
          <!--      </div>-->
          <!--    </div>-->
          <!--  </div>-->
          <!--</div>-->
          <!-- Model 2-->
      <section class="my-2">
        <!--<div class="d-flex justify-content-end gap-2 py-3">-->
          <!--<button class="btn p-0 border-0 bg-transparent">-->
          <!--  <img src="./src/images/plus.png" alt="" />-->
          <!--</button>-->
         
          <!--</button>-->
        <!--</div>-->
        <?php if (!empty($rowmov['tagline'])) { ?>
            <i class="color_white">"<?php echo $rowmov['tagline']; ?>"</i>
        <?php } ?>
        <div class="row">
          <div class="col color_white font12 mt-2">
            <p id="movieOverview"  class="movie-overview"><?php echo $rowmov['overview']; ?></p>
             <button id="readMoreBtn" class="btn btn-link p-0 gray_color" style="display: none;">Read more</button>
              <button id="readLessBtn" class="btn btn-link p-0 gray_color" style="display: none;">Read less</button>
          </div>
        </div>
      </section>
<?php
$movie_id = $_GET['movie_id']; // current movie id
$providers = getWatchProviders($movie_id);
$flatrate = $providers['flatrate'] ?? [];
$tmdbLink = $providers['link'] ?? "https://www.themoviedb.org/movie/$movie_id/watch"; // fallback

$providerIcons = [
    'Netflix' => './src/images/netflix.jpeg',
    'Amazon Prime Video' => './src/images/prime-video.svg',
    'HBO Max' => './src/images/hbo-max.svg',
    'Disney Plus' => './src/images/disney-plus.svg',
    'Apple TV Plus' => './src/images/apple-tv.svg',
    
       // --- Unified JioHotstar ---
    'JioCinema' => './src/images/jiohotstar.png',
    'Hotstar' => './src/images/jiohotstar.png',
    'Disney Plus Hotstar' => './src/images/jiohotstar.png',
    'Disney+ Hotstar' => './src/images/jiohotstar.png',

    // Added India OTT logos
    'JioCinema' => './src/images/jiocinema.svg',
    'ZEE5' => './src/images/zee5.svg',
    'Zee5' => './src/images/zee5.svg',
    'Zee5 Premium' => './src/images/zee5.svg',     
    'SonyLIV' => './src/images/sonyliv.svg',
    'Sun NXT' => './src/images/sunnxt.svg',
    'Aha' => './src/images/aha.svg',
    'Eros Now' => './src/images/erosnow.svg',
    'ShemarooMe' => './src/images/shemaroo.svg',
    'Crunchyroll' => './src/images/crunchyroll.svg',

    // already present
    'Hotstar' => './src/images/jiohotstar.png'
];

$providerLinks = [
    'Netflix' => 'https://www.netflix.com/',
    'Amazon Prime Video' => 'https://www.primevideo.com/',
    'Disney Plus' => 'https://www.hotstar.com/in',
    'Apple TV Plus' => 'https://tv.apple.com/',
    'HBO Max' => 'https://www.max.com/',
    
      // --- Unified JioHotstar ---
    'JioCinema' => 'https://www.hotstar.com/in',
    'Hotstar' => 'https://www.hotstar.com/in',
    'Disney Plus Hotstar' => 'https://www.hotstar.com/in',
    'Disney+ Hotstar' => 'https://www.hotstar.com/in',

    // India OTT platform links
    'JioCinema' => 'https://www.jiocinema.com/',
    'ZEE5' => 'https://www.zee5.com/',
    'Zee5' => 'https://www.zee5.com/',
    'Zee5 Premium' => 'https://www.zee5.com/',    
    'SonyLIV' => 'https://www.sonyliv.com/',
    'Sun NXT' => 'https://www.sunnxt.com/',
    'Aha' => 'https://www.aha.video/',
    'Eros Now' => 'https://erosnow.com/',
    'ShemarooMe' => 'https://www.shemaroome.com/',
    'Crunchyroll' => 'https://www.crunchyroll.com/',
    'Hotstar' => 'https://www.hotstar.com/in'

];
?>
 <?php
$movie_id = $_GET['movie_id']; // current movie id
$providers = getWatchProviders($movie_id);
$flatrate = $providers['flatrate'] ?? [];
$tmdbLink = $providers['link'] ?? "https://www.themoviedb.org/movie/$movie_id/watch"; // fallback

$providerIcons = [
    'Netflix' => './src/images/netflix.jpeg',
    'Amazon Prime Video' => './src/images/prime-video.svg',
    'HBO Max' => './src/images/hbo-max.svg',
    'Disney Plus' => './src/images/disney-plus.svg',
    'Apple TV Plus' => './src/images/apple-tv.svg',
    'Hotstar' => './src/images/disney-plus.svg'
];

$providerLinks = [
    'Netflix' => 'https://www.netflix.com/',
    'Amazon Prime Video' => 'https://www.primevideo.com/',
    'Disney Plus' => 'https://www.hotstar.com/in',
    'Apple TV Plus' => 'https://tv.apple.com/',
    'HBO Max' => 'https://www.max.com/'
];
?>

<style>
/* Larger logos in collapsed header */
.provider-icon {
 height: 24px;
    width:24px;
    border-radius: 18px;
    background: #fff;
}

/* Larger logos in expanded provider list */

.provider-thumb {
  height: 35px;
    width: 35px;
    border-radius: 18px;
    margin-left: 15px;
    background: #fff;
}

/* Provider name text beside logo */
.provider-name { 
  font-weight: 500;
  color: #fff;
}

/* Spacing between list items */
.provider-item {
  padding: 10px 0;
  border-bottom: 1px solid rgba(255,255,255,0.1);
}
</style>


<section class="py-3">
  <div class="row">
    <div class="col-12">
      <div class="where-watch-card">
        <!-- Collapsed Header -->
        <div id="whereToWatchToggler" class="where-watch-header btn p-0 w-100 text-start" data-toggle="collapse" data-target="#whereToWatch" aria-expanded="false" aria-controls="whereToWatch">
          <div class="d-flex align-items-center justify-content-between">
            <div class="d-flex align-items-center">
              <h6 class="mb-0">Where to Watch</h6>
            </div>

            <div class="d-flex align-items-center gap-2">
              <div class="providers-inline d-none d-md-flex">
                <?php
                $count = 0;
                foreach ($flatrate as $p) {
                  if ($count >= 3) break;
                  $name = $p['provider_name'];
                  $logo = $providerIcons[$name] ?? "https://image.tmdb.org/t/p/original" . $p['logo_path'];
                  echo '<img src="' . $logo . '" alt="' . htmlspecialchars($name) . '" class="provider-icon" />';
                  $count++;
                }
                ?>
              </div>
              <svg class="chev" width="20" height="20" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                <path d="M6 9L12 15L18 9" stroke="#fff" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/>
              </svg>
            </div>
          </div>
        </div>

        <!-- Expanded Provider List -->
        <div id="whereToWatch" class="collapse">
          <ul class="provider-list list-unstyled mb-0">
            <?php
            if (!empty($flatrate)) {
              foreach ($flatrate as $p) {
                $name = $p['provider_name'];
                $icon = $providerIcons[$name] ?? "https://image.tmdb.org/t/p/original" . $p['logo_path'];
                $link = $providerLinks[$name] ?? $tmdbLink;
                ?>
                <li class="provider-item d-flex align-items-center justify-content-between">
                  <div class="d-flex align-items-center">
                    <img src="<?php echo $icon; ?>" alt="<?php echo htmlspecialchars($name); ?>" class="provider-thumb" />
                    <span class="provider-name ms-3"><?php echo htmlspecialchars($name); ?></span>
                  </div>
                  <a class="external-icon" href="<?php echo $link; ?>" target="_blank" rel="noopener noreferrer" title="Open provider page">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                      <path d="M14 3H21V10" stroke="#fff" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/>
                      <path d="M10 14L21 3" stroke="#fff" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/>
                      <path d="M21 21H3V3H12" stroke="rgba(255,255,255,0.04)" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                  </a>
                </li>
                <?php
              }
            } else {
              echo '<li class="text-muted px-2">No streaming information available.</li>';
            }
            ?>
          </ul>
        </div>
      </div>
    </div>
  </div>
</section>


<div class="pb-2 d-flex gap-4">
  <h4 class="color_white active py-2" id="toggleCast">Cast</h4>
  <h4 class="color_white py-2" id="toggleCrew">Crew</h4>
</div>

<!-- Cast Section -->
<section class="pb-2" id="castSection">
  <!--<div class="row">-->
  <!--  <div class="col-7">-->
  <!--    <h4 class="color_white py-2">Cast</h4>-->
  <!--  </div>-->
  <!--</div>-->
  <div class="swiper mySwiper">
    <div class="swiper-wrapper" id="castContainer">

<?php
$baseimge = "https://image.tmdb.org/t/p/w185";
$defaultAvatar = "./src/images/default-avatar.jpg";
$castCount = 0;
$castarray  = $movieCredits;
$cast = $castarray['cast'];
// print_r($cast);
foreach ($cast as $actor) {
    if ($castCount >= 10) break;

    $profile = !empty($actor['profile_path'])
        ? $baseimge . $actor['profile_path']
        : $defaultAvatar;

    $actorId = $actor['id'];
    $character = $actor['character'] ?? '';
?>
    <div class="swiper-slide text-center color_white">
        <div class="position-middle">
            <img
                src="<?php echo htmlspecialchars($profile) ?>"
                class="rounded-circle"
                style="cursor:pointer;"
                onclick="getCastDetail(<?php echo (int)$actorId; ?>)"
            />
        </div>

        <p
            class="mb-0"
            style="cursor:pointer;"
            onclick="getCastDetail(<?php echo (int)$actorId; ?>)"
        >
            <?php echo htmlspecialchars($actor['name']) ?>
        </p>

        <span class="RoleName"><?php echo htmlspecialchars($character) ?></span>
    </div>
<?php
    $castCount++;
}
?>

</div>
    </div>
</section>

<!-- Crew Section -->
<section class="pb-2" id="crewSection" style="display:none;">
  <!--<div class="row">-->
  <!--  <div class="col-7">-->
  <!--    <h4 class="color_white py-2">Crew</h4>-->
  <!--  </div>-->
  <!--</div>-->
  <div class="swiper mySwiper">
    <div class="swiper-wrapper" id="crewContainer">

<?php
$importantJobs = ["Director", "Producer", "Screenplay", "Writer", "Cinematography"];
$crew  = $movieCredits;
foreach ($crew['crew'] as $member) {

    if (!in_array($member['job'], $importantJobs)) continue;

    $profile = !empty($member['profile_path'])
        ? $baseimge . $member['profile_path']
        : $defaultAvatar;

    $crewId = $member['id'];
?>
    <div class="swiper-slide text-center color_white">
        <div class="position-middle">
            <img
                src="<?= htmlspecialchars($profile) ?>"
                class="rounded-circle"
                style="cursor:pointer;"
                onclick="window.location.href='castDetail.php?id=<?= $crewId ?>'"
            />
        </div>

        <p
            class="mb-0"
            style="cursor:pointer;"
            onclick="window.location.href='castDetail.php?id=<?= $crewId ?>'"
        >
            <?php echo htmlspecialchars($member['name']) ?>
        </p>

        <span class="RoleName"><?php echo htmlspecialchars($member['job']) ?></span>
    </div>
<?php } ?>

    </div>
  </div>
</section>

      <!-- Gallery -->
      <section class="py-2">
        <div class="row">
          <div class="col-7">
            <h4 class="color_white py-3">Gallery</h4>
          </div>
          <!--<div class="col p-0 pt-2 d-flex justify-content-end">-->
          <!--  <a href="">+ View More</a>-->
          <!--</div>-->
        </div>
        <div class="row" id="galleryContainer">
            

<?php if (!empty($backdrops)) { ?>

  <!-- LEFT IMAGE -->
  <div class="col-8">
    <div class="row">
      <div class="col position-relative">

        <img
          src="<?php echo $imgBase . $backdrops[0]['file_path'] ?>"
          class="w-100 border_radius_8 forCoverImg1"
          data-img="<?php echo $imgBase . $backdrops[0]['file_path'] ?>"
        />
<?php if(!empty($user_id)){ ?>
        <!-- Context Menu -->
        <div id="contextMenu" class="setCoverBtn" style="display: none;">
                <button id="setCoverBtn" class="gallery-btn">Set as Cover Image</button> 
                </div>
               <?php } ?>

      </div>
    </div>
  </div>

  <!-- RIGHT IMAGES -->
  <div class="col-4">
    <div class="row">

      <?php for ($i = 1; $i < 3; $i++) { ?>

        <div class="col-12 pb-1 position-relative px-0">
          <img
            src="<?php echo $imgBase . $backdrops[$i]['file_path'] ?>"
            class="w-100 border_radius_8 forCoverImg"
            data-img="<?php echo $imgBase . $backdrops[$i]['file_path'] ?>"
          />
        <?php if(!empty($user_id)){ ?>
        <div id="contextMenu2" class="setCoverBtn" style="display: none;">
                <button id="setCoverBtn" class="gallery-btn" >Set as Cover Image</button> 
                </div>
                <?php } ?>
</div>
      <?php } ?>

    </div>
  </div>

<?php } ?>

</div>

           
        </div>
      </section>

<!-- ================= Do Not Watch Section (Similar Vibe) ================= -->
<section class="Watch mt-2">
  <div class="row">
    <div class="col-7">
      <h4 class="color_white py-3">Similar Vibe</h4>
    </div>
  </div>

  <div class="swiper mySwiper">
    <div class="swiper-wrapper">
      <?php
      $movie_id = $_GET['movie_id']; // your current movie TMDb ID
    //   $similarMovies = fetchSimilarMovies($movie_id, 6);
    $similarMovies = fetchBetterSimilarMovies($movie_id,6);
      if (!empty($similarMovies)):
        foreach ($similarMovies as $movie): ?>
          <div class="swiper-slide" onclick="goToMovieDetails('<?php echo (int)$movie['id']; ?>')">
            <img src="https://image.tmdb.org/t/p/w500<?php echo $movie['poster_path']; ?>"
                 alt="<?php echo htmlspecialchars($movie['title']); ?>"  />
          </div>
      <?php endforeach;
      else: ?>
        <p class="text-white">No similar movies found.</p>
      <?php endif; ?>
    </div>
  </div>
</section>




    </div>
  </div>
</main>
<script>

</script>
<script src="https://code.jquery.com/jquery-3.2.1.slim.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.0.0/dist/js/bootstrap.min.js"></script>
<script src="./src/js/swiper-bundle.min.js"></script>
<script>

function shareOnWhatsApp(url) {
    const encodedURL = encodeURIComponent(url);

    // One clean redirect — works on iOS + Android + Desktop
    window.location.href = "https://api.whatsapp.com/send?text=" + encodedURL;
}


// function shareOnWhatsApp(url) {
//     const encodedURL = encodeURIComponent(url);
//     const isMobile = /Android|iPhone|iPad|iPod/i.test(navigator.userAgent);

//     if (isMobile) {
//         // Try opening WhatsApp app directly
//         window.location.href = "whatsapp://send?text=" + encodedURL;

//         // Fallback if WhatsApp app is not installed
//         setTimeout(() => {
//             window.location.href = "https://wa.me/?text=" + encodedURL;
//         }, 700);
//     } else {
//         // Desktop users → open WhatsApp Web
//         window.open("https://wa.me/?text=" + encodedURL, "_blank");
//     }
// }
  
  
</script>

  <style>
    .color_white{color:#fff;}
    .movie_rate span{margin-right:5px;}
a.text-decoration-none.color_white:hover {
    color: inherit !important;   /* keep the same text color */
    text-decoration: none !important;  /* no underline */
}
#movieDetailModal a {
    /*color: #fff !important;*/
    text-decoration: none !important;
}

#movieDetailModal a:hover {
    color: #fff !important;  /* stays white */
    text-decoration: none !important;  /* no underline */
}
.color_yellow{
    color: #dabb18 !important;
}
  </style>
<?php  include_once('./includes/footer.php'); ?>


 <script>
      //   Read More script
document.addEventListener("DOMContentLoaded", function () { 
                  var desc = document.getElementById("movieDescription");
                  var readMoreBtn = document.getElementById("readMoreBtn");
                  var readLessBtn = document.getElementById("readLessBtn");
                  if (!desc || !readMoreBtn || !readLessBtn) return;

                  var computed = window.getComputedStyle(desc);
                  var lineHeight = computed.lineHeight === "normal" ? parseFloat(computed.fontSize) * 1.2 : parseFloat(computed.lineHeight);
                  if (!lineHeight || isNaN(lineHeight)) lineHeight = parseFloat(computed.fontSize) * 1.2 || 16;
                  var maxHeight = lineHeight * 3;

                  // apply initial truncated styling
                  desc.style.display = "-webkit-box";
                  desc.style.webkitBoxOrient = "vertical";
                  desc.style.webkitLineClamp = "3";
                  desc.style.overflow = "hidden";

                  if (desc.scrollHeight > maxHeight) {
                    readMoreBtn.style.display = "inline";
                    readMoreBtn.addEventListener("click", function () {
                      desc.style.display = "block";
                      desc.style.webkitLineClamp = "unset";
                      desc.style.overflow = "visible";
                      readMoreBtn.style.display = "none";
                      readLessBtn.style.display = "inline";
                    });
                    readLessBtn.addEventListener("click", function () {
                      desc.style.display = "-webkit-box";
                      desc.style.webkitBoxOrient = "vertical";
                      desc.style.webkitLineClamp = "3";
                      desc.style.overflow = "hidden";
                      readLessBtn.style.display = "none";
                      readMoreBtn.style.display = "inline";
                    });
                  }
                });
                
                (function () {
    var $collapse = $('#whereToWatch');
    var $toggler = $('#whereToWatchToggler .chev');
    $collapse.on('show.bs.collapse', function () {
      $toggler.addClass('open');
    });
    $collapse.on('hide.bs.collapse', function () {
      $toggler.removeClass('open');
    });
  })();
</script>
<script>    
function goToMovieDetails(id) {
   const loader = document.getElementById("pageLoader");
    loader.style.display = "flex";
  window.location.href = "movieDetailPage.php?movie_id=" + id;
  
}

function getCastDetail(id){
    const loader = document.getElementById("pageLoader");
    loader.style.display = "flex";
  window.location.href = "castDetail.php?id=" + id;
}

$("#toggleCast").on("click", function () {
    $("#castSection").show();
    $("#crewSection").hide();

    $("#toggleCast").addClass("active");
    $("#toggleCrew").removeClass("active");
});

// Toggle Crew
$("#toggleCrew").on("click", function () {
    $("#crewSection").show();
    $("#castSection").hide();

    $("#toggleCrew").addClass("active");
    $("#toggleCast").removeClass("active");
});

</script>
<!--<button onclick="playSecond()">Play Video 2</button>-->
<script src="https://www.youtube.com/iframe_api"></script>

<script>
let yt1, yt2;

function onYouTubeIframeAPIReady() {
  yt1 = new YT.Player('trailerFrame', {
    events: { onStateChange: handleChange }
  });

  yt2 = new YT.Player('btsFrame', {
    events: { onStateChange: handleChange }
  });
}

function handleChange(event) {
  if (event.data === YT.PlayerState.PLAYING) {

    if (event.target === yt2 && yt1) {
      yt1.pauseVideo();   // ✅ works
    }

    if (event.target === yt1 && yt2) {
      yt2.pauseVideo();   // ✅ works
    }
  }
}

document.querySelectorAll(".forCoverImg1").forEach((img) => {
                      img.addEventListener("click", function (e) {
                        e.stopPropagation();
                        selectedImage = img.getAttribute('data-img') || img.src || null;
                        console.log(selectedImage);
                         // Hide all buttons first
                        document.querySelectorAll(".setCoverBtn").forEach((btn) => {
                          btn.style.display = "none";
                        });
                        // Show only the clicked image's button
                        const btn = this.nextElementSibling;
                        btn.style.display = "block";
                        
                        btn.addEventListener('click', function(e) {
                            fetch("updateProfile.php", {
                        method: "POST",
                        headers: { "Content-Type": "application/x-www-form-urlencoded" },
                          body: "image=" + selectedImage
                        })
                        .then(res => res.text())
                        .then(data => console.log(data)); 
                        });
                      });
                    });
                    document.querySelectorAll(".forCoverImg").forEach((img) => {
                      img.addEventListener("click", function (e) {
                        e.stopPropagation();
                        selectedImage = img.getAttribute('data-img') || img.src || null;
                         // Hide all buttons first
                        document.querySelectorAll(".setCoverBtn").forEach((btn) => {
                          btn.style.display = "none";
                        });
                        // Show only the clicked image's button
                        const btn = this.nextElementSibling;
                        btn.style.display = "block";
                        btn.addEventListener('click', function(e) {
                            fetch("updateProfile.php", {
                        method: "POST",
                        headers: { "Content-Type": "application/x-www-form-urlencoded" },
                          body: "image=" + selectedImage
                        })
                        .then(res => res.text())
                        .then(data => console.log(data)); 
                        });
                      });
                    });

                    // Hide button on outside click
                    document.addEventListener("click", function (e) {
                           const img = e.target.closest('.forCoverImg');
                if (!img) {
                        document.querySelectorAll(".setCoverBtn").forEach((btn) => {
                          btn.style.display = "none";
                        });
                      }
                    });
//     }
//   }); 
</script>
<script>
document.querySelectorAll("img").forEach(function(img){
  img.addEventListener("contextmenu", function(e){
    e.preventDefault();
  });
  img.setAttribute("draggable","false");
});
</script>
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

<script>

$(document).on('click', '.movie-action-btn', function(e) {
    e.preventDefault();

    let button = $(this);
    let movie_id = button.data("movie-id");
    let action = button.data("action");

    // Instant UI update
    button.addClass("color_yellow");

    // Close modal immediately
    $('#movieDetailModal').modal('hide');

    // Show loader if needed
    loader.style.display = "flex";

    $.ajax({
        url: "api/movie_action.php",
        type: "POST",
        data: {
            movie_id: movie_id,
            action: action
        },
        success: function(response) {
            loader.style.display = "none";

            // response = response.trim();
            if(response === 'success'){
    $('.movie-action-btn[data-movie-id="'+movie_id+'"][data-action="'+action+'"]')
        .addClass('color_yellow');
        
          // Track only after successfully adding to watchlist
                if (action === 'watchlist') {
                    window.dataLayer = window.dataLayer || [];
                    window.dataLayer.push({
                        event: 'watchlist_add',
                        movie_id: String(movie_id),
                        movie_title: button.data("movie-title") || ''
                    });
                }
}else{
    $('.movie-action-btn[data-movie-id="'+movie_id+'"][data-action="'+action+'"]')
        .removeClass('color_yellow');
}
            // Revert if server failed
            if(response !== 'success' && response !== 'error'){
                button.removeClass("color_yellow");
            }
        },
        error: function() {
            loader.style.display = "none";

            // Revert UI if AJAX failed
            // button.toggleClass("color_yellow");
        }
    });
});
// $(document).on('click', '.movie-action-btn', function(e) {
//     e.preventDefault();

//         let button = $(this);
//         // Get Data Attributes
//         let movie_id  = button.data("movie-id");
//         let action  = button.data("action");
//         const loader = document.getElementById("pageLoader");
//         loader.style.display = "flex";
//         $.ajax({
//             url: "api/movie_action.php",
//             type: "POST",
//             data: {
//                 movie_id : movie_id,
//                 action : action
//             },

//             // beforeSend: function(){
//             //     button.prop("disabled", true);
//             // },

//             success: function(response){
//             response = response.trim();
            
//                     $('#movieDetailModal').modal('hide');
//                 if (response == 'success') {
//                     button.addClass("color_yellow");
//                     loader.style.display = "none";
// //                     button.css("color" , "#dabb18");
                    
// //                     // alert('Successfully updated');
// //                   $('#movieDetailModal').modal('hide');
// // $('body').removeClass('modal-open');
// // $('.modal-backdrop').remove();
//                     // var modalEl = document.getElementById('movieDetailModal');
//                     // var modal = bootstrap.Modal.getInstance(modalEl);
//                     // modal.hide();
//                 }else{
//                     button.removeClass("color_yellow");
//                     loader.style.display = "none";
//                     // button.addCss("color", "#fff");
//                     // alert('Successfully updated');
//                     // button.text("removed");
//                     // var modalEl = document.getElementById('movieDetailModal');
//                     // var modal = bootstrap.Modal.getInstance(modalEl);
//                     // modal.hide();
//                 }
//             }

//         });

//     });
</script>

<script>window.dataLayer=window.dataLayer||[];window.dataLayer.push({event:'movie_view',movie_id:'<?php echo $id ?>',movie_title:'<?php echo $moviename ?>'});</script>
</body>
</html>
