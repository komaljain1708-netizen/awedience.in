<?php
// error_reporting(E_ALL);
// ini_set('display_errors', 1);
// ini_set('display_startup_errors', 1);
include_once('./includes/connect.php');
include_once('./api/detail.php');
include_once('./api/setData.php');
require_once __DIR__ . '/api/tmdb_api.php';

$series_id = $_GET['series_id'];
$params = $_GET;
$currentPage = basename($_SERVER['PHP_SELF']);
$user_id = $_SESSION['id'];
$type = 'series'; 
$series = detail('series', $series_id);
if (!$series) {
  die("Series not found");
}

if(isset($_GET['action'])){
   $action = $_GET['action']; 
   movie_action($series_id, $user_id, $action, $type);
  
}

$apiKey = "094bbb72ddc9ec1e4b3138b338da8c9f";
$imgBase = "https://image.tmdb.org/t/p/w500";
$backdropBase = "https://image.tmdb.org/t/p/original";

$seriesposterPath = !empty($series['poster_path']) 
    ? 'https://image.tmdb.org/t/p/w500' . $series['poster_path'] 
    : SITE_URL . 'src/images/cover-pic.jpg';
$nameseries = $series['name'];
$protocol = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off' 
            || $_SERVER['SERVER_PORT'] == 443) ? "https://" : "http://";

// Host (domain)
$host = $_SERVER['HTTP_HOST'];

// Request URI (path + query string)
$requestUri = $_SERVER['REQUEST_URI'];

$url =  $protocol . $host . $requestUri;

$whatsappURL = "https://wa.me/?text=" . urlencode($url);

