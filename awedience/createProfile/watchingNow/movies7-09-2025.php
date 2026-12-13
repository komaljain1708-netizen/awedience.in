<?php
ob_start();
include_once('../../includes/connect.php');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if(isset($_SESSION['signup']['username'])){
        if (!empty($_POST['movieselect'])) {
            foreach ($_POST['movieselect'] as $movieselect) {
                $_SESSION['signup']['movie'][] = $movieselect;
            }
        }
        if (!empty($_POST['seriesselect'])) {
            foreach ($_POST['seriesselect'] as $seriesselect) {
                $_SESSION['signup']['series'][] = $seriesselect;
            }
        }
        
        header("Location: favouriteArtists.php");
        exit;
    }else{
        
        header("Location: ../personalInformation.php");
        exit;
    }
}

$movielist = "SELECT * FROM movie_list order by id desc";
$exe1 = mysqli_query($dbc, $movielist);
$serieslist = "SELECT * FROM series_list order by id desc";
$exe2 = mysqli_query($dbc, $serieslist);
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
    <link href="../../src/css/searchOverlay.css" rel="stylesheet" />
  </head>

  <body>
    <main class="container">
      <!-- Header Section -->
      <header class="py-2 my-2 border-bottom radius_8 bg_white">
        <div class="container-xxl flex-wrap flex-md-nowrap d-flex">
          <!-- Logo -->
          <a
            href="../../index.php"
            class="navbar-brand p-0 me-auto"
            id="dropdownNavLink"
            aria-expanded="false"
          >
            <img src="../../src/images/logo.png" alt="Logo" height="24" />
          </a>

          <!-- Login and Sign Up Buttons -->
          <div class="d-flex align-items-center">
            <div class="d-flex">
              <a
                href="#"
                class="d-block link-dark text-decoration-none py-2 mr-2"
                data-bs-toggle="modal"
                data-bs-target="#exampleModal"
                >Login</a
              >&nbsp;&nbsp;
              <button type="button" class="btn bg_black">Sign Up</button>
            </div>
          </div>
        </div>
      </header>

      <div
        class="container-xxl position-relative w-93vh mt-5 pt-5"
        id="WatchingNow"
      >
        <div class="row">
          <div class="col-12 text-white d-flex pb-3">
            <a href="javascript:history.back()" class="p-2"
              ><img src="../../src/images/back.png"
            /></a>
            <h4 class="m-0 mt-2">&nbsp;&nbsp;Watching Now</h4>
          </div>
          <form method="post" enctype="multipart/form-data">
          <div class="input-group px-0">
            <input
              class="border-end-0 border rounded-pill"
              type="text"
              placeholder="search"
              id="example-search-input"
              onfocus="this.placeholder='';"
              onblur="this.placeholder='search';"
              readonly
              onclick="openSearchOverlay()"
            />

            <!-- Search Overlay -->
            <div id="searchOverlay">
              <div class="search-overlay">
                <button
                  type="button"
                  class="close"
                  onclick="closeSearchOverlay()"
                >
                  &times;
                </button>
                <h4 class="mb-0">Search</h4>
                <p>Search Start by searching a movie or a series</p>
                <input
                  class="form-control mb-2"
                  type="text"
                  placeholder="Start by searching a movie or a series"
                  id="overlay-search-input"
                  autofocus
                  oninput="filterMovies(this.value)"
                />
              </div>
               <section class="movie-details my-4">
                  <div class="row mx-2">
                    <!-- Movie 1 -->
                    <div class="col-12 d-flex align-items-center mb-3">
                      <img
                        src="../../src/images/movie.jpeg" 
                        class="movie-thumbnail me-3"
                      />
                      <div>
                        <h5 class="text-white mb-1">Gangs of Wasseypur 1</h5>
                        <p class="text-muted mb-0">
                          CBFC: U/A &bull; Action/Sci-Fi &bull; 2012
                        </p>
                      </div>
                    </div>
                    <!-- Movie 2 -->
                    <div class="col-12 d-flex align-items-center mb-3">
                      <img
                        src="../../src/images/movie1.jpg" 
                        class="movie-thumbnail me-3"
                      />
                      <div>
                        <h5 class="text-white mb-1">Gangs of Wasseypur 2</h5>
                        <p class="text-muted mb-0">
                          CBFC: U/A &bull; Action/Sci-Fi &bull; 2012
                        </p>
                      </div>
                    </div>
                  </div>
                </section>
            </div>

            <span class="input-group-append">
              <button class="btn" type="button">
                <img src="../../src/images/search.png" alt="" />
              </button>
            </span>
          </div>

          <!-- search inputs -->

          <ul class="nav nav-pills mb-3 col-5" id="pills-tab" role="tablist">
            <li class="nav-item" role="presentation">
              <button
                class="nav-link active"
                id="pills-home-tab"
                data-bs-toggle="pill"
                data-bs-target="#pills-home"
                type="button"
                role="tab"
                aria-controls="pills-home"
                aria-selected="true"
              >
                Movies
              </button>
            </li>
            <li class="nav-item" role="presentation">
              <button
                class="nav-link"
                id="pills-profile-tab"
                data-bs-toggle="pill"
                data-bs-target="#pills-profile"
                type="button"
                role="tab"
                aria-controls="pills-profile"
                aria-selected="false"
              >
                Series
              </button>
            </li>
          </ul>
          <div class="tab-content" id="pills-tabContent">
            <div
              class="tab-pane fade show active"
              id="pills-home"
              role="tabpanel"
              aria-labelledby="pills-home-tab"
            >
              <div class="row">
                  <?php 
                    $res = mysqli_num_rows($exe1);
                    while ($row1 = mysqli_fetch_array($exe1)) {
                        $movieimg = $row1['poster_path'];
                        $path = "../../src/movie_images/" . $movieimg;
                        if(!file_exists($path)){
                            $path = "http://image.tmdb.org/t/p/w500/" . $movieimg;
                        }
                        $id = $row1['id'];
                        ?>
                        <div class="col-4 position-relative p-2">
                  <input type="checkbox" value ="<?php echo $id;?>" name="movieselect[]" class="movie-checkbox" />
                  <input type="hidden" name="moviename" value="<?php echo $row1['title'];?>" />
                  <img
                    src="<?php echo $path;?>"
                    class="movie-img w-100" 
                  />
                  <span class="movie-selected_overlay" style="display: none">
                    <img
                      src="../../src/images/white_tick.svg"
                      alt="check"
                      class="movie-selected"
                      style="display: none"
                    />
                  </span>
                </div>
                        <?php
                    }
                  ?>
                <!-- section start for looping -->
                
                <!-- section End for looping -->
              </div>
            </div>
            <div
              class="tab-pane fade"
              id="pills-profile"
              role="tabpanel"
              aria-labelledby="pills-profile-tab"
            >
              <div class="row">
                  <?php 
                    $res = mysqli_num_rows($exe2);
                    while ($row1 = mysqli_fetch_array($exe2)) {
                        $movieimg = $row1['poster_path'];
                        $path = "../../src/series_images/" . $movieimg;
                        if(!file_exists($path)){
                            $path = "http://image.tmdb.org/t/p/w500/" . $movieimg;
                        }
                        $id = $row1['id'];
                        ?>
                        <div class="col-4 position-relative p-2">
                  <input type="checkbox" value ="<?php echo $id;?>" name="seriesselect[]" class="movie-checkbox" />
                  <input type="hidden" name="seriesname"  value="<?php echo $row1['title'];?>" />
                  <img
                    src="<?php echo $path;?>"
                    class="movie-img w-100"
                  />
                  <span class="movie-selected_overlay" style="display: none">
                    <img
                      src="../../src/images/white_tick.svg"
                      alt="check"
                      class="movie-selected"
                      style="display: none"
                    />
                  </span>
                </div>
                        <?php
                    }
                  ?>
                
              </div>
            </div>
          </div>

          <!-- tab end -->
          <div class="d-grid btn_pos bottom-0 w-100 end-0 p-3">
               <input type="submit" class="btn btn-white w-100 next_btn" value="Next">
            <!--<button-->
            <!--  class="btn btn-white"-->
            <!--  type="button"-->
            <!--  onclick="location.href='favouriteArtists.php'"-->
            <!-->-->
            <!--  <div class="d-flex justify-content-between">-->
            <!--    <span class="text-left">Next</span>-->
            <!--    <span class="text-right"-->
            <!--      ><img src="../../src/images/back_Icon.svg"-->
            <!--    /></span>-->
            <!--  </div>-->
            <!--</button>-->
          </div>
          </form>
        </div>
      </div>
    </main>
    <script src="../../src/js/bootstrap.min.js"></script>
    <script>
      document.querySelectorAll(".movie-checkbox").forEach(function (checkbox) {
        checkbox.addEventListener("change", function () {
            
          const parent = this.closest(".col-4");
          const img = parent.querySelector(".movie-img");
          const movie_overlay = parent.querySelector(".movie-selected_overlay");
          const tick = parent.querySelector(".movie-selected");
          if (this.checked) {
            //   alert(this.value);
            img.style.border = "2px solid #fff";
            tick.style.display = "";
            movie_overlay.style.display = "";
          } else {
            img.style.border = "2px solid transparent";
            tick.style.display = "none";
            movie_overlay.style.display = "none";
          }
        });
      });
      var firstTabEl = document.querySelector("#myTab li:last-child a");
      var firstTab = new bootstrap.Tab(firstTabEl);

      firstTab.show();

      function filterMovies(keyword) {
        keyword = keyword.toLowerCase();
        document
          .querySelectorAll(".tab-pane.active .col-4")
          .forEach(function (col) {
            const img = col.querySelector("img");
            const alt = img && img.alt ? img.alt.toLowerCase() : "";
            const src = img && img.src ? img.src.toLowerCase() : "";
            if (alt.includes(keyword) || src.includes(keyword)) {
              col.style.display = "";
            } else {
              col.style.display = "none";
            }
          });
      }

      function openSearchOverlay() {
        document.getElementById("searchOverlay").style.display = "block";
        setTimeout(function () {
          document.getElementById("overlay-search-input").focus();
        }, 100);
      }
      function closeSearchOverlay() {
        document.getElementById("searchOverlay").style.display = "none";
        filterMovies(""); // Reset filter if needed
      }
    </script>
  </body>
</html>
