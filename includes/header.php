<?php
// echo "komal";die;
include_once('./includes/connect.php');
include_once('./api/detail.php');
// include_once('./api/fullsearch.php');
$path = '';
if(isset($_GET['movie_id']) && !empty($_GET['movie_id'])){
$id = (int)$_GET['movie_id'];
$rowmov = detail('movie', $id);
$namemovie = $rowmov['title'];
if($namemovie==''){
    $namemovie = $rowmov['name'];
}
$movieimg = $rowmov['poster_path'];
$path = !empty($movieimg)
    ? 'https://image.tmdb.org/t/p/w500' . $movieimg
    : SITE_URL . 'src/images/cover-pic.jpg';
}

if(isset($user_id) && !empty($user_id)){
    if (isFullPath($row['profile_image'])) {
        $userpath = $row['profile_image'];
    }else{
        $userpath = 'src/profile_images/' . $row['profile_image'];
    }
    
}
function isFullPath($image) {
    return preg_match('/^(https?:\/\/|\/)/i', $image);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <base href="<?php echo rtrim(BASE_URL, '/'); ?>/">
  <!-- Meta Information -->
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <?php if (!empty($pageRobots)) { ?>
<meta name="robots" content="<?php echo htmlspecialchars($pageRobots, ENT_QUOTES, 'UTF-8'); ?>">
<?php } ?>
  <?php
  $headerTitle = $pageTitle ?? '';
  if ($headerTitle === '') {
      if (!empty($_GET['movie_id']) && !empty($namemovie)) {
          $headerTitle = $namemovie . ' | Awedience';
      } elseif (!empty($userpath)) {
          $headerTitle = $row['first_name'] . ' ' . $row['last_name'] . ' | Awedience';
      } elseif (!empty($seriesposterPath)) {
          $headerTitle = $nameseries . ' | Awedience';
      } else {
          $headerTitle = 'Awedience';
      }
  }

  if (!empty($_GET['movie_id']) && !empty($path)) {
  ?>
  <meta property="og:image" content="<?php echo htmlspecialchars($path); ?>">
  <?php } elseif (!empty($userpath)) { ?>
  <meta property="og:image" content="<?php echo htmlspecialchars($userpath); ?>">
  <?php } elseif (!empty($seriesposterPath)) { ?>
  <meta property="og:image" content="<?php echo htmlspecialchars($seriesposterPath); ?>">
  <?php } ?>
  <meta name="google-site-verification" content="_QHuCSzqmOGcuzrBc8ny-StY5TfGJoyTVmwGOgiotcM" />
  <title><?php echo htmlspecialchars($headerTitle); ?></title>
  
 <!-- Stylesheets -->
  <link href="src/css/bootstrap.min.css" rel="stylesheet" />
  <link href="src/css/style.css" rel="stylesheet" />
  <link href="src/css/searchOverlay.css" rel="stylesheet" />
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />
  <link rel="stylesheet" href="src/css/owl.carousel.min.css" />
 <link rel="stylesheet" href="src/css/blog.css" />
<meta name="description"
content="<?php echo htmlspecialchars($pageDescription ?? 'Discover trending movies and TV shows, read community reviews, create watchlists, rate your favorites, and connect with entertainment lovers on Awedience.', ENT_QUOTES, 'UTF-8'); ?>">
<meta name="keywords"
content="movies, tv shows, movie reviews, entertainment, imdb alternative, tmdb, watchlist">
<?php if (!empty($pageCanonical)) { ?>
  <link rel="canonical" href="<?php echo htmlspecialchars($pageCanonical, ENT_QUOTES, 'UTF-8'); ?>">
<?php } ?>
<?php if (!empty($movieJsonLd)) { ?>
  <script type="application/ld+json"><?php echo json_encode($movieJsonLd, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE); ?></script>
<?php } ?>
    

  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css" />
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">
  <!-- Manifest for PWA -->
  <!-- Web App Manifest -->
<link rel="manifest" href="src/images/site.webmanifest">
<!-- Favicon for browsers -->
<link rel="icon" type="image/png" sizes="32x32" href="src/images/favicon-32x32.png">
<link rel="icon" type="image/png" sizes="16x16" href="src/images/favicon-16x16.png">

<!-- Apple Touch Icon (for iOS Safari) -->
<link rel="apple-touch-icon" sizes="180x180" href="src/images/apple-touch-icon.png">
<link rel="apple-touch-startup-image" media="screen and (device-width: 440px) and (device-height: 956px) and (-webkit-device-pixel-ratio: 3) and (orientation: landscape)" href="splash_screens/iPhone_17_Pro_Max__iPhone_16_Pro_Max_landscape.png">
<link rel="apple-touch-startup-image" media="screen and (device-width: 402px) and (device-height: 874px) and (-webkit-device-pixel-ratio: 3) and (orientation: landscape)" href="splash_screens/iPhone_17_Pro__iPhone_17__iPhone_16_Pro_landscape.png">
<link rel="apple-touch-startup-image" media="screen and (device-width: 430px) and (device-height: 932px) and (-webkit-device-pixel-ratio: 3) and (orientation: landscape)" href="splash_screens/iPhone_16_Plus__iPhone_15_Pro_Max__iPhone_15_Plus__iPhone_14_Pro_Max_landscape.png">
<link rel="apple-touch-startup-image" media="screen and (device-width: 420px) and (device-height: 912px) and (-webkit-device-pixel-ratio: 3) and (orientation: landscape)" href="splash_screens/iPhone_Air_landscape.png">
<link rel="apple-touch-startup-image" media="screen and (device-width: 393px) and (device-height: 852px) and (-webkit-device-pixel-ratio: 3) and (orientation: landscape)" href="splash_screens/iPhone_16__iPhone_15_Pro__iPhone_15__iPhone_14_Pro_landscape.png">
<link rel="apple-touch-startup-image" media="screen and (device-width: 428px) and (device-height: 926px) and (-webkit-device-pixel-ratio: 3) and (orientation: landscape)" href="splash_screens/iPhone_14_Plus__iPhone_13_Pro_Max__iPhone_12_Pro_Max_landscape.png">
<link rel="apple-touch-startup-image" media="screen and (device-width: 390px) and (device-height: 844px) and (-webkit-device-pixel-ratio: 3) and (orientation: landscape)" href="splash_screens/iPhone_16e__iPhone_14__iPhone_13_Pro__iPhone_13__iPhone_12_Pro__iPhone_12_landscape.png">
<link rel="apple-touch-startup-image" media="screen and (device-width: 375px) and (device-height: 812px) and (-webkit-device-pixel-ratio: 3) and (orientation: landscape)" href="splash_screens/iPhone_13_mini__iPhone_12_mini__iPhone_11_Pro__iPhone_XS__iPhone_X_landscape.png">
<link rel="apple-touch-startup-image" media="screen and (device-width: 414px) and (device-height: 896px) and (-webkit-device-pixel-ratio: 3) and (orientation: landscape)" href="splash_screens/iPhone_11_Pro_Max__iPhone_XS_Max_landscape.png">
<link rel="apple-touch-startup-image" media="screen and (device-width: 414px) and (device-height: 896px) and (-webkit-device-pixel-ratio: 2) and (orientation: landscape)" href="splash_screens/iPhone_11__iPhone_XR_landscape.png">
<link rel="apple-touch-startup-image" media="screen and (device-width: 414px) and (device-height: 736px) and (-webkit-device-pixel-ratio: 3) and (orientation: landscape)" href="splash_screens/iPhone_8_Plus__iPhone_7_Plus__iPhone_6s_Plus__iPhone_6_Plus_landscape.png">
<link rel="apple-touch-startup-image" media="screen and (device-width: 375px) and (device-height: 667px) and (-webkit-device-pixel-ratio: 2) and (orientation: landscape)" href="splash_screens/iPhone_8__iPhone_7__iPhone_6s__iPhone_6__4.7__iPhone_SE_landscape.png">
<link rel="apple-touch-startup-image" media="screen and (device-width: 320px) and (device-height: 568px) and (-webkit-device-pixel-ratio: 2) and (orientation: landscape)" href="splash_screens/4__iPhone_SE__iPod_touch_5th_generation_and_later_landscape.png">
<link rel="apple-touch-startup-image" media="screen and (device-width: 1032px) and (device-height: 1376px) and (-webkit-device-pixel-ratio: 2) and (orientation: landscape)" href="splash_screens/13__iPad_Pro_M4_landscape.png">
<link rel="apple-touch-startup-image" media="screen and (device-width: 1024px) and (device-height: 1366px) and (-webkit-device-pixel-ratio: 2) and (orientation: landscape)" href="splash_screens/12.9__iPad_Pro_landscape.png">
<link rel="apple-touch-startup-image" media="screen and (device-width: 834px) and (device-height: 1210px) and (-webkit-device-pixel-ratio: 2) and (orientation: landscape)" href="splash_screens/11__iPad_Pro_M4_landscape.png">
<link rel="apple-touch-startup-image" media="screen and (device-width: 834px) and (device-height: 1194px) and (-webkit-device-pixel-ratio: 2) and (orientation: landscape)" href="splash_screens/11__iPad_Pro__10.5__iPad_Pro_landscape.png">
<link rel="apple-touch-startup-image" media="screen and (device-width: 820px) and (device-height: 1180px) and (-webkit-device-pixel-ratio: 2) and (orientation: landscape)" href="splash_screens/10.9__iPad_Air_landscape.png">
<link rel="apple-touch-startup-image" media="screen and (device-width: 834px) and (device-height: 1112px) and (-webkit-device-pixel-ratio: 2) and (orientation: landscape)" href="splash_screens/10.5__iPad_Air_landscape.png">
<link rel="apple-touch-startup-image" media="screen and (device-width: 810px) and (device-height: 1080px) and (-webkit-device-pixel-ratio: 2) and (orientation: landscape)" href="splash_screens/10.2__iPad_landscape.png">
<link rel="apple-touch-startup-image" media="screen and (device-width: 768px) and (device-height: 1024px) and (-webkit-device-pixel-ratio: 2) and (orientation: landscape)" href="splash_screens/9.7__iPad_Pro__7.9__iPad_mini__9.7__iPad_Air__9.7__iPad_landscape.png">
<link rel="apple-touch-startup-image" media="screen and (device-width: 744px) and (device-height: 1133px) and (-webkit-device-pixel-ratio: 2) and (orientation: landscape)" href="splash_screens/8.3__iPad_Mini_landscape.png">
<link rel="apple-touch-startup-image" media="screen and (device-width: 440px) and (device-height: 956px) and (-webkit-device-pixel-ratio: 3) and (orientation: portrait)" href="splash_screens/iPhone_17_Pro_Max__iPhone_16_Pro_Max_portrait.png">
<link rel="apple-touch-startup-image" media="screen and (device-width: 402px) and (device-height: 874px) and (-webkit-device-pixel-ratio: 3) and (orientation: portrait)" href="splash_screens/iPhone_17_Pro__iPhone_17__iPhone_16_Pro_portrait.png">
<link rel="apple-touch-startup-image" media="screen and (device-width: 430px) and (device-height: 932px) and (-webkit-device-pixel-ratio: 3) and (orientation: portrait)" href="splash_screens/iPhone_16_Plus__iPhone_15_Pro_Max__iPhone_15_Plus__iPhone_14_Pro_Max_portrait.png">
<link rel="apple-touch-startup-image" media="screen and (device-width: 420px) and (device-height: 912px) and (-webkit-device-pixel-ratio: 3) and (orientation: portrait)" href="splash_screens/iPhone_Air_portrait.png">
<link rel="apple-touch-startup-image" media="screen and (device-width: 393px) and (device-height: 852px) and (-webkit-device-pixel-ratio: 3) and (orientation: portrait)" href="splash_screens/iPhone_16__iPhone_15_Pro__iPhone_15__iPhone_14_Pro_portrait.png">
<link rel="apple-touch-startup-image" media="screen and (device-width: 428px) and (device-height: 926px) and (-webkit-device-pixel-ratio: 3) and (orientation: portrait)" href="splash_screens/iPhone_14_Plus__iPhone_13_Pro_Max__iPhone_12_Pro_Max_portrait.png">
<link rel="apple-touch-startup-image" media="screen and (device-width: 390px) and (device-height: 844px) and (-webkit-device-pixel-ratio: 3) and (orientation: portrait)" href="splash_screens/iPhone_16e__iPhone_14__iPhone_13_Pro__iPhone_13__iPhone_12_Pro__iPhone_12_portrait.png">
<link rel="apple-touch-startup-image" media="screen and (device-width: 375px) and (device-height: 812px) and (-webkit-device-pixel-ratio: 3) and (orientation: portrait)" href="splash_screens/iPhone_13_mini__iPhone_12_mini__iPhone_11_Pro__iPhone_XS__iPhone_X_portrait.png">
<link rel="apple-touch-startup-image" media="screen and (device-width: 414px) and (device-height: 896px) and (-webkit-device-pixel-ratio: 3) and (orientation: portrait)" href="splash_screens/iPhone_11_Pro_Max__iPhone_XS_Max_portrait.png">
<link rel="apple-touch-startup-image" media="screen and (device-width: 414px) and (device-height: 896px) and (-webkit-device-pixel-ratio: 2) and (orientation: portrait)" href="splash_screens/iPhone_11__iPhone_XR_portrait.png">
<link rel="apple-touch-startup-image" media="screen and (device-width: 414px) and (device-height: 736px) and (-webkit-device-pixel-ratio: 3) and (orientation: portrait)" href="splash_screens/iPhone_8_Plus__iPhone_7_Plus__iPhone_6s_Plus__iPhone_6_Plus_portrait.png">
<link rel="apple-touch-startup-image" media="screen and (device-width: 375px) and (device-height: 667px) and (-webkit-device-pixel-ratio: 2) and (orientation: portrait)" href="splash_screens/iPhone_8__iPhone_7__iPhone_6s__iPhone_6__4.7__iPhone_SE_portrait.png">
<link rel="apple-touch-startup-image" media="screen and (device-width: 320px) and (device-height: 568px) and (-webkit-device-pixel-ratio: 2) and (orientation: portrait)" href="splash_screens/4__iPhone_SE__iPod_touch_5th_generation_and_later_portrait.png">
<link rel="apple-touch-startup-image" media="screen and (device-width: 1032px) and (device-height: 1376px) and (-webkit-device-pixel-ratio: 2) and (orientation: portrait)" href="splash_screens/13__iPad_Pro_M4_portrait.png">
<link rel="apple-touch-startup-image" media="screen and (device-width: 1024px) and (device-height: 1366px) and (-webkit-device-pixel-ratio: 2) and (orientation: portrait)" href="splash_screens/12.9__iPad_Pro_portrait.png">
<link rel="apple-touch-startup-image" media="screen and (device-width: 834px) and (device-height: 1210px) and (-webkit-device-pixel-ratio: 2) and (orientation: portrait)" href="splash_screens/11__iPad_Pro_M4_portrait.png">
<link rel="apple-touch-startup-image" media="screen and (device-width: 834px) and (device-height: 1194px) and (-webkit-device-pixel-ratio: 2) and (orientation: portrait)" href="splash_screens/11__iPad_Pro__10.5__iPad_Pro_portrait.png">
<link rel="apple-touch-startup-image" media="screen and (device-width: 820px) and (device-height: 1180px) and (-webkit-device-pixel-ratio: 2) and (orientation: portrait)" href="splash_screens/10.9__iPad_Air_portrait.png">
<link rel="apple-touch-startup-image" media="screen and (device-width: 834px) and (device-height: 1112px) and (-webkit-device-pixel-ratio: 2) and (orientation: portrait)" href="splash_screens/10.5__iPad_Air_portrait.png">
<link rel="apple-touch-startup-image" media="screen and (device-width: 810px) and (device-height: 1080px) and (-webkit-device-pixel-ratio: 2) and (orientation: portrait)" href="splash_screens/10.2__iPad_portrait.png">
<link rel="apple-touch-startup-image" media="screen and (device-width: 768px) and (device-height: 1024px) and (-webkit-device-pixel-ratio: 2) and (orientation: portrait)" href="splash_screens/9.7__iPad_Pro__7.9__iPad_mini__9.7__iPad_Air__9.7__iPad_portrait.png">
<link rel="apple-touch-startup-image" media="screen and (device-width: 744px) and (device-height: 1133px) and (-webkit-device-pixel-ratio: 2) and (orientation: portrait)" href="splash_screens/8.3__iPad_Mini_portrait.png">

<style>
#contextMenu222 {
    display:none;
    position:absolute;
    background:rgb(16 16 16);
    border:1px solid #999;
    padding:10px;
    z-index:9999;
    border-radius: 30px;
}
#contextMenu111 {
    display:none;
    position:absolute;
    background:rgb(16 16 16);
    border:1px solid #999;
    padding:10px;
    z-index:9999;
    border-radius: 30px;
}
#setProfileBtn, #setCoverBtn{
    background:#FFF;
    border: 0;
    color: #000; border: #000 solid 1px;
    top: 30%; margin:10px;
  left:20%; 
  padding:5px;
  z-index:9999;
}
/*#setCoverBtn{*/
/*    background: rgb(16 16 16);*/
/*    border: 0;*/
/*    color: white;*/
/*}*/

