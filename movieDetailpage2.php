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

$id = (int)$_GET['movie_id'];
$user_id = $_SESSION['id'];
$type = 'movie'; 
// echo $getaction = get_favorites_by_id($id, $user_id, $action, $type);
if(isset($_GET['action'])){
   $action = $_GET['action']; 
   movie_action($id, $user_id, $action, $type);
  
}

$id = (int)$_GET['movie_id'];
$rowmov = detail('movie', $id);//echo "<pre>";
// print_r($rowmov);exit;
$moviename = $rowmov['title'];
$movieimage = movieimage($id);
$bts = searchMovieWithVideos($moviename);
$name = $rowact['name'];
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
  
 <?php  include_once('./includes/header.php');?>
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
      <section class="py-2 position-relative clearfix py-1">
        <div class="youTube">
            <?php 
           // data.videos.results.find(v => v.type === "Trailer" && v.site === "YouTube");
            if($rowmov['videos']['results'][0]['type'] == "Trailer" && $rowmov['videos']['results'][0]['site'] == "YouTube") {
                
                $videokey = $rowmov['videos']['results'][0]['key'];
            ?>
          <iframe id="trailerFrame" width="100%" height="200" src="https://www.youtube.com/embed/<?php echo $videokey;?>?enablejsapi=1&autoplay=1&mute=1" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" ></iframe>
          <?php }else{ 
            $imgpath = $imgBase . $rowmov['backdrop_path'];
          ?>
           <img id="trailerPoster" src="<?php echo $imgpath ?>" width="100%" height="200" class="w-100 rounded" alt="<?php echo $moviename ?>" style="object-fit:cover;" />
    <?php } ?>
        </div>
        
      </section>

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
          <h2 class="mb-1 movie_color" id="movieTitle"><?php echo htmlspecialchars($movie['title']??''); ?></h2>
     
          <span class="font12 imdb_color" id="movieMeta">
              <strong>Year:</strong> <?php echo array_slice($rowmov['release_date'], 0, 4);?><br>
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
                <button
                class="btn p-0 border-0 bg-transparent"
                
                 onclick="shareOnWhatsApp('<?php echo $url; ?>')"
              >
                <img src="./src/images/shar-movie.svg" alt="" />
              </button>
              
            <?php if(isset($_SESSION['id']) && !empty($_SESSION['id'])){ ?>
              <button class="btn p-0 border-0 bg-transparent" data-toggle="modal" data-target="#movieDetailModal" >
             <img src="./src/images/plus.svg" alt="" />
            <?php }else{ ?>
            </button>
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
          <!-- Model 2-->
      <section class="my-2">
        <!--<div class="d-flex justify-content-end gap-2 py-3">-->
          <!--<button class="btn p-0 border-0 bg-transparent">-->
          <!--  <img src="./src/images/plus.png" alt="" />-->
          <!--</button>-->
         
          <!--</button>-->
        <!--</div>-->
        <div class="row">
          <div class="col color_white font12 mt-2">
            <p id="movieOverview"  class="movie-overview"></p>
             <button id="readMoreBtn" class="btn btn-link p-0 gray_color" style="display: none;">Read more</button>
              <button id="readLessBtn" class="btn btn-link p-0 gray_color" style="display: none;">Read less</button>
          </div>
        </div>
      </section>
<!--        <section class="py-3">-->
<!--  <div class="row">-->
<!--    <div class="col-12">-->
<!--      <div class="where-watch-card">-->
        <!-- Header (collapsed view) -->
<!--        <button id="whereToWatchToggler" class="where-watch-header btn p-0 w-100 text-start" data-toggle="collapse" data-target="#whereToWatch" aria-expanded="false" aria-controls="whereToWatch">-->
<!--          <div class="d-flex align-items-center justify-content-between">-->
<!--            <div class="d-flex align-items-center">-->
<!--              <h6 class="mb-0">Where to Watch</h6>-->
<!--            </div>-->

<!--            <div class="d-flex align-items-center gap-2">-->
              <!-- Small provider icons shown in collapsed header -->
<!--              <div class="providers-inline d-none d-md-flex">-->
<!--                <img src="./src/images/netflix.svg" alt="Netflix" class="provider-icon" />-->
<!--                <img src="./src/images/prime-video.svg" alt="Prime" class="provider-icon" />-->
<!--                <img src="./src/images/hbo-max.svg" alt="HBO" class="provider-icon" />-->
<!--              </div> -->
              <!-- chevron -->
<!--              <svg class="chev" width="20" height="20" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">-->
<!--                <path d="M6 9L12 15L18 9" stroke="#fff" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/>-->
<!--              </svg>-->
<!--            </div>-->
<!--          </div>-->
<!--        </button>-->

        <!-- Expanded list (slide down) -->
<!--        <div id="whereToWatch" class="collapse">-->
<!--          <ul class="provider-list list-unstyled mb-0">-->
<!--            <li class="provider-item d-flex align-items-center justify-content-between">-->
<!--              <div class="d-flex align-items-center">-->
<!--                <img src="./src/images/netflix.svg" alt="Netflix" class="provider-thumb" />-->
<!--                <span class="provider-name ms-3">Netflix</span>-->
<!--              </div>-->
<!--              <a class="external-icon" href="https://www.netflix.com" target="_blank" rel="noopener noreferrer" title="Open Netflix">-->
                <!-- external-link SVG -->
<!--                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">-->
<!--                  <path d="M14 3H21V10" stroke="#fff" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/>-->
<!--                  <path d="M10 14L21 3" stroke="#fff" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/>-->
<!--                  <path d="M21 21H3V3H12" stroke="rgba(255,255,255,0.04)" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/>-->
<!--                </svg>-->
<!--              </a>-->
<!--            </li>-->

<!--            <li class="provider-item d-flex align-items-center justify-content-between">-->
<!--              <div class="d-flex align-items-center">-->
<!--                <img src="./src/images/prime-video.svg" alt="Amazon Prime Video" class="provider-thumb" />-->
<!--                <span class="provider-name ms-3">Amazon Prime Video</span>-->
<!--              </div>-->
<!--              <a class="external-icon" href="https://www.primevideo.com" target="_blank" rel="noopener noreferrer" title="Open Prime Video">-->
<!--                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">-->
<!--                  <path d="M14 3H21V10" stroke="#fff" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/>-->
<!--                  <path d="M10 14L21 3" stroke="#fff" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/>-->
<!--                  <path d="M21 21H3V3H12" stroke="rgba(255,255,255,0.04)" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/>-->
<!--                </svg>-->
<!--              </a>-->
<!--            </li>-->

<!--            <li class="provider-item d-flex align-items-center justify-content-between">-->
<!--              <div class="d-flex align-items-center">-->
<!--                <img src="./src/images/hbo-max.svg" alt="HBO Max" class="provider-thumb" />-->
<!--                <span class="provider-name ms-3">HBO Max</span>-->
<!--              </div>-->
<!--              <a class="external-icon" href="https://www.hbomax.com" target="_blank" rel="noopener noreferrer" title="Open HBO Max">-->
<!--                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">-->
<!--                  <path d="M14 3H21V10" stroke="#fff" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/>-->
<!--                  <path d="M10 14L21 3" stroke="#fff" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/>-->
<!--                  <path d="M21 21H3V3H12" stroke="rgba(255,255,255,0.04)" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/>-->
<!--                </svg>-->
<!--              </a>-->
<!--            </li>-->
<!--          </ul>-->
<!--        </div>-->
<!--      </div>-->
<!--    </div>-->
<!--  </div>-->
<!--</section>-->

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


// <?php
// $movie_id = $_GET['movie_id']; // current movie id
// $providers = getWatchProviders($movie_id);
// $flatrate = $providers['flatrate'] ?? [];
// $tmdbLink = $providers['link'] ?? "https://www.themoviedb.org/movie/$movie_id/watch"; // fallback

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
// ?>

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


<!-- Toggle Buttons -->

<!--<div class="col align-self-end">-->
<!-- <ul-->
<!--                  class="nav nav-pills mb-3 justify-content-end"-->
<!--                  id="pills-tab"-->
<!--                  role="tablist"-->
<!--                >-->
<!--                  <li class="nav-item" role="presentation">-->
<!--                    <button-->
<!--                      class="nav-link active"-->
<!--                      id="toggleCast"-->
<!--                      data-bs-toggle="pill"-->
<!--                      data-bs-target="#pills-home"-->
<!--                      type="button"-->
<!--                      role="tab"-->
<!--                      aria-controls="pills-home"-->
<!--                      aria-selected="true"-->
<!--                    >-->
<!--                      Cast-->
<!--                    </button>-->
<!--                  </li>-->
<!--                  <li class="nav-item" role="presentation">-->
<!--                    <button-->
<!--                      class="nav-link"-->
<!--                      id="toggleCrew"-->
<!--                      data-bs-toggle="pill"-->
<!--                      data-bs-target="#pills-profile"-->
<!--                      type="button"-->
<!--                      role="tab"-->
<!--                      aria-controls="pills-profile"-->
<!--                      aria-selected="false"-->
<!--                    >-->
<!--                      Crew-->
<!--                    </button>-->
<!--                  </li>-->
<!--                </ul>-->
<!--                </div>-->
<!-- Cast Section -->
<!--<section class="pb-2" id="castSection">-->
  <!--<div class="row">-->
  <!--  <div class="col-7">-->
  <!--    <h4 class="color_white py-2">Cast</h4>-->
  <!--  </div>-->
  <!--</div>-->
<!--  <div class="swiper mySwiper">-->
<!--    <div class="swiper-wrapper" id="castContainer"></div>-->
<!--  </div>-->
<!--</section>-->

<!-- Crew Section -->
<!--<section class="pb-2" id="crewSection" style="display:none;">-->
  <!--<div class="row">-->
  <!--  <div class="col-7">-->
  <!--    <h4 class="color_white py-2">Crew</h4>-->
  <!--  </div>-->
  <!--</div>-->
<!--  <div class="swiper mySwiper">-->
<!--    <div class="swiper-wrapper" id="crewContainer"></div>-->
<!--  </div>-->
<!--</section>-->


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





      <!-- Cast -->
      <!--<section class="pb-2">-->
      <!--  <div class="row">-->
      <!--    <div class="col-7">-->
      <!--      <h4 class="color_white py-2">Cast</h4>-->
      <!--    </div>-->
      <!--  </div>-->
      <!--  <div class="swiper mySwiper">-->
      <!--    <div class="swiper-wrapper" id="castContainer"></div>-->
      <!--  </div>-->
      <!--</section>-->
      
      
      <!-- Crew -->
      <!--<section class="pb-2">-->
      <!--  <div class="row">-->
      <!--    <div class="col-7">-->
      <!--      <h4 class="color_white py-2">Crew</h4>-->
      <!--    </div>-->
      <!--  </div>-->
      <!--  <div class="swiper mySwiper">-->
      <!--    <div class="swiper-wrapper" id="crewContainer"></div>-->
      <!--  </div>-->
      <!--</section>-->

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
            <?php
            
            //echo "<pre>";//print_r( $movieimage); exit;?>
            <div class="col-8">
          <div class="row">
            <div class="col postion-relative">
              <img src="<?php echo $imgBase. $movieimage['backdrops'][0]['file_path']; ?>" class="w-100 border_radius_8 forCoverImg" data-img="<?php echo $imgBase. $movieimage['backdrops'][0]['file_path']; ?>" />
              
            <div id="contextMenu">
                <button id="setCoverBtn">Set as Cover Image</button>
            </div>
            </div>
          </div>
        </div>
        <div class="col-4">
          
             <div class="row">
              <?php 
              $posters = array_slice($movieimage['posters'], 0, 3);
              foreach($posters as $posters ){
                  $imgs = $imgBase . $posters['file_path'];
              ?>
              <div class="col-12 pb-1">
                <img src="<?php echo $imgs ?>" class="w-100 border_radius_8 forCoverImg" data-img="<?php echo $imgs ?>" />
              </div>
                
              <?php
              } ?>
         </div>
        </div>
        </div>
      </section>
      
      
      
<section class="Watch mt-4">
  <div class="row">
    <div class="col-12">
      <h4 class="color_white py-3">Behind The Scenes</h4>
    </div>
  </div>

  <div id="btsSingleVideo">
      <?php
       if($bts['status'] == 'success'){
           $video = $bts['bts_videos'][0]['youtube_id'];
           ?>
           <div style="position:relative;padding-bottom:56.25%;height:0;overflow:hidden;">
        <iframe  id="btsFrame" src="https://www.youtube.com/embed/<?php echo $video; ?>?enablejsapi=1&mute=1"
          style="position:absolute;top:0;left:0;width:100%;height:100;"
          allow="autoplay; encrypted-media"
          frameborder="0"
        ></iframe>
           <?php
       }else{
           echo "<p class='text-white'>No BTS video found.</p>";
       }
       ?>
      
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
      $similarMovies = fetchSimilarMovies($movie_id, 6);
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
<!--
//     //   Read More script
// document.addEventListener("DOMContentLoaded", function () {
//                   var desc = document.getElementById("movieOverview");
//                   var readMoreBtn = document.getElementById("readMoreBtn");
//                   var readLessBtn = document.getElementById("readLessBtn");
//                   var lineHeight = parseFloat(window.getComputedStyle(desc).lineHeight);
//                   var maxHeight = lineHeight * 3;
//                   if (desc.scrollHeight > maxHeight) {
//                     readMoreBtn.style.display = "inline";
//                     readMoreBtn.addEventListener("click", function () {
//                       desc.style.display = "block";
//                       desc.style.webkitLineClamp = "unset";
//                       desc.style.overflow = "visible";
//                       readMoreBtn.style.display = "none";
//                       readLessBtn.style.display = "inline";
//                     });
//                     readLessBtn.addEventListener("click", function () {
//                       desc.style.display = "-webkit-box";
//                       desc.style.webkitLineClamp = "3";
//                       desc.style.overflow = "hidden";
//                       readLessBtn.style.display = "none";
//                       readMoreBtn.style.display = "inline";
//                     });
//                   }
//                 });
-->
<script src="https://code.jquery.com/jquery-3.2.1.slim.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.0.0/dist/js/bootstrap.min.js"></script>
<script src="./src/js/swiper-bundle.min.js"></script>
<script>


// const apiKey = "094bbb72ddc9ec1e4b3138b338da8c9f";
// const movieId = <?php echo (int)$id; ?>;
// const imgBase = "https://image.tmdb.org/t/p/w500";

// // Get Movie Details
// fetch(`https://api.themoviedb.org/3/movie/${movieId}?api_key=${apiKey}&language=en-US&append_to_response=videos`)
//   .then(res => res.json())
//   .then(data => {
//     document.getElementById("moviePoster").src = imgBase + data.poster_path;
//     // document.getElementById("moviePoster").dataset.img =imgBase + data.poster_path;
//     document.getElementById("moviePoster").setAttribute("data-img", imgBase + data.poster_path);
//     document.getElementById("movieTitle").textContent = data.title;
//     //document.getElementById("movieMeta").innerHTML = `${data.release_date?.slice(0,4)} ${data.genres.map(g=>g.name).join(', ')}`;
//     //document.getElementById("movieRating").innerHTML = `IMDB ${data.vote_average.toFixed(1)} (${data.vote_count} votes)`;
//     document.getElementById("movieOverview").textContent = data.overview;
    
//     document.getElementById("movieMeta").innerHTML = `
//   <strong>Year:</strong> ${data.release_date?.slice(0,4)}<br>
//   <strong>Genre:</strong> ${data.genres.map(g => g.name).join(", ")}<br>
//   <strong>Feature Type:</strong> Movie<br>
//   <strong>Duration:</strong> ${data.runtime} min <br>
//   <strong>Rating:</strong> ${data.vote_average.toFixed(1)}/10 ⭐

// `;

//     const trailer = data.videos.results.find(v => v.type==="Trailer");
//     if (trailer) {
//   document.getElementById("trailerFrame").src = 
//     // `https://www.youtube.com/embed/${trailer.key}?modestbranding=1&rel=0&showinfo=0&controls=1&fs=0`;  
//     `https://www.youtube.com/embed/${trailer.key}?autoplay=1&mute=1&modestbranding=1&rel=0&showinfo=0&controls=1&fs=0`;


    
// }


//   const trailer = data.videos.results.find(v => v.type === "Trailer" && v.site === "YouTube");

//     if (trailer) {
//       // Show trailer in iframe

//     document.getElementById("trailerFrame").style.display = "block";
//       document.getElementById("trailerPoster").style.display = "none";
//      document.getElementById("trailerFrame").src = 
//         `https://www.youtube.com/embed/${trailer.key}?autoplay=1&mute=1&modestbranding=1&rel=0&showinfo=0&controls=1&fs=0&enablejsapi=1`;
//     } else {
//       // Show poster instead
//       document.getElementById("trailerFrame").style.display = "none";
//       document.getElementById("trailerPoster").style.display = "block";
//       document.getElementById("trailerPoster").src = imgBase + data.backdrop_path;
//       document.getElementById("trailerPoster").alt = data.title;
//     }
  

//   });

// Get Cast
// fetch(`https://api.themoviedb.org/3/movie/${movieId}/credits?api_key=${apiKey}&language=en-US`)
//   .then(res => res.json())
//   .then(data => {
//     const castContainer = document.getElementById("castContainer");
//     castContainer.innerHTML = "";
//     data.cast.slice(0, 10).forEach(actor => {
//       const profile = actor.profile_path ? imgBase + actor.profile_path : "./src/images/default-avatar.jpg";
//       castContainer.innerHTML += `
//         <div class="swiper-slide text-center color_white">
//           <div class="position-middle">
//             <img src="${profile}" class="rounded-circle" />
//           </div>
//           <p class="mb-0">${actor.name}</p>
//           <span class="RoleName">${actor.character || ''}</span>
//         </div>`;
//     });
//     new Swiper(".mySwiper", { slidesPerView: 3, spaceBetween: 10, freeMode: true });
//   });


// Get Cast & Crew
fetch(`https://api.themoviedb.org/3/movie/${movieId}/credits?api_key=${apiKey}&language=en-US`)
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

    // Filter important roles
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




// Get Gallery
// fetch(`https://api.themoviedb.org/3/movie/${movieId}/images?api_key=${apiKey}`)
//   .then(res => res.json())
//   .then(data => {
//     const galleryContainer = document.getElementById("galleryContainer");
//     const backdrops = data.backdrops.slice(0, 3);
//     if(backdrops.length){
//       galleryContainer.innerHTML = `
//         <div class="col-8">
//           <div class="row">
//             <div class="col postion-relative">
//               <img src="${imgBase + backdrops[0].file_path}" class="w-100 border_radius_8 forCoverImg" data-img="${imgBase + backdrops[0].file_path}" />
              
//             <div id="contextMenu">
//                 <button id="setCoverBtn">Set as Cover Image</button>
//             </div>
//             </div>
//           </div>
//         </div>
//         <div class="col-4">
//           <div class="row">
//             ${backdrops.slice(1).map(img => `
//               <div class="col-12 pb-1">
//                 <img src="${imgBase + img.file_path}" class="w-100 border_radius_8 forCoverImg" data-img="${imgBase + img.file_path}" />
//               </div>
//             `).join("")}
//           </div>
//         </div>`;
//     }
//   });
  
  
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
  window.location.href = "movieDetailPage.php?movie_id=" + id;
}

