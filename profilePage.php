<?php
include_once('./includes/connect.php');
include_once('./api/detail.php');
// include_once('../../api/series_api.php');
// session_start();
    $user_id = (!empty($_GET['user_id'])) ? $_GET['user_id'] : $_SESSION['id'];


if((isset($_SESSION['id']) && !empty($_SESSION['id'])) || (isset($_GET['user_id']) && !empty($_GET['user_id']))){
    $query = "SELECT * FROM signup WHERE id = $user_id LIMIT 1";
        $result = mysqli_query($dbc, $query);
        if (!$result) {
            die("Query Error: " . mysqli_error($dbc));
        }
        if (mysqli_num_rows($result) > 0) {
            // Fetch user row
            $row = mysqli_fetch_assoc($result);
        }       
        $queryactor = "SELECT * FROM user_favorites WHERE user_id = $user_id AND type='actor' AND status = 'active' order by id desc";
        $resultactor = mysqli_query($dbc, $queryactor);
        
        $querymovie = "SELECT * FROM user_favorites WHERE user_id = $user_id AND type IN ('movie','series') AND status = 'active' AND action ='watchingnow' order by id desc";
        $resultmovie = mysqli_query($dbc, $querymovie);
        
        $querywatchlist = "SELECT * FROM user_favorites WHERE user_id = $user_id AND type IN ('movie','series') AND status = 'active' AND action ='watchlist' order by id desc";
        $resultwatchlist = mysqli_query($dbc, $querywatchlist);
        
        $queryrecommend = "SELECT * FROM user_favorites WHERE user_id = $user_id AND type IN ('movie','series') AND status = 'active' AND action ='recommend' order by id desc";
        $resultrecommend = mysqli_query($dbc, $queryrecommend);
        
        $querypinged = "SELECT blog.*, blog_saves.user_id, blog_saves.blog_id FROM blog_saves INNER JOIN blog ON blog_saves.blog_id = blog.id WHERE blog_saves.user_id = $user_id order by blog_saves.id desc";
        $resultpinged = mysqli_query($dbc, $querypinged);
        
        // $queryseries = "SELECT * FROM user_favorites WHERE user_id = $id AND type='series' AND status = 'active' order by id desc";
        // $resultseries = mysqli_query($dbc, $queryseries);
        
//Whatspp
$protocol = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off' 
            || $_SERVER['SERVER_PORT'] == 443) ? "https://" : "http://";
// Host (domain)
$host = $_SERVER['HTTP_HOST'];
// Request URI (path + query string)
$requestUri = $_SERVER['REQUEST_URI'];
$encrypted_user_id = base64_encode($user_id);

 $url =  $protocol . $host . $requestUri . '?user_id=' . $user_id;