/* modal styles */
#contextMenu{ 
  position:absolute;
  top: 20%;
    left: 20%;
  z-index:9999;
}
#contextMenu1 {
  display:none;
  position:absolute;
  top: 20%;
    left:0%;
  z-index:9999;
}
#contextMenu2 { 
  position:absolute;
  top:20%;
    right:3%;
  z-index:9999;
}
</style>
  <script src="src/js/jquery.min.js"></script>
  <script src="src/js/owl.carousel.js"></script>
  <!-- Service Worker Registration -->
  <!--<script>-->
  <!--  if ("serviceWorker" in navigator) {-->
  <!--    window.addEventListener("load", () => {-->
  <!--      navigator.serviceWorker-->
  <!--        .register("service-worker.js")-->
  <!--        .then((registration) => {-->
  <!--          console.log(-->
  <!--            "Service Worker registered with scope:",-->
  <!--            registration.scope-->
  <!--          );-->
  <!--        })-->
  <!--        .catch((error) => {-->
  <!--          console.error("Service Worker registration failed:", error);-->
  <!--        });-->
  <!--    });-->
  <!--  }-->
  <!--</script>-->
  <script>
    // Enable jQuery noConflict mode
    var jq = jQuery.noConflict(true);
    jq(document).ready(function () {
      var owl = jq('.owl-carousel');
      owl.owlCarousel({
        items: 3,
        loop: true,
        margin: 10,
        autoplay: true,
        autoplayTimeout: 1000,
        autoplayHoverPause: true
      });
      jq('.play').on('click', function () {
        owl.trigger('play.owl.autoplay', [1000])
      })
      jq('.stop').on('click', function () {
        owl.trigger('stop.owl.autoplay')
      })
    })
  </script>
  
  <script async src="https://www.googletagmanager.com/gtag/js?id=G-MTMYWNMH6T"></script>