// const toggleCast = document.getElementById("toggleCast");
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



<script>
// Correct movie name from PHP
// let movieName = `<?php echo addslashes($rowmov['title']); ?>`;

// // API call to fetch BTS videos
// fetch(`api/making.php?q=${movieName}`)
//   .then(res => res.json())
//   .then(data => {
//     if (data.status !== "success") {
//       document.getElementById("btsSingleVideo").innerHTML =
//         `<p class='text-white'>No BTS video found.</p>`;
//       return;
//     }

//     let btsVideos = data.bts_videos;

//     if (!btsVideos || btsVideos.length === 0) {
//       document.getElementById("btsSingleVideo").innerHTML =
//         `<p class='text-white'>No BTS video found.</p>`;
//       return;
//     }

//     // 👉 Pick ONLY the top/famous BTS video
//      let v = btsVideos[0];

// //   // Render YouTube embed
//     document.getElementById("btsSingleVideo").innerHTML = `
//       <div style="position:relative;padding-bottom:56.25%;height:0;overflow:hidden;">
//         <iframe  
//             id="btsFrame" src="https://www.youtube.com/embed/${v.youtube_id}?enablejsapi=1&mute=1"
//           style="position:absolute;top:0;left:0;width:100%;height:100%;"
//           frameborder="0"
//           allow="autoplay; encrypted-media;">
//         </iframe>
//       </div>
//     `;
   
