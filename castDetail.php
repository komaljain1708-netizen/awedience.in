<?php
include_once('./includes/connect.php');
include_once('./api/detail.php');
include_once('./api/setData.php');
require_once __DIR__ . '/api/tmdb_api.php';
$personId = $_GET['id'];  

$actor = detail('actor', $personId);
if (!$actor) {
  die("Actor not found");
}

$params = $_GET;
$currentPage = basename($_SERVER['PHP_SELF']);

$user_id = $_SESSION['id'];
$type = 'actor'; 
if(isset($_GET['action'])){
   $action = $_GET['action']; 
   movie_action($personId, $user_id, $action, $type);
  
}

// $params = $_GET;
// $currentPage = basename($_SERVER['PHP_SELF']);
// $user_id = $_SESSION['id'];

$personId = $_GET['id'];  

$person = getPersonDetails($personId);
$credits = getPersonCombinedCredits($personId);

// Age Calculation
$age = "";
if (!empty($person['birthday'])) {
    $age = date("Y") - date("Y", strtotime($person['birthday']));
}

// Known For – pick top 10 by popularity
$knownFor = $credits['cast'];
usort($knownFor, function($a, $b) {
    return $b['popularity'] <=> $a['popularity'];
});
$knownFor = array_slice($knownFor, 0, 10);

// Upcoming Movies
$upcoming = array_filter($credits['cast'], function($c) {
    return !empty($c['release_date']) && strtotime($c['release_date']) > time();
});
$upcoming = array_slice($upcoming, 0, 10);
?>
<?php
$host = $_SERVER['HTTP_HOST'];

// Request URI (path + query string)
$requestUri = $_SERVER['REQUEST_URI'];

$url =  $protocol . $host . $requestUri;

$whatsappURL = "https://wa.me/?text=" . urlencode($url);?>



<style>
.movie-overview::first-letter {
    color: #f4c51b;            /* Highlight color */
    text-transform: uppercase;
    font-weight: 700;          /* Bold first letter */
    font-size: 2.2em;          /* Larger first letter */
    font-family: "Playfair Display", serif; /* Elegant serif style */
  }
</style>

 <?php  include_once('./includes/header.php');?>


<div class="container-xxl position-relative w-93vh mt-5 pt-5">
    <div class="row">
        <!-- LEFT COLUMN - PROFILE IMAGE -->
        <div class="col-4">
            <div class="radius_8 bg_dark text-center border-0">
                <img
                    src="https://image.tmdb.org/t/p/w500<?= $person['profile_path'] ?>"
                    alt="<?= $person['name'] ?>"
                    class="img-fluid rounded-3 mb-3"
                />
            </div>
        </div>

        <!-- RIGHT COLUMN - DETAILS -->
        <div class="col-8">
            <div class="radius_8 bg_dark color_white">
                <div class="d-flex align-items-start justify-content-between">
                    <div>
                        <h1 class="fw-bold mb-2 font20"><?= $person['name'] ?></h1>

                        <ul class="list-unstyled mb-3">
                            <li>
                                <strong class= imdb_color>Born:</strong>
                                <?= $person['birthday'] ?> (<?= $age ?> Years)
                            </li>

                            <?php if (!empty($person['place_of_birth'])) { ?>
                                <li><strong class= imdb_color>Country:</strong> <?= $person['place_of_birth'] ?></li>
                            <?php } ?>

                            <li><strong class= imdb_color>Known for:</strong> <?= $person['known_for_department'] ?></li>
                        </ul>

                        <!-- SOCIAL LINKS -->
                        <div class="d-flex gap-2 mb-3">

                            <?php if ($person['external_ids']['facebook_id']) { ?>
                            <a href="https://facebook.com/<?= $person['external_ids']['facebook_id'] ?>" 
                               target="_blank"
                               class="d-inline-flex social_media_icons align-items-center justify-content-center rounded-circle">
                                <img src="./src/images/social-icon/facebook.svg" width="18" height="18" />
                            </a>
                            <?php } ?>

                            <?php if ($person['external_ids']['instagram_id']) { ?>
                            <a href="https://instagram.com/<?= $person['external_ids']['instagram_id'] ?>" 
                               target="_blank"
                               class="d-inline-flex social_media_icons align-items-center justify-content-center rounded-circle">
                                <img src="./src/images/social-icon/insta.svg" width="18" height="18" />
                            </a>
                            <?php } ?>

                            <?php if ($person['external_ids']['tiktok_id']) { ?>
                            <a href="https://tiktok.com/@<?= $person['external_ids']['tiktok_id'] ?>" 
                               target="_blank"
                               class="d-inline-flex social_media_icons align-items-center justify-content-center rounded-circle">
                                <img src="./src/images/social-icon/tiktok.svg" width="18" height="18" />
                            </a>
                            <?php } ?>

                            <?php if ($person['external_ids']['twitter_id']) { ?>
                            <a href="https://twitter.com/<?= $person['external_ids']['twitter_id'] ?>" 
                               target="_blank"
                               class="d-inline-flex social_media_icons align-items-center justify-content-center rounded-circle">
                                <img src="./src/images/social-icon/twitter.svg" width="18" height="18" />
                            </a>
                            <?php } ?>

                            <?php if ($person['external_ids']['youtube_id']) { ?>
                            <a href="https://www.youtube.com/<?= $person['external_ids']['youtube_id'] ?>" 
                               target="_blank"
                               class="d-inline-flex social_media_icons align-items-center justify-content-center rounded-circle">
                                <img src="./src/images/social-icon/youtube.svg" width="18" height="18" />
                            </a>
                            <?php } ?>

                        </div>
                          <div class="d-flex justify-content-start gap-3 py-1">
                                <button
                                class="btn p-0 border-0 bg-transparent"
                                
                                 onclick="shareOnWhatsApp('<?php echo $url; ?>')"
                              >
                                <img src="./src/images/shar-movie.svg" alt="" />
                              </button>
                              
                <?php if(isset($_SESSION['id']) && !empty($_SESSION['id'])) { ?>

<a href="<?php echo $currentPage . '?' . http_build_query(array_merge($params, ['action' => 'actor'])); ?>"
    class="btn p-0 border-0 bg-transparent favBtn"
    <?php echo get_favorites_by_id_cast($personId, $user_id, 'actor', $type); ?>>

    <?php if (get_favorites_by_id_cast($personId, $user_id, 'actor', $type) == "data-fav='1'") { ?>
        
        <!-- ❤️ FILLED RED HEART -->
        <i class="bi bi-heart-fill" style="color:#cc0303"></i>
       

    <?php } else { ?>

        <!-- 🤍 OUTLINE HEART -->
        <i class="bi bi-heart"></i>

    <?php } ?>

</a>

<?php } ?>


                             
                            </div>
          
                    </div>
                </div>
            </div>
        </div>

        <!-- BIOGRAPHY -->
        
      