<script>
  window.dataLayer = window.dataLayer || [];
  function gtag(){dataLayer.push(arguments);}
  gtag('js', new Date());

  gtag('config', 'G-MTMYWNMH6T');
</script>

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

<body>
    
    <!-- Google Tag Manager (noscript) --> <noscript> <iframe src="https://www.googletagmanager.com/ns.html?id=GTM-NTDX5N22" height="0" width="0" style="display:none;visibility:hidden"> </iframe> </noscript> <!-- End Google Tag Manager (noscript) -->
    <div id="pageLoader" style="display:none;">
    <!--<lottie-player src="loader.json" autoplay loop></lottie-player>-->
  <img id="loaderImg" src="loader.gif" alt="Loading..." />
</div>
  <main class="container" class="hidden111">
    <!-- Header Section start -->
    <header class="py-2 my-2  border-bottom radius_8 bg_white">
      <div class="container-xxl flex-wrap flex-md-nowrap d-flex">
        <!-- Logo -->
        <a href="<?php echo BASE_URL; ?>" class="navbar-brand p-0 me-auto mt-1" id="dropdownNavLink" aria-expanded="false">
          <img src="src/images/logo.svg" alt="Logo" />
        </a>
        
        <!-- Login session start -->

<?php 
if(isset($_SESSION['id']) && !empty($_SESSION['id'])){
     ?>
      <div class="d-flex align-items-center">
           <button class="search_btn" onclick="openSearchOverlay()"><img src="src/images/search_button.svg" /></button>
          <div class="flex-shrink-0 dropdown d-flex">
            <!--<a href="#" class="d-block link-dark text-decoration-none" id="dropdownUser2" data-bs-toggle="dropdown"-->
            <!--  aria-expanded="false">-->

              <?php
            $img2 = $rowlogin['profile_image'];
            if(isFullPath($img2)){
                $img2 = $img2;
            }else{
                $img2 = './src/profile_images/' . $img2;
            }
             ?>
              <div onclick="profilepage()" class="d-block">
   <img src="<?php echo $img2; ?>"
        alt="mdo" width="32" height="32" class="rounded-circle" />
</div>
<span
   class="d-block link-dark text-decoration-none dropdown-toggle p-2 pr-0"
   id="dropdownUser1"
   data-bs-toggle="dropdown"
   aria-expanded="false" ></span> 
           <ul class="dropdown-menu text-small" aria-labelledby="dropdownUser1"> 
    <li><a class="dropdown-item" href="./createProfile/changepassword.php">Settings</a></li>
    <li><hr class="dropdown-divider"></li>
    <li><a class="dropdown-item" href="index.php?logout=true">Log out</a></li>
  </ul>
          </div>
        </div>
    <?php
}else{
    ?>
     <!-- Login and Sign Up Buttons -->
        <div class="d-flex align-items-center">
          <div class="d-flex">
              <button class="search_btn" onclick="openSearchOverlay()"><img src="src/images/search_button.svg" /></button>
            <a class="d-block link-dark text-decoration-none py-2 mr-2 logo" data-bs-toggle="modal" 
              data-bs-target="#exampleModal">Login</a>&nbsp;&nbsp;
            <button type="button" class="btn bg_black" onclick="location.href='home.php'">Sign Up</button>
          </div>
        </div>
    <?php
}
?>
 <!-- Login session end -->
      </div>
    </header><!-- Header Section end-->
    
     <!--Search Popup start -->
           <div id="searchOverlay">
  <div class="search-overlay">
    <button type="button" class="close" onclick="closeSearchOverlay()">&times;</button>
    <h4 class="mb-0">Search</h4>
    <p>Search by Movie,Series Or Cast</p>

    <input
      class="form-control mb-3"
      type="text"
      placeholder="Type a Movie,Series or Cast name..."
      id="overlay-search-input"
      autofocus
    />

    <!-- Results will show here -->
    <div id="searchResults" class="row mt-3"></div>
  </div>
