<?php
ob_start();
include_once('./includes/connect.php');
include_once('./api/detail.php');
session_start();

if((isset($_SESSION['id']) && !empty($_SESSION['id'])) || (isset($_GET['id']) && !empty($_GET['id']))){
    
    $id = (!empty($_SESSION['id'])) ? $_SESSION['id'] : $_GET['id'];
      
$querymovie = "SELECT * FROM user_favorites WHERE user_id = $id AND type!='actor' AND status = 'active' AND action ='watchingnow' order by id desc";
$exe1 = mysqli_query($dbc, $querymovie);
   // print_r($exe1);exit;

}

include_once('./includes/header.php');

?>
      <div
        class="container-xxl position-relative w-93vh mt-5 pt-5"
        id="WatchingNow"
      >
        <div class="row">
          <div class="col-12 text-white d-flex pb-3">
            <a href="profilePage.php" class="p-2"
              ><img src="src/images/back.png"
            /></a>
            <h4 class="m-0 mt-2">&nbsp;&nbsp;Watching Now</h4>
          </div>
          


<div class="tab-content" id="pills-tabContent">

  <!-- Movies Tab -->
  <div class="tab-pane fade show active" id="pills-home" role="tabpanel">
<div class="row">
  <?php while ($movie = mysqli_fetch_assoc($exe1)) {
      $tmdbId = $movie['tmdb_id']; // only tmdb_id available
                    $type = $movie['type'];
                    $rowmov = detail($type, $tmdbId);
                    $name = $rowmov['name'];
                    $movieimg = $rowmov['poster_path'];
                    $path = "http://image.tmdb.org/t/p/w500/" . $movieimg;
  ?>
    <div class="col-4 position-relative p-2" id="movie-<?php echo $tmdbId; ?>">
      <!-- Placeholder until JS loads data -->
        <div class="loading text-center text-white"> <img 
          src="<?php echo $path; ?>" 
          class="movie-series-img rounded w-100 shadow" 
          alt="<?php echo $name; ?>" 
          title="<?php echo $name; ?>" 
          style="cursor:pointer;" 
          onclick="goToMovieDetails('<?php echo $tmdbId; ?>', '<?php echo $type; ?>')"
        /></div>
    </div>
  <?php } ?>
</div>
  </div>

</div>
       
        </div>
      </div>
    </main>

    <!-- Scripts -->
    <script src="src/js/bootstrap.min.js"></script>
<script>
    function goToMovieDetails(id,type) {
        if(type ===  'movie'){
            window.location.href = "movieDetailPage.php?movie_id=" + id;
        }else{
            window.location.href = "seriesDetailPage.php?series_id=" + id;
        }
}
</script>
<?php  include_once('./includes/footer.php'); ?>
  </body>
</html>