?>

 <?php  include_once('./includes/header.php');?>
      <div class="container-xxl mt-5 pt-4">

        <!-- Backdrop/Trailer -->
        <section class="py-2 position-relative clearfix">
          <div>
            <?php if (!empty($series['backdrop_path'])) { ?>
              <img src="<?php echo $backdropBase . $series['backdrop_path']; ?>" class="w-100 rounded " />
            <?php } ?>
          </div>
        </section>

        <!-- Series Details -->
        <section class="color_white d-flex">
          <div class="me-3 flex-shrink-0 col postion-relative">
            <img src="<?php echo $imgBase . $series['poster_path']; ?>" class="w-100 rounded border profile-option1" />
              <div id="contextMenu1">
                 <button id="setProfileBtn">Set as Profile Image</button>
            </div>
          </div>
       <div class="col-8 movie_rate">
    <h2 class="mb-1 movie_color">
        <?php echo htmlspecialchars($series['name'] ?? ''); ?>
    </h2>

    <?php
        // Year
        $year = !empty($series['first_air_date']) 
                ? date("Y", strtotime($series['first_air_date'])) 
                : '';

        // Genres
        $genres = [];
        if (!empty($series['genres'])) {
            foreach ($series['genres'] as $g) {
                $genres[] = $g['name'];
            }
        }
        $genre_text = implode(", ", $genres);

        // Feature Type
        $featureType = "Series";

        // Seasons
        $seasons = $series['number_of_seasons'] ?? 0;
        $duration = $seasons . " Season(s)";

        // Rating
        $rating = number_format($series['vote_average'] ?? 0, 1);
    ?>

    <p class="mb-0">
        <span class="font12 imdb_color"><strong>Year:</strong> <?php echo $year; ?></span> <br>

        <span class="font12 imdb_color"><strong>Genre:</strong> <?php echo $genre_text; ?></span> <br>

        <span class="font12 imdb_color"><strong>Feature Type:</strong> <?php echo $featureType; ?></span> <br>

        <span class="font12 imdb_color"><strong>Seasons:</strong> <?php echo $duration; ?></span> <br>

        <span class="font12 imdb_color"><strong>Rating:</strong> TMDB <?php echo $rating; ?>/10 ⭐</span>
    </p>

            <div class="d-flex justify-content-start gap-3 py-1">
                <button
                class="btn p-0 border-0 bg-transparent" onclick="shareOnWhatsApp('<?php echo $url; ?>')">
                <img src="./src/images/shar-movie.svg" alt="" />
              </button>
              
            <?php if(isset($_SESSION['id']) && !empty($_SESSION['id'])){ ?>
             <!-- <button class="btn p-0 border-0 bg-transparent" data-toggle="modal" data-target="#movieDetailModal" >-->
             <!--<img src="./src/images/plus.svg" alt="" />-->
             <!--</button>-->
           <?php
                $isSelected =
                    get_favorites_by_id($_GET['series_id'], $user_id, 'watchlist', $type) == 'color_yellow' ||
                    get_favorites_by_id($_GET['series_id'], $user_id, 'recommend', $type) == 'color_yellow' ||
                    get_favorites_by_id($_GET['series_id'], $user_id, 'watchingnow', $type) == 'color_yellow';
                ?>
                
                <button type="button"
                        class="btn p-0 border-0 bg-transparent"
                        data-toggle="modal"
                        data-target="#movieDetailModal">
                
                    <svg xmlns="http://www.w3.org/2000/svg"
                         width="24"
                         height="24"
                         fill="<?php echo $isSelected ? '#dabb18' : '#ffffff'; ?>"
                         class="bi bi-plus-circle"
                         viewBox="0 0 16 16">
                        <path d="M8 15A7 7 0 1 1 8 1a7 7 0 0 1 0 14m0 1A8 8 0 1 0 8 0a8 8 0 0 0 0 16"/>
                        <path d="M8 4a.5.5 0 0 1 .5.5v3h3a.5.5 0 0 1 0 1h-3v3a.5.5 0 0 1-1 0v-3h-3a.5.5 0 0 1 0-1h3v-3A.5.5 0 0 1 8 4"/>
                    </svg>
                
                </button>
             
             <a href="<?php echo $currentPage.'?'.http_build_query(array_merge($params, ['action' => 'watched'])); ?>" class="btn p-0 border-0 bg-transparent">
                  <img src="./src/images/<?php echo get_favorites_by_eye($_GET['series_id'], $user_id, 'watched', $type); ?>" alt="" id="eyeToggle" style="cursor: pointer; height: 24px;" />
              </a>
               <?php if(isset($_SESSION['id']) && ($_SESSION['id'] == 1 || $_SESSION['id'] == 2 || $_SESSION['id'] == 9 || $_SESSION['id'] == 7)){
              $thatSelected = get_favorites_by_id($_GET['series_id'], 7, 'soft', $type) == 'color_yellow';
              ?>
              <a href="<?php echo $currentPage.'?'.http_build_query(array_merge($params, ['action' => 'soft'])); ?>"><svg xmlns="http://www.w3.org/2000/svg" width="23" height="23" fill="<?php echo $thatSelected ? '#f4c51b' : '#ffffff'; ?>" class="bi bi-feather" viewBox="0 0 16 16">
  <path d="M15.807.531c-.174-.177-.41-.289-.64-.363a3.8 3.8 0 0 0-.833-.15c-.62-.049-1.394 0-2.252.175C10.365.545 8.264 1.415 6.315 3.1S3.147 6.824 2.557 8.523c-.294.847-.44 1.634-.429 2.268.005.316.05.62.154.88q.025.061.056.122A68 68 0 0 0 .08 15.198a.53.53 0 0 0 .157.72.504.504 0 0 0 .705-.16 68 68 0 0 1 2.158-3.26c.285.141.616.195.958.182.513-.02 1.098-.188 1.723-.49 1.25-.605 2.744-1.787 4.303-3.642l1.518-1.55a.53.53 0 0 0 0-.739l-.729-.744 1.311.209a.5.5 0 0 0 .443-.15l.663-.684c.663-.68 1.292-1.325 1.763-1.892.314-.378.585-.752.754-1.107.163-.345.278-.773.112-1.188a.5.5 0 0 0-.112-.172M3.733 11.62C5.385 9.374 7.24 7.215 9.309 5.394l1.21 1.234-1.171 1.196-.027.03c-1.5 1.789-2.891 2.867-3.977 3.393-.544.263-.99.378-1.324.39a1.3 1.3 0 0 1-.287-.018Zm6.769-7.22c1.31-1.028 2.7-1.914 4.172-2.6a7 7 0 0 1-.4.523c-.442.533-1.028 1.134-1.681 1.804l-.51.524zm3.346-3.357C9.594 3.147 6.045 6.8 3.149 10.678c.007-.464.121-1.086.37-1.806.533-1.535 1.65-3.415 3.455-4.976 1.807-1.561 3.746-2.36 5.31-2.68a8 8 0 0 1 1.564-.173"/>
</svg></a>
                    </div>
                <?php } ?>
              <!--<button class="btn p-0 border-0 bg-transparent" id="eyeButton">-->
              <!--  <img src="./src/images/eye_white_line.svg" alt="" id="eyeToggle" style="cursor: pointer; height: 24px;" />-->
              <!--</button>-->
               <?php }else{ ?>
            
            <?php } ?>
                    </div>

              <script>
            //   const eyeButton = document.getElementById('eyeButton');
            //   const eyeToggle = document.getElementById('eyeToggle');
            //   let isWatched = false;

            //   eyeButton.addEventListener('click', function() {
            //     isWatched = !isWatched;
            //     eyeToggle.src = isWatched 
            //     ? './src/images/eye_green_line.svg' 
            //     : './src/images/eye_white_line.svg';
            //   });
              </script>
            </div>
          </div>
        </section>
        
        <!-- model 2 -->
 <div class="modal fade" id="movieDetailModal" tabindex="-1" role="dialog"
            aria-labelledby="movieDetailModalLabel" aria-hidden="true">
            <div class="modal-dialog fixed-bottom" role="document">
  <div class="modal-content bg_blac">

            <div class="modal-body p-0">

                <ul class="list-unstyled m-0 d-flex">

                    <li class="text-center py-3 col">
                        <a href="<?php echo $currentPage.'?'.http_build_query(array_merge($params, ['action' => 'watchlist'])); ?>"
                           class="text-decoration-none <?php echo get_favorites_by_id($_GET['series_id'], $user_id, 'watchlist', $type); ?>">

                            <svg xmlns="http://www.w3.org/2000/svg"
                                 width="24"
                                 height="24"
                                 fill="currentColor"
                                 class="bi bi-clock-fill"
                                 viewBox="0 0 16 16">
                                <path d="M16 8A8 8 0 1 1 0 8a8 8 0 0 1 16 0M8 3.5a.5.5 0 0 0-1 0V9a.5.5 0 0 0 .252.434l3.5 2a.5.5 0 0 0 .496-.868L8 8.71z"/>
                            </svg>

                            <div class="mt-1">Watchlist</div>
                        </a>
                    </li>

                    <li class="text-center py-3 col">
                        <a href="<?php echo $currentPage.'?'.http_build_query(array_merge($params, ['action' => 'recommend'])); ?>"
                           class="text-decoration-none <?php echo get_favorites_by_id($_GET['series_id'], $user_id, 'recommend', $type); ?>">

                            <svg xmlns="http://www.w3.org/2000/svg"
                                 width="24"
                                 height="24"
                                 fill="currentColor"
                                 class="bi bi-plus-circle"
                                 viewBox="0 0 16 16">
                                <path d="M8 15A7 7 0 1 1 8 1a7 7 0 0 1 0 14m0 1A8 8 0 1 0 8 0a8 8 0 0 0 0 16"/>
                                <path d="M8 4a.5.5 0 0 1 .5.5v3h3a.5.5 0 0 1 0 1h-3v3a.5.5 0 0 1-1 0v-3h-3a.5.5 0 0 1 0-1h3v-3A.5.5 0 0 1 8 4"/>
                            </svg>

                            <div class="mt-1">Recommend</div>
                        </a>
                    </li>

                    <li class="text-center py-3 col">
                        <a href="<?php echo $currentPage.'?'.http_build_query(array_merge($params, ['action' => 'watchingnow'])); ?>"
                           class="text-decoration-none <?php echo get_favorites_by_id($_GET['series_id'], $user_id, 'watchingnow', $type); ?>">

                            <svg xmlns="http://www.w3.org/2000/svg"
                                 width="24"
                                 height="24"
                                 fill="currentColor"
                                 class="bi bi-play-fill"
                                 viewBox="0 0 16 16">
                                <path d="m11.596 8.697-6.363 3.692c-.54.313-1.233-.066-1.233-.697V4.308c0-.63.692-1.01 1.233-.696l6.363 3.692a.802.802 0 0 1 0 1.393"/>
                            </svg>

                            <div class="mt-1">Watching Now</div>
                        </a>
                    </li>

                </ul>

            </div>

        </div>            </div>
          </div>
          <!-- Model 2-->

        <!-- Overview -->
        <section class="py-1">
          <div class="row">
            <div class="col color_white font12">
              <p class="movie-overview"><?php echo htmlspecialchars($series['overview']); ?></p>
            </div>
          </div>
        </section>
        
        <?php