</div>


     <!-- Search popup end -->
     
    <!--forgot passowrd popup-->
     <div class="modal fade" id="forgotPassword" tabindex="-1" aria-labelledby="forgotPassword">
    <div class="modal-dialog">
        <div class="modal-content">
    <div class="card shadow p-4 radius_8" style="max-width:400px; width:100%;">
      <div class="modal-header border-0 p-0 mb-3">
        <h3 class="modal-title mb-0">Forgot Password</h3>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body p-0">
        <form method="POST">
          <div class="form-outline mb-4">
            <label class="form-label">Email*</label>
            <input type="email" name="email" class="form-control" placeholder="Enter your registered email" required>
          </div>
          <button class="btn login_btn w-100" type="submit">Send Reset Link</button>
          <div class="text-center mt-3">
            <a href="index.php" class="small">Back to Login</a>
          </div>
        </form>
      </div>
    </div></div>
  </div>
  </div>
    <!--forgot passowrd popup-->
<!--Login Updated popup start-->
 <div class="modal fade" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel"
      aria-hidden="true" style="top: 118px;">
      <div class="modal-dialog">
        <div class="modal-content">
          <div class="modal-header">
            <h3 class="modal-title mb-0" id="exampleModalLabel">Sign in</h3>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
          </div>
          