//  })

// // function playBts(videoId) {
// //   // ⛔ STOP trailer YouTube player
// //   stopTrailerVideo();

// //   // ▶️ Load & play BTS
// //   document.getElementById("btsSingleVideo").innerHTML = `
// //     <div style="position:relative;padding-bottom:56.25%;height:0;overflow:hidden;">
// //       <iframe
// //         id="btsFrame"
// //         src="https://www.youtube.com/embed/${videoId}?autoplay=1"
// //         style="position:absolute;top:0;left:0;width:100%;height:100%;"
// //         frameborder="0"
// //         allow="accelerometer; autoplay; encrypted-media; gyroscope; picture-in-picture"
// //         allowfullscreen>
// //       </iframe>
// //     </div>
// //   `;
// // }

//   .catch(err => {
//     console.log(err);
//     document.getElementById("btsSingleVideo").innerHTML =
//       `<p class='text-white'>Error loading BTS video.</p>`;
//   });
  
// function stopTrailerVideo() {
//   const trailerFrame = document.getElementById("trailerFrame");
//   if (trailerFrame && trailerFrame.src) {
//     trailerFrame.src = "";        // ⛔ stops YouTube playback
//     trailerFrame.style.display = "none"; // 👁 hide trailer
//   }
// }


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
</script>
</body>
</html>