$movie_id = $_GET['series_id']; // current movie id
$providers = gettvWatchProviders($movie_id);
$flatrate = $providers['flatrate'] ?? [];
$tmdbLink = $providers['link'] ?? "https://www.themoviedb.org/series/$movie_id/watch"; // fallback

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
// $series_id = $_GET['series_id']; // current movie id
// $providers = getWatchProviders($series_id);
// $flatrate = $providers['flatrate'] ?? [];
// $tmdbLink = $providers['link'] ?? "https://www.themoviedb.org/series/$series_id/watch"; // fallback

// $providerIcons = [
//     'Netflix' => './src/images/netflix.svg',
//     'Amazon Prime Video' => './src/images/prime-video.svg',
//     'HBO Max' => './src/images/hbo-max.svg',
//     'Disney Plus' => './src/images/disney-plus.svg',
//     'Apple TV Plus' => './src/images/apple-tv.svg',
//     'Hotstar' => './src/images/disney-plus.svg'
// ];

// $providerLinks = [
//     'Netflix' => 'https://www.netflix.com/',
//     'Amazon Prime Video' => 'https://www.primevideo.com/',
//     'Disney Plus' => 'https://www.hotstar.com/in',
//     'Apple TV Plus' => 'https://tv.apple.com/',
//     'HBO Max' => 'https://www.max.com/'
// ];
?>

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
        <button id="whereToWatchToggler" class="where-watch-header btn p-0 w-100 text-start" data-toggle="collapse" data-target="#whereToWatch" aria-expanded="false" aria-controls="whereToWatch">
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
        </button>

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
        <!-- Cast -->
        <!--<section class="py-1">-->
        <!--  <div class="row">-->
        <!--    <div class="col-7">-->
        <!--      <h4 class="color_white py-3">Cast</h4>-->
        <!--    </div>-->
        <!--  </div>-->
        <!--  <div class="swiper mySwiper" id="castContainer">-->
        <!--    <div class="swiper-wrapper">-->
              <!-- JS will fill -->
        <!--    </div>-->
        <!--  </div>-->
        <!--</section>-->
        
        <!-- Toggle Buttons -->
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
    <div class="swiper-wrapper" id="castContainer"></div>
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
    <div class="swiper-wrapper" id="crewContainer"></div>
  </div>