<div class="modal-body">
  <form id="loginForm" method="post" action="login.php">
    <!-- Email / Username -->
    <div class="form-outline mb-4">
      <label class="form-label" for="typeEmailX-2">Email ID or Username*</label>
      <input type="text" id="typeEmailX-2" name="email_username" class="form-control"
        placeholder="Enter email ID or username" required />
      <small id="emailError" class="text-danger"></small>
    </div>

    <!-- Password -->
    <div class="form-outline mb-4">
      <label class="form-label" for="typePasswordX-2">Password*</label>
      <input type="password" id="typePasswordX-2" name="password" class="form-control"
        placeholder="Enter password" required />
      <!--<small id="passError" class="text-danger"></small>-->
    </div>
    
    <!-- Show password -->
<div class="form-check mb-4">
  <input class="form-check-input" type="checkbox" id="showPassword">
  <label class="form-check-label" for="showPassword">Show Password</label>
</div>
    <div class="form-check d-flex justify-content-end mb-4">
<!--        <a href="#" data-bs-toggle="modal" data-bs-target="#forgotPassword">-->
<!--  Forgot Password?-->
<!--</a>   -->

        <a href="forgot-password.php" style="color:#3a3939">Forgot password?</a>
      <!--<a class="forget-password" data-bs-toggle="modal" -->
      <!--        data-bs-target="#forgotPassword">Forgot password?</a>-->
    </div>
    <button class="btn login_btn w-100" type="submit" onclick="formsubmit()">
      Login
    </button>
    <!--<p class="text-center my-2">- OR -</p>-->
    <!--<button type="button" class="login-with-google-btn" onclick="location.href='google-login.php'">-->
    <!--  Continue with Google-->
    <!--</button>-->
    <p class="text-center my-2"  style="color:#3a3939">New user? <a href="home.php">Sign Up</a></p>
  </form>
