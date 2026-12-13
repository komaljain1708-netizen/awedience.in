<?php
ob_start();
include_once('../../includes/connect.php');
include_once('../../api/actors_api.php');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    unset($_SESSION['signup']['actor']); 
    if(isset($_SESSION['signup']['username'])){
        if (!empty($_POST['actorselect'])) {
            foreach ($_POST['actorselect'] as $actorelect) {
                $_SESSION['signup']['actor'][] = $actorelect;
            }
        }
        header("Location: ./createprofile.php");
        exit;
    }else{
        
        header("Location: ./movies.php");
        exit;
    }
}

// $actorlist = "SELECT * FROM actors order by id desc";
// $exe1 = mysqli_query($dbc, $actorlist);
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <!-- Meta Information -->
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Welcome to Awedience</title>

    <!-- Stylesheets -->
    <link href="../../src/css/bootstrap.min.css" rel="stylesheet" />
    <link href="../../src/css/style.css" rel="stylesheet" />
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
    <!-- Google Tag Manager (noscript) -->
<noscript>
  <iframe
    src="https://www.googletagmanager.com/ns.html?id=GTM-NTDX5N22"
    height="0"
    width="0"
    style="display:none;visibility:hidden">
  </iframe>
</noscript>
    <main class="container">
        <!-- Header Section -->
        <header class="py-2 my-2 border-bottom radius_8 bg_white">
            <div class="container-xxl flex-wrap flex-md-nowrap d-flex">
                <!-- Logo -->
                <a href="../../index.php" class="navbar-brand p-0 me-auto" id="dropdownNavLink" aria-expanded="false">
                    <img src="../../src/images/logo.svg" alt="Logo" height="24" />
                </a>

                <!-- Login and Sign Up Buttons -->
                <div class="d-flex align-items-center">
          <!--<div class="flex-shrink-0 dropdown">-->
          <!--  <a href="#" class="d-block link-dark text-decoration-none" id="dropdownUser2" data-bs-toggle="dropdown"-->
          <!--    aria-expanded="false">-->
          <!--    <img src="../../src/images/profile_pic.png" alt="mdo" width="32" height="32" class="rounded-circle" />-->
          <!--  </a>-->
          <!--</div>-->
        </div>
            </div>
        </header>

<form method="post" enctype="multipart/form-data">
        <div class="container-xxl position-relative w-93vh mt-5 pt-5" id="WatchingNow">
            <div class="row">
                <div class="col-12 text-white d-flex pb-3">
                    <a href="javascript:history.back()" class="py-1"><img src="../../src/images/back.png" /></a>
                    <h4 class="m-0 mt-2">&nbsp;&nbsp;Favourite Artists</h4>
                </div>
                <div class="input-group px-0">
                    <input class="border-end-0 border rounded-pill" type="text" placeholder="Search for artists"
                        id="example-search-input" onfocus="this.placeholder='';" onblur="this.placeholder='search';"
                        oninput="filterMovies(this.value)" />

                    <span class="input-group-append">
                        <button class="btn" type="button">
                            <img src="../../src/images/search.png" alt="" />
                        </button>
                    </span>
                </div>

                <!-- search inputs -->
                <div class="container-fluid" id="favouriteArtists">
                    <div class="row">
                        <div class="col-8 select_minimum_artists">Select minimum 3 artists</div>
                        <div class="col-4 selected_artists">9 selected</div>
                    </div>
                    <div class="row">
                        <?php 
                    foreach ($allactor as $row1) { 
                        $movieimg = $row1['profile_path'];
                        $arr = explode("/", $movieimg);
                        $lastValue = end($arr);
                        // $path = "../../src/actors_images/" . $lastValue;
                        // if(!file_exists($path)){
                        $path = "http://image.tmdb.org/t/p/w500/" . $movieimg;
                        // }
                        $id = $row1['id'];
                        ?>
                        <!-- satrt -->
                        
                        <div class="col-4 position-relative p-2">
                            <div class="position-middle">
                            <input type="checkbox" class="movie-checkbox" name="actorselect[]" value="<?php echo $id ?>" />
                            <img src="<?php echo $path; ?>" class="movie-img w-100 rounded-circle" />
                            <span class="artists-selected_overlay rounded-circle" style="display:none;">
                                <img src="../../src/images/white_tick.svg" alt="check" class="movie-selected"
                                    style="display:none;" />
                            </span>
                            </div>
                            <p><?php echo $row1['name']; ?></p>
                        </div>
                        <!-- end -->
                        <?php 
                    } ?>
                    </div>
                </div>

                <!-- tab end -->
                <div class="d-grid btn_pos bottom-0 w-100 end-0 p-3">
                    
                    <input type="submit" onclick="return validateForm()" class="btn btn-white w-100 next_btn" value="Next">
                    <!--<button class="btn btn-white" type="button" onclick="location.href='../../profilePage.php'">-->
                    <!--    <div class="d-flex justify-content-between">-->
                    <!--        <span class="text-left">Next</span>-->
                    <!--        <span class="text-right"><img src="../../src/images/back_Icon.svg" /></span>-->
                    <!--    </div>-->
                    <!--</button>-->
                </div>
                
            </div>
        </div>
        </form>
    </main>
    <script src="../../src/js/bootstrap.min.js"></script>
    <script>
  document.querySelectorAll('.movie-checkbox').forEach(function(checkbox) {
      checkbox.addEventListener('change', function() {
        const parent = this.closest('.col-4');
        const img = parent.querySelector('.movie-img');
        const movie_overlay = parent.querySelector('.artists-selected_overlay');
        const tick = parent.querySelector('.movie-selected');
        if (this.checked) {
          img.style.border = '2px solid #fff';
          tick.style.display = '';
          movie_overlay.style.display = '';
        } else {
          img.style.border = '2px solid transparent';
          tick.style.display = 'none';
          movie_overlay.style.display = 'none';
        }
      });
    });

        function filterMovies(keyword) {
            keyword = keyword.toLowerCase();
            document
                .querySelectorAll("#favouriteArtists .col-4")
                .forEach(function (col) {
                    const img = col.querySelector("img");
                    const p = col.querySelector("p");
                    const alt = img && img.alt ? img.alt.toLowerCase() : "";
                    const src = img && img.src ? img.src.toLowerCase() : "";
                    const pname = p && p.textContent ? p.textContent.toLowerCase() : "";
                    if (
                        alt.includes(keyword) ||
                        src.includes(keyword) ||
                        pname.includes(keyword)
                    ) {
                        col.style.display = "";
                    } else {
                        col.style.display = "none";
                    }
                });
        }
        
        function validateForm() {
        let checkboxes = document.querySelectorAll('input[name="actorselect[]"]:checked');
        if (checkboxes.length < 3) {
          alert("Please select at least 3 options.");
          return false; // prevent form submit
        }
        let next = goNext();
        if(next === 1){
            return false;
        }else{
            return true;
        }
         // allow form submit
      }
    </script>
</body>

</html>