</section>



        <!-- Gallery -->
        <section class="py-1">
          <div class="row">
            <div class="col-7">
              <h4 class="color_white py-3">Gallery</h4>
            </div>
            <!--<div class="col p-0 pt-2 d-flex justify-content-end">-->
            <!--  <a href="">+ View More</a>-->
            <!--</div>-->
          </div>
          <div class="row" id="galleryContainer">
            <!-- JS will fill -->
            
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
      $series_id = $_GET['series_id']; // your current movie TMDb ID
      $similarMovies = fetchSimilarTv($series_id, 6);
      if (!empty($similarMovies)):
        foreach ($similarMovies as $movie): ?>
          <div class="swiper-slide" onclick="goToSeriesDetails('<?php echo (int)$movie['id']; ?>')">
            <img src="https://image.tmdb.org/t/p/w500<?php echo $movie['poster_path']; ?>"
                 alt="<?php echo htmlspecialchars($movie['title']); ?>" />
          </div>
      <?php endforeach;
      else: ?>
        <p class="text-white">No similar movies found.</p>
      <?php endif; ?>
    </div>
  </div>
</section>

      </div>
    </main>

    <script src="https://code.jquery.com/jquery-3.2.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.0.0/dist/js/bootstrap.min.js"></script>
    <script src="./src/js/swiper-bundle.min.js"></script>
    <script>
      