</div>

          <!--<div class="modal-body">-->
          <!--  <form>-->
          <!--    <div class="form-outline mb-4">-->
          <!--      <label class="form-label" for="typeEmailX-2">Email ID or Username*</label>-->
          <!--      <input type="email" id="typeEmailX-2" class="form-control" placeholder="Enter email ID or username" required />-->
          <!--    </div>-->
          <!--    <div class="form-outline mb-4">-->
          <!--      <label class="form-label" for="typePasswordX-2">Password*</label>-->
          <!--      <input type="password" id="typePasswordX-2" class="form-control"-->
          <!--        placeholder="Enter password" required />-->
          <!--    </div>-->
          <!--    <div class="form-check d-flex justify-content-end mb-4">-->
          <!--      <a class="forget-password" href="#!">-->
          <!--        Forgot password?-->
          <!--      </a>-->
          <!--    </div>-->
          <!--    <button class="btn login_btn w-100" onclick="location.href='home.php'" type="submit">-->
          <!--      Login-->
          <!--    </button>-->
          <!--    <p class="text-center my-2">- OR -</p>-->
          <!--    <button type="button" class="login-with-google-btn" onclick="location.href='google-login.php'">-->
          <!--      Continue with Google-->
          <!--    </button>-->
          <!--    <p class="text-center my-2">Existing user? <a href="#">Sign Up</a> </p>-->
          <!--  </form>-->
          <!--</div>-->
        </div>
      </div>
    </div>
    
    