$whatsappURL = "https://wa.me/?text=" . urlencode($url);

}else{
    header("Location: ./index.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $id = $_SESSION['id'];
    if(!empty($_FILES['profilePic']["name"]) && isset($_FILES['profilePic']["name"])){
         $profileName = basename($_FILES['profilePic']["name"]);
         $profiledir = './src/profile_images/';
         if (!is_dir($profiledir)) {
            mkdir($profiledir, 0777, true);
        }
        $profile = $_FILES['profilePic']['profileimg'];
         $profilePath = $profiledir . $profileName;
             // Upload Profile
        if (!move_uploaded_file($_FILES['profilePic']["tmp_name"], $profilePath)) {
            echo "Profile uploadion fail";
        } 
        $sqlprofile = "UPDATE `signup` SET profile_image='$profileName' where id =$id";
         mysqli_query($dbc, $sqlprofile);
        
    }
   
   else if(!empty($_FILES['coverPic']["name"]) && isset($_FILES['coverPic']["name"])){
        $coverName = basename($_FILES['coverPic']["name"]);
        $coverdir = './src/cover_images/';
        if (!is_dir($coverdir)) {
            mkdir($coverdir, 0777, true);
        }
        $cover = $_FILES['coverPic']['coverimg'];
        $coverPath = $coverdir . $coverName;
        // Upload Cover
        if (!move_uploaded_file($_FILES['coverPic']["tmp_name"], $coverPath)) {
            echo "Profile uploadion fail";
        } 
         $sqlcover = "UPDATE `signup` SET cover_image='$coverName' where id =$id";
          mysqli_query($dbc, $sqlcover);
   }
     echo "<meta http-equiv='refresh' content='0'>";
}

function getBlogImageUrl($blogImage) {
    $default = 'src/images/blog-img.jpg';
    if (empty($blogImage)) {
        return $default;
    }

    if (preg_match('/<img[^>]+src=["\']([^"\']+)["\']/i', $blogImage, $match)) {
        return $match[1];
    }

    $blogImage = trim(strip_tags($blogImage));
    if (stripos($blogImage, 'http://') === 0 || stripos($blogImage, 'https://') === 0 || strpos($blogImage, '/') === 0) {
        return $blogImage;
    }

    $localPath = 'Adminto/src/src/uploads/blog/' . $blogImage;
    if (file_exists(__DIR__ . '/' . $localPath)) {
        return $localPath;
    }

    $localPath2 = 'src/uploads/' . $blogImage;
    if (file_exists(__DIR__ . '/' . $localPath2)) {
        return $localPath2;
    }

    return $default;
}

?>
  <?php  include_once('./includes/header.php');?>

    <div class="container-xxl position-relative w-93vh mt-5 pt-5">
      <div class="row">
        <section class="p-2 position-relative clearfix">
         <div class="curved-edge-image">
             
              <?php
            // $img1 = $row['cover_image'];
            // if(isFullPath($img1)){
            //     $img = $img1;
            // }else{
            //   $img = './src/cover_images/' . $img1;
            // }
              ?>
            
            <?php
            if (!empty($row['cover_image'])) {
            
                $img1 = $row['cover_image'];
            
                if (isFullPath($img1)) {
                    $img = $img1;
                } else {
                    $img = './src/cover_images/' . $img1;
                }
                ?>
                <!-- SHOW IMAGE -->

            <?php } else { ?>
                
                <div class="white_rectangle">Search for any movie or series from the top bar and set an image from it’s gallery as your cover image.</div>
            
            <?php } ?>
            
            <img src="<?php echo $img; ?>" alt="" class="w-100" />
            <div id="preview-coverPic"></div>
            <?php if(isset($_SESSION['id']) && $_SESSION['id'] != '') {?>
            <form id="mycoversubmit" method="POST" enctype="multipart/form-data">
             <!--<button class="edit-btn position-absolute">-->
             <!--     <img src="src/images/MdEdit.png" alt="Edit" class="position-absolute"/>-->
             <!--      <input class="form-control" type="file" name="coverPic"  id="coverPic" accept="image/*" />-->
             <!--   </button>-->
                </form>
                <?php } ?>
          </div>
          <div id="profilePic">
              <?php
            $imgprofile = $row['profile_image'];
            if(isFullPath($imgprofile)){
                $img2 = $imgprofile;
            }else{
              $img2 = './src/profile_images/' . $imgprofile;
            }
             ?>
            <img src="<?php echo $img2; ?>" alt="" class="w-100 border" />
            <div id="preview" class="w-100"></div>
             <?php if(isset($_SESSION['id']) && $_SESSION['id'] != '' && !isset($_GET['user_id']) && empty($_GET['user_id'])) {?>
             <form id="myprofilesubmit" method="POST" enctype="multipart/form-data">
            <button class="edit-btn position-absolute">
                  <img src="src/images/MdEdit.png" alt="Edit" />
                  <input class="form-control" type="file" name="profilePic" accept="image/*"
                onchange="previewImage(event)" />
                
                </button>
                </form>
                <?php } ?>
                <div>
                
                <!--<img src="../src/images/cover-pic.jpg" alt="" class="w-100" />-->
              </div>
          </div>


        </section>
        <section class="color_white profileDetail">
          <h2><?php echo $row['username']; ?></h2>
          <p>
            <?php echo $row['bio']; ?>
          </p>
        </section>
        <section class="py-3">
            <?php if(isset($_SESSION['id']) && $_SESSION['id'] != '' && !isset($_GET['user_id']) && $_GET['user_id'] == '') {?>
          <button class="btn btn-light border_radius_20 px-3" onclick="window.location.href='createProfile/editPersonalInformation.php'">Edit</button>
          <?php } ?>
          <?php if(!isset($_GET['user_id']) && $_GET['user_id'] == '') {?>
          <button type="button" onclick="shareOnWhatsApp('<?php echo $url . '&name=' . urlencode($row['first_name'].$row['last_name']); ?>')" class="btn btn-light border_radius_20 " > <img src="./src/images/share.svg" alt="Share" /> </button>
          <button type="button" onclick="window.location.href='https://awedience.in/watchHistory.php';" class="btn btn-light border_radius_20" > <img src="./src/images/icon/ticket.svg" alt="ticket" /> </button>
          
         <!--<button onclick="shareOnWhatsApp('<?php echo $url.'&name='.$row['first_name'].'-'.$row['last_name']; ?>')" class="btn btn-light border_radius_20 px-3" target="_blank"><img src="./src/images/share.svg" alt="" /></button>-->
          
 <!--<a href="<?php echo $whatsappURL; ?>" class="btn btn-light border_radius_20 px-3" target="_blank">-->
 <!--             <img src="./src/images/share.png" alt="" /></a>-->
<!--              <a href="https://www.facebook.com/sharer/sharer.php?u=<?php echo $url; ?>" class="btn p-0 border-0 bg-transparent" target="_blank">Facebook-->
<!--</a>-->
<!--  <a href="https://t.me/share/url?url=<?php echo $url; ?>" target="_blank">Telegram</a><br>-->
<!--<a href="#" onclick="shareOnInstagram()">-->
<!--    <img src="instagram-icon.png" alt="Instagram" width="24">-->
<!--  </a>-->
            <?php } ?>
          <!-- Modal -->
          <!--<div class="modal  fade" id="exampleModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel"-->
          <!--  aria-hidden="true">-->
          <!--  <div class="modal-dialog" role="document">-->
          <!--    <div class="bg_blue mt-4 w-80 p-2 m-auto">-->
          <!--      <section class="p-2  position-relative clearfix">-->
          <!--        <a href="#" class="mb-3">-->
          <!--          <img src="./src/images/logo_white.svg" alt="Logo" />-->
          <!--        </a>-->
          <!--        <div id="modelCoverPic">-->
          <!--          <img src="./src/cover_images/<?php echo $row['cover_image']; ?>" alt="" class="w-100" />-->
          <!--        </div>-->
          <!--        <div id="profilePic">-->
          <!--          <img src="./src/profile_images/<?php echo $row['profile_image']; ?>" alt="" class="w-100" />-->
          <!--        </div>-->
          <!--      </section>-->
          <!--      <section class="profileDetail color_white font14 mx-5">-->
          <!--        <h1><?php echo $row['username']; ?></h1>-->
          <!--            <p>-->
          <!--              <?php echo $row['bio']; ?>-->
          <!--            </p>-->
                 
          <!--      </section>-->
          <!--      <button class="btn btn-light border_radius_20 px-2">View My Awedience Profile</button>-->
          <!--    </div>-->
          <!--  </div>-->
          <!--</div>-->
        </section>
        <section class="py-3">
          <div class="row">
            <div class="col-6">
              <h4 class="color_white py-3">Watching Now</h4>
            </div>
            <div class="col p-0">
              <!--<ul class="nav nav-pills mb-3 justify-content-end" id="watchingNow" role="tablist">-->
              <!--  <li class="nav-item" role="presentation">-->
              <!--    <button class="nav-link active" id="pills-home-tab"-->
              <!--      data-bs-toggle="pill" data-bs-target="#pills-home"-->
              <!--      type="button" role="tab">Movies</button>-->
              <!--  </li>-->
              <!--  <li class="nav-item" role="presentation">-->
              <!--    <button class="nav-link" id="pills-profile-tab"-->
              <!--      data-bs-toggle="pill" data-bs-target="#pills-profile"-->
              <!--      type="button" role="tab">Series</button>-->
              <!--  </li>-->
              <!--</ul>-->
            </div>
             <div class="col p-0 pt-2 d-flex justify-content-end mt-1"><a href="allWatchingNow.php">View All</a></div>
            <?php if(isset($_SESSION['id']) && $_SESSION['id'] != '') {?>
            <div class="col-1">
                  <a href="createProfile/watchingNow/editmovies.php?action=watchingnow">+</a>
            </div>
            <?php } ?>
          </div>


        <div class="tab-content" id="pills-tabContent">
          <!-- Movies tab -->
                  <?php if (mysqli_num_rows($resultmovie) > 0) { ?>

          <div class="tab-pane fade show active" id="pills-home" role="tabpanel">

          <div class="swiper mySwiper">
            <div class="swiper-wrapper">
                <?php 
                while ($rowmovie = mysqli_fetch_assoc($resultmovie)){
                    $movieid = $rowmovie['tmdb_id'];
                    $type = $rowmovie['type'];
                    $rowmov = detail($type, $movieid);
                    $movieimg = $rowmov['poster_path'];
                    $path = "https://image.tmdb.org/t/p/w500/" . $movieimg;
                    ?>
                    <div class="swiper-slide" onclick="goToMovieDetails('<?php echo $movieid; ?>' , '<?php echo $type; ?>')">
                <img src="<?php echo $path; ?>" alt="Movie Poster" style="cursor:pointer;" />
            </div>
             <?php } ?>
            </div>
          </div>
          </div>
          <?php } else { ?>
              <div class="text-center py-5" style="color: #999; font-size: 1.2rem;">
                Add Movies or Series
              </div>
            <?php } ?>
           <!-- Series tab -->
       
              </div>
          </div>
        </section>
       <section class="py-3">
    <div class="row">
        <div class="col-7">
            <h4 class="color_white py-3">Favourite Artists</h4>
        </div>
        <div class="col p-0 pt-2 d-flex justify-content-end mt-1"><a href="viewfavouriteArtists.php">View All</a></div>

        <?php if(isset($_SESSION['id']) && $_SESSION['id'] != '') { ?>
        <div class="col-1"><a href="createProfile/watchingNow/editfavouriteArtists.php">+</a></div>
        <?php } ?>
    </div>

    <?php if (mysqli_num_rows($resultactor) > 0) { ?>
    <div class="swiper mySwiper">
        <div class="swiper-wrapper">

            <?php 
            while ($rowactor = mysqli_fetch_assoc($resultactor)) {
                $actorid = $rowactor['type_id'];
                $rowact = detail('actor', $actorid);
                $movieimg = $rowact['profile_path'];
                $path = "https://image.tmdb.org/t/p/w500/". $movieimg;
            ?>
            
            <div class="swiper-slide">
                <div class="position-middle">
                    <img 
                        src="<?php echo $path; ?>" 
                        class="rounded-circle"
                        style="cursor:pointer;"
                        onclick="window.location.href='castDetail.php?id=<?php echo $rowact['id']; ?>';"
                    />
                </div>
                <p><?php echo $rowact['name']; ?></p>
            </div>

            <?php } ?>

        </div>
    </div>

    <?php } else { ?>
    <div class="text-center py-5" style="color: #999; font-size: 1.2rem;">
        Add your favourite artists 
    </div>
    <?php } ?>
</section>

        <section class="py-3">
          <div class="row">
            <div class="col-7">
              <h4 class="color_white py-3">Watchlist</h4>
            </div>
              <div class="col p-0 pt-2 d-flex justify-content-end mt-1"><a href="allWatchlist.php">View All</a></div>
            <?php if(isset($_SESSION['id']) && $_SESSION['id'] != '') {?>
            <div class="col-1">
                  <a href="createProfile/watchingNow/editmovies.php?action=watchlist">+</a>
            </div>
            <?php } ?>
          </div>


<?php if (mysqli_num_rows($resultwatchlist) > 0) { ?>

      <div class="tab-content" id="pills-tabContent">
          <div class="tab-pane fade show active" id="watchlistMovie" role="tabpanel">
            <div class="swiper mySwiper">
            <div class="swiper-wrapper">
                <?php 
                while ($rowwatchlist = mysqli_fetch_assoc($resultwatchlist)){
                    $movieid = $rowwatchlist['tmdb_id'];
                    $type = $rowwatchlist['type'];
                    $rowmov = detail($type, $movieid);
                    $movieimg = $rowmov['poster_path'];
                    $path = "https://image.tmdb.org/t/p/w500/" . $movieimg;
                    ?>
                    <div class="swiper-slide" onclick="goToMovieDetails('<?php echo $movieid; ?>' , '<?php echo $type; ?>')">
                <img src="<?php echo $path; ?>" alt="Movie Poster" style="cursor:pointer;" />
            </div>
             <?php } ?>
            </div>
            </div>
        </div>
          </div>
          <?php } else { ?>
              <div class="text-center py-5" style="color: #999; font-size: 1.2rem;">
                Add Movies or Series
              </div>
            <?php } ?>
        </section>
        <section class="py-3">
          <div class="row">
            <div class="col-6">
              <h4 class="color_white py-3">I recommend</h4>
            </div>
            <div class="col p-0 pt-2 d-flex justify-content-end mt-1"><a href="allRecommend.php">View All</a></div>
            <?php if(isset($_SESSION['id']) && $_SESSION['id'] != '') { ?>
            <div class="col-1">
                  <a href="createProfile/watchingNow/editmovies.php?action=recommend">+</a>
            </div>
            <?php } ?>
            <!--<div class="col p-0">-->
            <!--  <ul class="nav nav-pills mb-3 justify-content-end" id="irecommend" role="tablist">-->
            <!--    <li class="nav-item" role="presentation">-->
            <!--      <button class="nav-link active font14" id="pills-home-tab" data-bs-toggle="pill"-->
            <!--        data-bs-target="#irecommendMovie" type="button" role="tab" aria-controls="irecommendMovie"-->
            <!--        aria-selected="true">-->
            <!--        Movies-->
            <!--      </button>-->
            <!--    </li>-->
            <!--    <li class="nav-item" role="presentation">-->
            <!--      <button class="nav-link font14" id="pills-profile-tab" data-bs-toggle="pill"-->
            <!--        data-bs-target="#irecommendSeries" type="button" role="tab" aria-controls="irecommendSeries"-->
            <!--        aria-selected="false">-->
            <!--        Series-->
            <!--      </button>-->
            <!--    </li>-->
            <!--  </ul>-->
            <!--</div>-->
            <!--<div class="col-1 my-2">-->
            <!--      <a href="createProfile/watchingNow/movies.php">+</a>-->
            <!--</div>-->
          </div>
          <div class="tab-content" id="pills-tabContent">
          <!-- Movies tab -->
          <?php if (mysqli_num_rows($resultrecommend) > 0) { ?>

          <div class="tab-pane fade show active" id="irecommendMovie" role="tabpanel">
            <div class="swiper mySwiper">
              <div class="swiper-wrapper">
                <?php 
                while ($rowrecommend = mysqli_fetch_assoc($resultrecommend)){
                    $movieid = $rowrecommend['tmdb_id'];
                    $type = $rowrecommend['type'];
                    $rowmov = detail($type, $movieid);
                    $movieimg = $rowmov['poster_path'];
                    $path = "https://image.tmdb.org/t/p/w500/" . $movieimg;
                    ?>
                    <div class="swiper-slide" onclick="goToMovieDetails('<?php echo $movieid; ?>' , '<?php echo $type; ?>')">
                <img src="<?php echo $path; ?>" alt="Movie Poster" style="cursor:pointer;" />
            </div>
             <?php } ?>
            </div>
            </div>
          </div>
          
           <?php } else { ?>
              <div class="text-center py-5" style="color: #999; font-size: 1.2rem;">
              Add Movies or Series
            <?php } ?>
            
           <!-- Series tab -->
          <div class="tab-pane fade" id="irecommendSeries" role="tabpanel">
              <div class="swiper mySwiper">
                  <div class="swiper-wrapper">
                      <?php 
                      $queryrating = "SELECT * FROM series_list order by rating desc limit 6";
                      $resultrating = mysqli_query($dbc, $queryrating);
                      while ($rowrating = mysqli_fetch_assoc($resultrating)){
                      ?>
                      <div class="swiper-slide" onclick="goToMovieDetails('<?php echo $rowrating['tmdb_id']; ?>' , '<?php echo $type; ?>')">
                      <img src="./src/series_images/<?php echo $rowrating['poster_path'];  ?>" />
                    </div>
                      <?php
                      }
                      ?>
                  </div>
          </div>
          </div> 
          </div> 
        </section>
        
        
        <section class="py-3">
          <div class="row">
            <div class="col-6">
              <h4 class="color_white py-3">My Pinned Subtext</h4>
            </div>
            <!--<div class="col p-0 pt-2 d-flex justify-content-end mt-1"><a href="allRecommend.php">View All</a></div>-->
            <?php if(isset($_SESSION['id']) && $_SESSION['id'] != '') { ?>
            <!--<div class="col-1">-->
            <!--      <a href="createProfile/watchingNow/editmovies.php?action=recommend">+</a>-->
            <!--</div>-->
            <?php } ?>
            
          </div>
          <div class="tab-content" id="pills-tabContent">
          <!-- Movies tab -->
          <?php if (mysqli_num_rows($resultpinged) > 0) { ?>

          <div class="tab-pane fade show active" id="irecommendMovie" role="tabpanel">
            <div class="swiper mySwiper">
              <div class="swiper-wrapper">
                <?php 
                while ($blog = mysqli_fetch_assoc($resultpinged)){
                     $slug = strtolower($blog['short_title']);
                    $slug = preg_replace('/[^a-z0-9]+/i', '-', $slug);
                    $slug = trim($slug, '-');
                    $blog_url = "/subtext/" . $slug . "-" . (int)$blog['id'];
                    
                    ?>
                    <a class="swiper-slide" href="<?php echo $blog_url; ?>">
                        <img src="<?php echo htmlspecialchars(getBlogImageUrl($blog['blog_image'])); ?>"
                             alt="<?php echo htmlspecialchars($blog['short_title']); ?>"
                            />
                    </a>
                
             <?php } ?>
            </div>
            </div>
          </div>
          
           <?php }  ?>

          </div> 
        </section>
        
        
      </div>
    </div>
  </main>
  
  <script src="https://cdn.jsdelivr.net/npm/popper.js@1.12.9/dist/umd/popper.min.js" crossorigin="anonymous"></script>
  <script src="src/js/bootstrap.min.js"></script>
    <script>
      var watchingNow = document.querySelector("#watchingNow li:last-child a");
      var watchingNowTab = new bootstrap.Tab(watchingNow);
      watchingNowTab.show();
      var watchlist = document.querySelector("#watchlist li:last-child a");
      var watchlistTab = new bootstrap.Tab(watchlist);
      watchlistTab.show();
      var irecommend = document.querySelector("#irecommend li:last-child a");
      var irecommendTab = new bootstrap.Tab(irecommend);
      irecommendTab.show();
    </script>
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
       document.getElementById("profilePic").addEventListener("change", function (event) {
        let preview = document.getElementById("preview");
        let file = event.target.files[0];
        let label = document.getElementById("profilePicLabel");

        if (file) {
          let reader = new FileReader();
          reader.onload = function (e) {
            // preview.innerHTML =
            //   "<img src='" + e.target.result + "' alt='Preview'>"
            // label.classList.add("no-border");
            
          };
          reader.readAsDataURL(file);
        } else {
          preview.innerHTML = "No image selected";
          label.classList.remove("no-border");
        }
      });

    // Show image preview for coverPic
    // document.getElementById("coverPic").addEventListener("change", function (event) {
    //     let file = event.target.files[0];
    //     let container = document.getElementById("preview-coverPic");
    //     // let label = document.getElementById("coverPicLabel");
    //     if (file && container) {
    //       let reader = new FileReader();
    //       reader.onload = function (e) {
    //         // container.innerHTML =
    //         //   "<img src='" +
    //         //   e.target.result +
    //         //   "' height='190px' class='w-100' />";
    //         // label.classList.add("no-border");
    //         if (confirm("Are you sure you want to update this item?")) {
    //     // If the user clicks "OK", submit the form
    //   document.getElementById('mycoversubmit').submit();
    // }
            
    //       };
    //       reader.readAsDataURL(file);
    //     } else if (container) {
    //       container.innerHTML = "";
    //     //   label.classList.remove("no-border");
    //     }
    //   });

    function previewImage(event) {
      let reader = new FileReader();
      reader.onload = function () {
        let output = document.getElementById("profilePicLabel");
        output.src = reader.result;
        output.style.display = "block";
      };
      reader.readAsDataURL(event.target.files[0]);
      if (confirm("Are you sure you want to update this item?")) {
        // If the user clicks "OK", submit the form
       document.getElementById('myprofilesubmit').submit();
    } else {
        // If the user clicks "Cancel", do nothing
        alert("Action canceled!");
    }
      
    }
    
    function goToMovieDetails(id,type) {
        const loader = document.getElementById("pageLoader");
        loader.style.display = "flex";
        if(type ===  'movie'){
            window.location.href = "movieDetailPage.php?movie_id=" + id;
        }else{
            window.location.href = "seriesDetailPage.php?series_id=" + id;
        }
}
  </script>
  <script>
function shareOnInstagram() {
  navigator.clipboard.writeText(window.location.href);
  alert("Instagram doesn’t support direct sharing. The link is copied — paste it in Instagram manually!");
}
</script>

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
<script>
document.querySelectorAll("img").forEach(function(img){
  img.addEventListener("contextmenu", function(e){
    e.preventDefault();
  });
  img.setAttribute("draggable","false");
});
</script>

<?php  include_once('./includes/footer.php');?>