function shareOnWhatsApp(url) {
    const encodedURL = encodeURIComponent(url);
    const isMobile = /Android|iPhone|iPad|iPod/i.test(navigator.userAgent);

    if (isMobile) {
        // Try opening WhatsApp app directly
        window.location.href = "whatsapp://send?text=" + encodedURL;

        // Fallback if WhatsApp app is not installed
        setTimeout(() => {
            window.location.href = "https://wa.me/?text=" + encodedURL;
        }, 700);
    } else {
        // Desktop users → open WhatsApp Web
        window.open("https://wa.me/?text=" + encodedURL, "_blank");
    }
}

function goToSeriesDetails(id) {
    const loader = document.getElementById("pageLoader");
    loader.style.display = "flex";
  window.location.href = "seriesDetailPage.php?series_id=" + id;
}
</script>
    <script>
      const apiKey = "<?php echo $apiKey; ?>";
      const seriesId = "<?php echo $series_id; ?>";
      const imgBase = "https://image.tmdb.org/t/p/w300";
      
      
// Get Cast & Crew
fetch(`https://api.themoviedb.org/3/tv/${seriesId}/credits?api_key=${apiKey}&language=en-US`)
  .then(res => res.json())
  .then(data => {
    const castContainer = document.getElementById("castContainer");
    const crewContainer = document.getElementById("crewContainer");

    // === CAST SECTION ===
    castContainer.innerHTML = "";
    data.cast.slice(0, 10).forEach(actor => {
      const profile = actor.profile_path ? imgBase + actor.profile_path : "./src/images/default-avatar.jpg";
      const actorId = actor.id;

      castContainer.innerHTML += `
        <div class="swiper-slide text-center color_white">
          <div class="position-middle">
            <img 
              src="${profile}" 
              class="rounded-circle"
              style="cursor:pointer;"
              onclick="window.location.href='castDetail.php?id=${actorId}'"
            />
          </div>

          <p 
            class="mb-0"
            style="cursor:pointer;"
            onclick="window.location.href='castDetail.php?id=${actorId}'"
          >
            ${actor.name}
          </p>

          <span class="RoleName">${actor.character || ''}</span>
        </div>`;
    });

    // === CREW SECTION ===
    crewContainer.innerHTML = "";

    const keyCrew = data.crew.filter(person =>
      ["Director", "Producer", "Screenplay", "Writer", "Cinematography"].includes(person.job)
    );

    keyCrew.forEach(member => {
      const profile = member.profile_path ? imgBase + member.profile_path : "./src/images/default-avatar.jpg";
      const crewId = member.id;

      crewContainer.innerHTML += `
        <div class="swiper-slide text-center color_white">
          <div class="position-middle">
            <img 
              src="${profile}" 
              class="rounded-circle"
              style="cursor:pointer;"
              onclick="window.location.href='castDetail.php?id=${crewId}'"
            />
          </div>

          <p 
            class="mb-0"
            style="cursor:pointer;"
            onclick="window.location.href='castDetail.php?id=${crewId}'"
          >
            ${member.name}
          </p>

          <span class="RoleName">${member.job}</span>
        </div>`;
    });

    // Initialize Swiper
    new Swiper(".mySwiper", { 
      slidesPerView: 3, 
      spaceBetween: 10, 
      freeMode: true 
    });
  })
  .catch(err => console.error("Error fetching credits:", err));



      // Cast
    //   fetch(`https://api.themoviedb.org/3/tv/${seriesId}/credits?api_key=${apiKey}`)
    //     .then(res => res.json())
    //     .then(data => {
    //       const castContainer = document.querySelector("#castContainer .swiper-wrapper");
    //       data.cast.slice(0, 10).forEach(actor => {
    //         const slide = document.createElement("div");
    //         slide.className = "swiper-slide text-center";
    //         slide.innerHTML = `
    //           <div class="position-middle">
    //             <img src="${actor.profile_path ? imgBase + actor.profile_path : './src/images/profile_pic.png'}"height="95px" width="95px" class="rounded-circle"/>
    //           </div>
    //           <p class="mb-0">${actor.name}</p>
    //           <span class="RoleName">${actor.character || ''}</span>
    //         `;
    //         castContainer.appendChild(slide);
    //       });
    //       new Swiper(".mySwiper", { slidesPerView: 3, spaceBetween: 10 });
    //     });

      // Gallery
      fetch(`https://api.themoviedb.org/3/tv/${seriesId}/images?api_key=${apiKey}`)
        .then(res => res.json())
        .then(data => {
          const galleryContainer = document.getElementById("galleryContainer");
          const allImages = [...data.backdrops, ...data.posters].slice(0, 4);
          allImages.forEach(img => {
            const col = document.createElement("div");
            col.className = "col-6 p-2 postion-relative"; 
            col.innerHTML = `<img src="https://image.tmdb.org/t/p/w500${img.file_path}" data-img="https://image.tmdb.org/t/p/w500${img.file_path}" class="w-100 border_radius_8 forCoverImg" /> 
              <div id="contextMenu" class="setCoverBtn" style="display: none;">
                <button id="setCoverBtn" class="gallery-btn">Set as Cover Image</button>
            </div>`;
            galleryContainer.appendChild(col);
             document.querySelectorAll(".forCoverImg").forEach((img) => {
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

                    // Hide button on outside click
                    document.addEventListener("click", function (e) {
                           const img = e.target.closest('.forCoverImg');
                if (!img) {
                        document.querySelectorAll(".setCoverBtn").forEach((btn) => {
                          btn.style.display = "none";
                        });
                      }
                    });
          });
        });
        
        
//         const toggleCast = document.getElementById("toggleCast");
// const toggleCrew = document.getElementById("toggleCrew");
// const castSection = document.getElementById("castSection");
// const crewSection = document.getElementById("crewSection");

// toggleCast.addEventListener("click", () => {
//   castSection.style.display = "block";
//   crewSection.style.display = "none";

//   toggleCast.classList.add("btn-light", "active");
//   toggleCast.classList.remove("btn-outline-light");
//   toggleCrew.classList.add("btn-outline-light");
//   toggleCrew.classList.remove("btn-light", "active");
// });

// toggleCrew.addEventListener("click", () => {
//   castSection.style.display = "none";
//   crewSection.style.display = "block";

//   toggleCrew.classList.add("btn-light", "active");
//   toggleCrew.classList.remove("btn-outline-light");
//   toggleCast.classList.add("btn-outline-light");
//   toggleCast.classList.remove("btn-light", "active");
// });

// Toggle Cast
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
document.querySelectorAll("img").forEach(function(img){
  img.addEventListener("contextmenu", function(e){
    e.preventDefault();
  });
  img.setAttribute("draggable","false");
});
</script>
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


    <?php 
include_once('./includes/footer.php'); ?>

  </body>
</html>
