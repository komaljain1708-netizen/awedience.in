
<!DOCTYPE html>
<html lang="en">
<head>
  <!-- Meta Information -->
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  
    <meta property="og:image" content="<?php echo htmlspecialchars($posterPath); ?>">
  <title>Awedience</title>
 <!-- Stylesheets -->
  <link href="src/css/bootstrap.min.css" rel="stylesheet" />
  <link href="src/css/style.css" rel="stylesheet" />
  <link href="src/css/searchOverlay.css" rel="stylesheet" />
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />
  <link rel="stylesheet" href="src/css/owl.carousel.min.css" />
  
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

  <script src="src/js/jquery.min.js"></script>
  <script src="src/js/owl.carousel.js"></script>
  <!-- Service Worker Registration -->
  <script>
    if ("serviceWorker" in navigator) {
      window.addEventListener("load", () => {
        navigator.serviceWorker
          .register("service-worker.js")
          .then((registration) => {
            console.log(
              "Service Worker registered with scope:",
              registration.scope
            );
          })
          .catch((error) => {
            console.error("Service Worker registration failed:", error);
          });
      });
    }
  </script>
  <script>
    // Enable jQuery noConflict mode
    var jq = jQuery.noConflict(true);
    $(document).ready(function () {
      var owl = $('.owl-carousel');
      owl.owlCarousel({
        items: 3,
        loop: true,
        margin: 10,
        autoplay: true,
        autoplayTimeout: 1000,
        autoplayHoverPause: true
      });
      $('.play').on('click', function () {
        owl.trigger('play.owl.autoplay', [1000])
      })
      $('.stop').on('click', function () {
        owl.trigger('stop.owl.autoplay')
      })
    })
  </script>
</head>

<body>
  <main class="container">
    <!-- Header Section start -->
    <header class="py-2 my-2  border-bottom radius_8 bg_white">
      <div class="container-xxl flex-wrap flex-md-nowrap d-flex">
        <!-- Logo -->
        <a href="index.php" class="navbar-brand p-0 me-auto" id="dropdownNavLink" aria-expanded="false">
          <img src="src/images/logo.png" alt="Logo" />
        </a>
        
        <!-- Login session start -->

<?php 
if(isset($_SESSION['id']) && !empty($_SESSION['id'])){
     ?>
      <div class="d-flex align-items-center">
           <button class="search_btn" onclick="openSearchOverlay()"><img src="src/images/search_button.svg" /></button>
          <div class="flex-shrink-0 d-flex dropdown">
            <!--<a href="#" class="d-block link-dark text-decoration-none" id="dropdownUser2" data-bs-toggle="dropdown"-->
            <!--  aria-expanded="false">-->
              <!--<a href="<?php echo BASE_URL; ?>profilePage.php" class="d-block link-dark text-decoration-none dropdown-toggle" id="dropdownUser1" data-bs-toggle="dropdown" aria-expanded="false"><img src="./src/profile_images/<?php echo $rowlogin['profile_image']; ?>" alt="mdo" width="32" height="32" class="rounded-circle" /></a>-->
              
              <a href="<?php echo BASE_URL; ?>profilePage.php"
   class="d-block">
   <img src="./src/profile_images/<?php echo $rowlogin['profile_image']; ?>"
        alt="mdo" width="32" height="32" class="rounded-circle" />
</a>
<span
   class="d-block link-dark text-decoration-none dropdown-toggle p-2 pr-0"
   id="dropdownUser1"
   data-bs-toggle="dropdown"
   aria-expanded="false" ></span>


          <!--     <ul class="dropdown-menu text-small" aria-labelledby="dropdownUser1"> -->
          <!--      <li><a class="dropdown-item" href="./profilePage.php">view profile</a></li>-->
          <!--  <li><hr class="dropdown-divider"></li>-->
          <!--  <li><a class="dropdown-item" href="./createProfile/changepassword.php">change password</a></li>-->
          <!--  <li><hr class="dropdown-divider"></li>-->
          <!--  <li><a class="dropdown-item" href="index.php?logout=true">Log out</a></li>-->
          <!--</ul>-->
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
      <a class="forget-password" data-bs-toggle="modal" 
              data-bs-target="#forgotPassword">Forgot password?</a>
    </div>

    <button class="btn login_btn w-100" type="submit">
      Login
    </button>

    <p class="text-center my-2">- OR -</p>
    <button type="button" class="login-with-google-btn" onclick="location.href='google-login.php'">
      Continue with Google
    </button>
    <p class="text-center my-2">Existing user? <a href="home.php">Sign Up</a></p>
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
 <!-- Login popup end -->
 