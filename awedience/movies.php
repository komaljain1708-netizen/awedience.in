<?php
include_once('./includes/connect.php');
$movielist = "SELECT * FROM movie_list ORDER BY id DESC";
$exe1 = mysqli_query($dbc, $movielist);

// print_r($exe1);exit;
// Fetch series
$serieslist = "SELECT * FROM series_list ORDER BY id DESC";
$exe2 = mysqli_query($dbc, $serieslist);


include_once('./includes/header.php');
?>

<div class="tab-content" id="pills-tabContent">

  <!-- Movies Tab -->
  <div class="tab-pane fade show active" id="pills-home" role="tabpanel">
    <div class="row">
      <?php while ($movie = mysqli_fetch_assoc($exe1)) {
        $poster = $movie['poster_path'];
        $title = htmlspecialchars($movie['title'], ENT_QUOTES);
        $id = $movie['tmdb_id'];


        // Check local path first
        $path = "../../src/movie_images/" . $poster;
        if (!file_exists($path)) {
          $path = "http://image.tmdb.org/t/p/w500/" . $poster;
        }
      ?>
        <div class="col-4 position-relative p-2">
          <img
            src="<?php echo $path; ?>"
            class="movie-series-img"
            alt="<?php echo $title; ?>"
            onclick="goToMovieDetails(<?php echo $id; ?>)"
            style="cursor:pointer;"
          />
        </div>
      <?php } ?>
    </div>
  </div>

  <!-- Series Tab -->
  <div class="tab-pane fade" id="pills-profile" role="tabpanel">
    <div class="row">
      <?php while ($series = mysqli_fetch_assoc($exe2)) {
        // $poster = $series['poster_path'];
        // $title = htmlspecialchars($series['title'], ENT_QUOTES);
        // $id = $series['tmdb_id'];

        // $path = "../../src/series_images/" . $poster;
        // if (!file_exists($path)) {
        //   $path = "http://image.tmdb.org/t/p/w500/" . $poster;
        // }
      ?>
        <div class="col-4 position-relative p-2">
          <img
            src="<?php echo $path; ?>"
            class="rounded w-100"
            alt="<?php echo $title; ?>"
            onclick="goToSeriesDetails(<?php echo $id; ?>)"
            style="cursor:pointer;"
          />
        </div>
      <?php } ?>
    </div>
  </div>
</div>
          <!-- Next Button -->
          <!--<div class="d-grid btn_pos bottom-0 end-0 p-3">-->
          <!--  <button-->
          <!--    class="btn btn-white"-->
          <!--    type="button"-->
          <!--    onclick="location.href='favouriteArtists.html'"-->
          <!--  >-->
          <!--    <div class="d-flex justify-content-between">-->
          <!--      <span class="text-left">Next</span>-->
          <!--      <span class="text-right"-->
          <!--        ><img src="src/images/back_Icon.svg"-->
          <!--      /></span>-->
          <!--    </div>-->
          <!--  </button>-->
          <!--</div>-->
        </div>
      </div>
    </main>

    <!-- Scripts -->
    <script src="src/js/bootstrap.min.js"></script>
    <script>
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

     function goToMovieDetails(id) {
  window.location.href = "movieDetailPage.php?movie_id=" + id;
}

function goToSeriesDetails(id) {
  window.location.href = "seriesDetailPage.php?series_id=" + id;
}



    </script>
    <script>
const TMDB_API_KEY = "094bbb72ddc9ec1e4b3138b338da8c9f"; 
const searchInput = document.getElementById("overlay-search-input");
const searchResults = document.getElementById("searchResults");
let searchTimeout = null;

searchInput.addEventListener("input", () => {
  const query = searchInput.value.trim();
  clearTimeout(searchTimeout);

  if (query.length < 2) {
    searchResults.innerHTML = "";
    return;
  }

  searchTimeout = setTimeout(() => {
    searchTMDB(query);
  }, 500);
});

function searchTMDB(query) {
  searchResults.innerHTML = "<p class='text-center text-white'>Searching...</p>";

  fetch(`https://api.themoviedb.org/3/search/multi?api_key=${TMDB_API_KEY}&language=en-US&query=${encodeURIComponent(query)}`)
    .then(res => res.json())
    .then(data => {
      searchResults.innerHTML = "";

      if (!data.results || data.results.length === 0) {
        searchResults.innerHTML = "<p class='text-center text-muted'>No results found</p>";
        return;
      }

      data.results.forEach(item => {
        if (!item.poster_path) return;

        const id = item.id;
        const title = item.title || item.name;
        const poster = `https://image.tmdb.org/t/p/w200${item.poster_path}`;
        const type = item.media_type;

        const col = document.createElement("div");
        col.className = "col-4 mb-3";
        col.innerHTML = `
          <img src="${poster}" class="img-fluid rounded shadow-sm" alt="${title}" style="cursor:pointer;">
          <small class="d-block text-center text-white mt-1 text-truncate" title="${title}">${title}</small>
        `;

        col.querySelector("img").addEventListener("click", () => {
          if (type === "tv") {
            window.location.href = "seriesDetailPage.php?series_id=" + id;
       } else {
            window.location.href = "movieDetailPage.php?movie_id=" + id;
     }
        });

        searchResults.appendChild(col);
      });
    })
    .catch(() => {
      searchResults.innerHTML = "<p class='text-center text-danger'>Error fetching results</p>";
    });
}
</script>
<?php 
include_once('./includes/footer.php'); ?>
  </body>
</html>