<section>
    <div class="row">
        <div class="col">

            <!-- SHORT BIO -->
            <p id="shortBio" class="color_white movie-overview">
                <?= substr($person['biography'], 0, 400) ?>...
            </p>

            <!-- FULL BIO HIDDEN -->
            <p id="fullBio" class="color_white movie-overview" style="display:none;" >
                <?= nl2br($person['biography']) ?>
            </p>

            <div class="d-flex justify-content-end">
                <a href="javascript:void(0)" id="toggleBio" class="color_white text-decoration-underline">
                    Read More
                </a>
            </div>

        </div>
    </div>
</section>


        <!-- FAMOUS FOR -->
     <!--   <section class="pt-3">-->
     <!--       <div class="row">-->
     <!--           <div class="col-7">-->
     <!--               <h4 class="color_white py-3">Famous for</h4>-->
     <!--           </div>-->
     <!--       </div>-->

     <!--       <div class="swiper mySwiper">-->
     <!--           <div class="swiper-wrapper">-->
     <!--               <?php foreach ($knownFor as $kf) { ?>-->
     <!--                   <div class="swiper-slide">-->
     <!--                    <img src="https://image.tmdb.org/t/p/w500<?= $kf['poster_path'] ?>"-->
     <!--onclick="openDetail('<?= $kf['media_type'] ?>','<?= $kf['id'] ?>')"-->
     <!--style="cursor:pointer;">-->

     <!--                   </div>-->
     <!--               <?php } ?>-->
     <!--           </div>-->
     <!--       </div>-->
     <!--   </section>-->

        <!-- UPCOMING -->
        <section class="pt-3">
            <div class="row">
                <div class="col-7">
                    <h4 class="color_white py-3">Upcoming</h4>
                </div>
            </div>

            <div class="swiper mySwiper">
                <div class="swiper-wrapper">
                    <?php foreach ($upcoming as $up) { ?>
                        <div class="swiper-slide">
                            <img src="https://image.tmdb.org/t/p/w500<?= $up['poster_path'] ?>"
     onclick="openDetail('<?= $up['media_type'] ?>','<?= $up['id'] ?>')"
     style="cursor:pointer;">
                        </div>
                    <?php } ?>
                </div>
            </div>
        </section>

        <!-- WORKS GRID -->
        <section class="pt-3">
            <div class="row pb-4">
                <div class="col-7">
                    <h4 class="color_white mb-0">Filmography</h4>
                </div>
                <!--<div class="col p-0 d-flex justify-content-end">-->
                <!--    <a href="#">View All</a>-->
                <!--</div>-->
            </div>

            <div class="row bg_white radius_20">

                <?php foreach (array_slice($credits['cast'], 0, 90) as $work) { ?>
                <div class="col-4 position-relative p-2 position-middle">
                   <img src="https://image.tmdb.org/t/p/w500<?= $work['poster_path'] ?>"
                        class="movie-series-img"
                        onclick="openDetail('<?= $work['media_type'] ?>', '<?= $work['id'] ?>')"
                        style="cursor:pointer;"
                    />
                </div>
                <?php } ?>

            </div>
        </section>
    </div>
</div>

</main>
<?php  include_once('./includes/footer.php'); ?>

<script src="src/js/bootstrap.min.js"></script>

<script src="./src/js/swiper-bundle.min.js"></script>
<script>
var swiper = new Swiper(".mySwiper", {
    slidesPerView: 3,
    spaceBetween: 10,
    pagination: {
        el: ".swiper-pagination",
        clickable: true,
    },
});
</script>

<script>
document.getElementById("toggleBio").addEventListener("click", function () {
    const shortBio = document.getElementById("shortBio");
    const fullBio = document.getElementById("fullBio");

    if (fullBio.style.display === "none") {
        shortBio.style.display = "none";
        fullBio.style.display = "block";
        this.textContent = "Read Less";
    } else {
        shortBio.style.display = "block";
        fullBio.style.display = "none";
        this.textContent = "Read More";
    }
});


function openDetail(type, id) {
    const loader = document.getElementById("pageLoader");
    loader.style.display = "flex";
    if (type === "movie") {
        window.location.href = "movieDetailPage.php?movie_id=" + id;
    } 
    if (type === "tv") {
        window.location.href = "seriesDetailPage.php?series_id=" + id;
    }
}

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
<script>
document.querySelectorAll("img").forEach(function(img){
  img.addEventListener("contextmenu", function(e){
    e.preventDefault();
  });
  img.setAttribute("draggable","false");
});
</script>