<!--<div id="contextMenu">-->
<!--    <button id="setCoverBtn">Set as Cover Image</button>-->
<!--</div>-->
<!--<div id="contextMenu1">-->
<!--    <button id="setProfileBtn">Set as Profile Image</button>-->
<!--</div>-->

<!--<div id="menuModal">-->
<!--  <div class="modal-box">-->
<!--    <button id="setProfileBtn">Set as Profile Image</button>-->
<!--  </div>-->
<!--</div>-->
 <!-- Login popup end -->
 <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
function confirmDelete() {
  Swal.fire({
    title: "Are you sure?",
    text: "Your account will be permanently deleted.",
    icon: "warning",
    showCancelButton: true,
    confirmButtonColor: "#d33",
    cancelButtonColor: "#3085d6",
    confirmButtonText: "Yes, delete it",
    cancelButtonText: "Cancel"
  }).then((result) => {
    if (result.isConfirmed) {
      window.location.href = './createProfile/delete_account.php';
    }
  });
}
</script>
<?php 
if(isset($_SESSION['id']) && !empty($_SESSION['id'])){
?>

<script>
// let selectedImage = "";
// let pressTimer;

// /* Long press event for touch devices */
// document.querySelectorAll(".gallery-item img").forEach(img => {
// console.log("komal");
//   img.addEventListener("touchstart", function(e){
//     selectedImage = this.getAttribute("data-img");

//     pressTimer = setTimeout(() => {
//       openModal();
//     }, 600); // long press duration in ms
//   });

//   img.addEventListener("touchend", function(){
//     clearTimeout(pressTimer);
//   });

//   img.addEventListener("touchmove", function(){
//     clearTimeout(pressTimer); // cancel if finger moves
//   });

// });

// /* open menu modal */
// function openModal(){
//   document.getElementById("menuModal").style.display = "flex";
// }

// /* close modal */
// function closeModal(){
//   document.getElementById("menuModal").style.display = "none";
// }

// /* AJAX call for updating profile */
// document.getElementById("setProfileBtn").addEventListener("click", function(){
//   fetch("updateProfile.php", {
//     method: "POST",
//     headers: { "Content-Type":"application/x-www-form-urlencoded" },
//     body: "profileimage=" + selectedImage
//   })
//   .then(res => res.text())
//   .then(msg => {
//     alert(msg);
//     closeModal();
//   });
// });
</script>

<!--profile button-->
<script>
(function() {
  // ensure DOM is ready
  document.addEventListener('DOMContentLoaded', () => {
    const menu = document.getElementById('contextMenu1');
    let selectedImage = null;
    
    document.addEventListener("touchstart", function (e) {
        const img = e.target.closest('.profile-option1');

      if (!img) {
        if (menu) menu.style.display = 'none';
        return;
      }

      selectedImage = img.getAttribute('data-img') || img.src || null;
      console.log('Selected image:', selectedImage);

      if (menu) {
        menu.style.display = 'block';
        menu.setAttribute('aria-hidden', 'false');
      }
    });
   
    const setProfileBtn = document.getElementById('setProfileBtn');
    if (setProfileBtn) {
      setProfileBtn.addEventListener('touchstart', () => {
        if (!selectedImage) {
          alert('No image selected');
          return;
        }
        fetch("updateProfile.php", {
          method: "POST",
          headers: { "Content-Type": "application/x-www-form-urlencoded" },
          body: "profileimage=" + selectedImage
        })
        .then(res => res.text())
        .then(data => console.log(data));
        if (menu) {
          menu.style.display = 'none';
          menu.setAttribute('aria-hidden', 'true');
        }
      });
    }
  });
})();
</script>

<!-- cover picture -->
<!--profile button-->
<script>
// (function() {
//   // ensure DOM is ready
//   document.addEventListener('DOMContentLoaded', () => {
//     const menu = document.getElementById('contextMenu');
//     let selectedImage = null;
    
//     document.addEventListener("touchstart", function (e) {
//         const img = e.target.closest('.forCoverImg');
       
//       if (!img) {
//         if (menu) menu.style.display = 'none';
//         return;
//       }

//       selectedImage = img.getAttribute('data-img') || img.src || null;
//       console.log('Selected image:', selectedImage);

//       if (menu) {
//         menu.style.display = 'block';
//         menu.setAttribute('aria-hidden', 'false');
//       }
//     });
   
//     const setProfileBtn = document.getElementById('setCoverBtn');
//     if (setProfileBtn) {
//       setProfileBtn.addEventListener('touchstart', () => {
//         if (!selectedImage) {
//           alert('No image selected');
//           return;
//         }
//         fetch("updateProfile.php", {
//           method: "POST",
//           headers: { "Content-Type": "application/x-www-form-urlencoded" },
//           body: "image=" + selectedImage
//         })
//         .then(res => res.text())
//         .then(data => console.log(data));
//         if (menu) {
//           menu.style.display = 'none';
//           menu.setAttribute('aria-hidden', 'true');
//         }
//       });
//     }
//   });
// })();
</script>
<!--<script>-->
<!--(function() {-->
<!--  document.addEventListener('DOMContentLoaded', () => {-->
<!--    const menu = document.getElementById('contextMenu');-->
<!--    let selectedImage = null;-->

<!--    function showMenu(e) {-->
<!--      const img = e.target.closest('.forCoverImg');-->

<!--      if (!img) {-->
<!--        if (menu) menu.style.display = 'none';-->
<!--        return;-->
<!--      }-->

<!--      selectedImage = img.getAttribute('data-img') || img.src || null;-->
<!--      console.log('Selected image:', selectedImage);-->

<!--      if (menu) {-->
<!--        menu.style.display = 'block';-->
<!--        const pageY = e.touches ? e.touches[0].pageY : e.pageY;-->
<!--        const pageX = e.touches ? e.touches[0].pageX : e.pageX;-->
<!--        menu.style.top = pageY + 'px';-->
<!--        menu.style.left = pageX + 'px';-->
<!--        menu.setAttribute('aria-hidden', 'false');-->
<!--      }-->
<!--    }-->

<!--    document.addEventListener('touchstart', showMenu);-->
<!--    document.addEventListener('mousedown', showMenu);-->

<!--    document.addEventListener('click', function() {-->
<!--      if (menu) {-->
<!--        menu.style.display = 'none';-->
<!--        menu.setAttribute('aria-hidden', 'true');-->
<!--      }-->
<!--    });-->

<!--    const setCoverBtn = document.getElementById('setCoverBtn');-->
<!--    if (setCoverBtn) {-->
<!--      setCoverBtn.addEventListener('click', function(e) {-->
<!--        e.stopPropagation();-->
<!--        if (!selectedImage) {-->
<!--          alert('No image selected');-->
<!--          return;-->
<!--        }-->
<!--        fetch("updateProfile.php", {-->
<!--          method: "POST",-->
<!--          headers: { "Content-Type": "application/x-www-form-urlencoded" },-->
<!--          body: "image=" + selectedImage-->
<!--        })-->
<!--        .then(res => res.text())-->
<!--        .then(data => console.log(data));-->
<!--        if (menu) {-->
<!--          menu.style.display = 'none';-->
<!--          menu.setAttribute('aria-hidden', 'true');-->
<!--        }-->
<!--      });-->
<!--    }-->
<!--  });-->
<!--})();-->
<!--</script>-->

<?php } ?>

 <script>

function formsubmit() {
    // console.log("aaaa");
    document.getElementById("pageLoader").style.display = "flex";
}
// document.getElementById("loginForm").addEventListener("submit", function() {
    
//     document.getElementById("pageLoader").style.display = "flex";
// });


    function profilepage(){
         const loader = document.getElementById("pageLoader");
    loader.style.display = "flex";
  window.location.href = "<?php echo BASE_URL; ?>profilePage.php";
    } 
</script>
