<?php
ob_start();
session_start();
include_once('../../includes/connect.php');
include_once('../../api/movie_api.php');
include_once('../../api/series_api.php');
include_once('../../api/detail.php');


// $user_id = $_SESSION['id'];
// if(isset($_GET['action'])){
//     $action = $_GET['action'];

$user_id = $_SESSION['id'] ?? 0;
$action = $_GET['action'] ?? 'watchlist';
$allowedActions = ['watchingnow', 'watchlist', 'recommend'];
if (!in_array($action, $allowedActions, true)) {
    $action = 'watchlist';
}

function selectedTmdbIds($values) {
    $ids = [];
    foreach ((array) $values as $value) {
        $id = filter_var($value, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
        if ($id) $ids[$id] = $id;
    }
    return $ids;
}

function saveSelections($connection, $userId, $action, $type, $selectedIds) {
    $existingStatement = mysqli_prepare($connection, 'SELECT tmdb_id FROM user_favorites WHERE user_id = ? AND action = ? AND type = ?');
    mysqli_stmt_bind_param($existingStatement, 'iss', $userId, $action, $type);
    mysqli_stmt_execute($existingStatement);
    $existingResult = mysqli_stmt_get_result($existingStatement);
    $existingIds = [];
    while ($row = mysqli_fetch_assoc($existingResult)) {
        $existingIds[(int) $row['tmdb_id']] = true;
    }
    mysqli_stmt_close($existingStatement);

    $deleteStatement = mysqli_prepare($connection, 'DELETE FROM user_favorites WHERE user_id = ? AND action = ? AND type = ? AND tmdb_id = ?');
    foreach ($existingIds as $tmdbId => $_) {
        if (!isset($selectedIds[$tmdbId])) {
            mysqli_stmt_bind_param($deleteStatement, 'issi', $userId, $action, $type, $tmdbId);
            mysqli_stmt_execute($deleteStatement);
        }
    }
    mysqli_stmt_close($deleteStatement);

    $insertStatement = mysqli_prepare($connection, 'INSERT INTO user_favorites (user_id, type_id, tmdb_id, type, action, status, create_date) VALUES (?, ?, ?, ?, ?, \'active\', NOW())');
    foreach ($selectedIds as $tmdbId) {
        if (!isset($existingIds[$tmdbId])) {
            mysqli_stmt_bind_param($insertStatement, 'iiiss', $userId, $tmdbId, $tmdbId, $type, $action);
            mysqli_stmt_execute($insertStatement);
        }
    }
    mysqli_stmt_close($insertStatement);
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    unset($_SESSION['signup']['movie']); 
    unset($_SESSION['signup']['series']); 

    if(isset($_SESSION['id']) && !empty($_SESSION['id'])){

        // Movies
        // if (!empty($_POST['movieselect'])) {
        //     $delete = "DELETE FROM `user_favorites` WHERE user_id = '$user_id' AND action = '$action' AND type = 'movie'";
        //     $result = mysqli_query($dbc, $delete);
        //     foreach ($_POST['movieselect'] as $movieselect) {
        //         $_SESSION['signup']['movie'][] = $movieselect;
        //         $movieselect = (int)$movieselect;
        //         $check = mysqli_query($dbc, "SELECT id FROM user_favorites WHERE user_id='$user_id' AND tmdb_id='$movieselect' AND type='movie' AND action='$action'");
        //         if (mysqli_num_rows($check) == 0) {
        //             mysqli_query($dbc, "INSERT INTO user_favorites (user_id,type_id,tmdb_id, type, action) VALUES ('$user_id', '$movieselect','$movieselect', 'movie', '$action')");
        //         }
        //     }
        // }
        
              $movieIds = selectedTmdbIds($_POST['movieselect'] ?? []);
        $seriesIds = selectedTmdbIds($_POST['seriesselect'] ?? []);
        $_SESSION['signup']['movie'] = array_values($movieIds);
        $_SESSION['signup']['series'] = array_values($seriesIds);


        // Series
        // if (!empty($_POST['seriesselect'])) {
        //     foreach ($_POST['seriesselect'] as $seriesselect) {
        //         $_SESSION['signup']['series'][] = $seriesselect;
        //         $seriesselect = (int)$seriesselect;

        //         $check = mysqli_query($dbc, "SELECT id FROM user_favorites WHERE user_id='$user_id' AND tmdb_id='$seriesselect' AND type='series'");
        //         if (mysqli_num_rows($check) == 0) {
        //             mysqli_query($dbc, "INSERT INTO user_favorites (user_id,type_id, tmdb_id, type) VALUES ('$user_id', '$seriesselect','$seriesselect','series')");
        //         }
        //     }
        
                mysqli_begin_transaction($dbc);
        try {
            saveSelections($dbc, (int) $user_id, $action, 'movie', $movieIds);
            saveSelections($dbc, (int) $user_id, $action, 'series', $seriesIds);
            mysqli_commit($dbc);
        } catch (Throwable $exception) {
            mysqli_rollback($dbc);
            error_log('Unable to save edited titles: ' . $exception->getMessage());
            die('Unable to update your list. Please try again.');

        }

        header("Location: ../../profilePage.php");
        exit;
    } else {
        header("Location: ../../index.php");
        exit;
    }
}

// Get user favorites
$movielist = "SELECT * FROM user_favorites WHERE type='movie' AND user_id='$user_id' AND action='$action' ORDER BY id DESC";
$exe1 = mysqli_query($dbc, $movielist);
$exe2 = mysqli_query($dbc, $movielist);

$favoriteIds = [];
while ($row = mysqli_fetch_assoc($exe1)) {
    $favoriteIds[] = $row['tmdb_id'];
}
// print_r($favoriteIds);exit;
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8" />
<meta name="viewport" content="width=device-width, initial-scale=1" />
<title>Welcome to Awedience</title>

<link href="../../src/css/bootstrap.min.css" rel="stylesheet" />
<link href="../../src/css/style.css" rel="stylesheet" />
<link href="../../src/css/searchOverlay.css" rel="stylesheet" />
</head>

<body>
<main class="container">
  <!-- Header -->
  <header class="py-2 my-2 border-bottom radius_8 bg_white">
    <div class="container-xxl flex-wrap flex-md-nowrap d-flex">
      <a href="../../index.php" class="navbar-brand p-0 me-auto">
        <img src="../../src/images/logo.svg" alt="Logo" height="24" />
      </a>

<?php if(isset($_SESSION['id']) && !empty($_SESSION['id'])): ?>
      <div class="d-flex align-items-center">
          <div class="flex-shrink-0 dropdown">
              <a href="../../profilePage.php"><img src="../../src/profile_images/<?php echo $rowlogin['profile_image']; ?>" alt="mdo" width="32" height="32" class="rounded-circle" /></a>
          </div>
      </div>
<?php else: ?>
     <div class="d-flex align-items-center">
          <div class="d-flex">
            <a class="d-block link-dark text-decoration-none py-2 mr-2 logo" data-bs-toggle="modal" 
              data-bs-target="#exampleModal">Login</a>&nbsp;&nbsp;
            <button type="button" class="btn bg_black" onclick="location.href='home.php'">Sign Up</button>
          </div>
     </div>
<?php endif; ?>
    </div>
  </header>

  <!-- Content -->
  <div class="container-xxl position-relative w-93vh mt-5 pt-5" id="WatchingNow">
    <div class="row">
      <div class="col-12 text-white d-flex pb-3">
        <a href="javascript:history.back()" class="p-2">
          <img src="../../src/images/back.png" />
        </a>
        <?php 
        if($action == 'watchingnow'){
            $text = 'Watching Now';
        }elseif($action == 'watchlist'){
            $text = 'Watch List';
        }else{
            $text = 'I recommend';
        }
        ?>
        <h4 class="m-0 mt-2">&nbsp;&nbsp;<?php echo $text; ?></h4>
      </div>

      <form method="post" enctype="multipart/form-data">
        <!-- Search input -->
        <!--<div class="input-group px-0">-->
        <!--    <input class="border-end-0 border rounded-pill" type="text"-->
        <!--           placeholder="Search for movies"-->
        <!--           id="movie-search"-->
        <!--           oninput="searchMovie(this.value)" />-->
        <!--    <span class="input-group-append">-->
        <!--        <button class="btn" type="button" onclick="searchMovie(document.getElementById('movie-search').value)">-->
        <!--            <img src="../../src/images/search.png" alt="search" />-->
        <!--        </button>-->
        <!--    </span>-->
        <!--</div>-->

        <div id="movie-results" class="row mt-3"></div>

        <!-- Tabs -->
        <ul class="nav nav-pills col-5" id="pills-tab" role="tablist">
          <li class="nav-item" role="presentation">
            <button class="nav-link active" id="pills-home-tab"
                    data-bs-toggle="pill" data-bs-target="#pills-home"
                    type="button" role="tab">Movies</button>
          </li>
          <li class="nav-item" role="presentation">
            <button class="nav-link" id="pills-profile-tab"
                    data-bs-toggle="pill" data-bs-target="#pills-profile"
                    type="button" role="tab">Series</button>
          </li>
        </ul>

        <div class="tab-content" id="pills-tabContent">
          <!-- Movies tab -->
          <div class="tab-pane fade show active" id="pills-home" role="tabpanel">
              
                 <div class="row">
                     
                  <?php while ($movie = mysqli_fetch_assoc($exe2)) { 
                     $tmdbId = $movie['tmdb_id']; // only tmdb_id available
                    $type = $movie['type'];
                    $rowmov = detail($type, $tmdbId);
                    $name = $rowmov['name'];
                    $movieimg = $rowmov['poster_path'];
                    $path = "http://image.tmdb.org/t/p/w500/" . $movieimg;
                  ?>
                  
              <div class="col-4 position-relative p-2 position-middle">
                      <input type="checkbox" value ="<?php echo $tmdbId;?>"
                       name="movieselect[]"
                       class="movie-checkbox" checked />
                <input type="hidden" name="moviename[<?php echo $tmdbId; ?>]"
                       value="<?php echo htmlspecialchars($movie['title'], ENT_QUOTES);?>" />
                <img src="<?php echo $path;?>"
                     class="movie-series-img"
                     alt="<?php echo htmlspecialchars($movie['title'], ENT_QUOTES);?>" />
                <span class="movie-selected_overlay">
                  <img src="../../src/images/white_tick.svg"
                       alt="check"
                       class="movie-selected" />
                </span>
              </div>
                  <?php } ?>
                </div>
            
          </div>

          <!-- Series tab -->
        <!-- Series tab -->
<div class="tab-pane fade" id="pills-profile" role="tabpanel">
    <div class="row">

        <?php
        // Load only user's favorite series (same logic as movies)
        $serieslist = "SELECT * FROM user_favorites WHERE type='series' AND user_id='$user_id' AND action='$action' ORDER BY id DESC";
        $exeSeries = mysqli_query($dbc, $serieslist);

        while ($series = mysqli_fetch_assoc($exeSeries)) {

            $tmdbId = $series['tmdb_id']; 
            $type = $series['type']; // always "series"

            // Get full details like movies
            $rowmov = detail($type, $tmdbId);

            $name = $rowmov['name'] ?? $rowmov['title'] ?? "Untitled Series";
            $movieimg = $rowmov['poster_path'];
            $path = "http://image.tmdb.org/t/p/w500/" . $movieimg;
        ?>
        
        <div class="col-4 position-relative p-2 position-middle">
            <input type="checkbox" 
                value="<?php echo $tmdbId; ?>"
                name="seriesselect[]" 
                class="movie-checkbox" 
                checked />

            <input type="hidden" 
                name="seriesname[<?php echo $tmdbId; ?>]"
                value="<?php echo htmlspecialchars($name, ENT_QUOTES); ?>" />

            <img src="<?php echo $path; ?>" 
                class="movie-series-img"
                alt="<?php echo htmlspecialchars($name, ENT_QUOTES); ?>" />

            <span class="movie-selected_overlay">
                <img src="../../src/images/white_tick.svg"
                    alt="check"
                    class="movie-selected" />
            </span>
        </div>

        <?php } ?>
    </div>
</div>

        </div>

        <!-- Next button -->
        <div class="d-grid btn_pos bottom-0 w-100 end-0 p-3">
          <input type="submit" class="btn btn-white w-100 " value="Done">
        </div>
      </form>
    </div>
  </div>
</main>

<script src="../../src/js/bootstrap.min.js"></script>
<script>
// ==================== Checkbox Highlight & Hidden Inputs ====================
function bindCheckboxHighlight() {
  document.querySelectorAll(".movie-checkbox").forEach(function (checkbox) {
    checkbox.onchange = function () {
      const parent = this.closest(".col-4") || this.closest(".col-12");
      if (!parent) return;
      const img = parent.querySelector(".movie-series-img") || parent.querySelector(".movie-thumbnail");
      const overlay = parent.querySelector(".movie-selected_overlay");
      const tick = parent.querySelector(".movie-selected");

      if (this.checked) {
        if(img) img.style.border = "2px solid #fff";
        if(overlay) overlay.style.display = "";
        if(tick) tick.style.display = "";
      } else {
        if(img) img.style.border = "2px solid transparent";
        if(overlay) overlay.style.display = "none";
        if(tick) tick.style.display = "none";
      }

      addHiddenInput(this);
    };
  });
}

function addHiddenInput(checkbox) {
  const form = document.querySelector("form");
  const type = document.querySelector("#pills-home-tab").classList.contains("active") ? "movie" : "series";
  const id = checkbox.value;
  const title = checkbox.closest(".col-4, .col-12").querySelector("img").alt || "Untitled";

  if (checkbox.checked) {
    if (!document.getElementById(type + "-" + id)) {
      let hiddenId = document.createElement("input");
      hiddenId.type = "hidden";
      hiddenId.name = type === "movie" ? "movieselect[]" : "seriesselect[]";
      hiddenId.value = id;
      hiddenId.id = type + "-" + id;
      form.appendChild(hiddenId);

      let hiddenName = document.createElement("input");
      hiddenName.type = "hidden";
      hiddenName.name = type === "movie" ? `moviename[${id}]` : `seriesname[${id}]`;
      hiddenName.value = title;
      hiddenName.id = type + "-name-" + id;
      form.appendChild(hiddenName);
    }
  } else {
    document.getElementById(type + "-" + id)?.remove();
    document.getElementById(type + "-name-" + id)?.remove();
  }
}

// ==================== Search & Render ====================
let searchTimeout;
function searchMovie(query) {
  clearTimeout(searchTimeout);
  if (!query.trim()) {
    // document.getElementById("movie-results").innerHTML = "";
    return;
  }

  searchTimeout = setTimeout(async () => {
    try {
      const res = await fetch(`../../api/search.php?q=${encodeURIComponent(query)}`);
      const movies = await res.json();
      renderMovies(movies);
    } catch {
      document.getElementById("movie-results").innerHTML = "<p>No movies found.</p>";
    }
  }, 400);
}

function renderMovies(movies) {
  let container = document.getElementById("movie-results");
  //container.innerHTML = "";

  if (!movies || movies.length === 0) {
    container.innerHTML = "<p>No movies found.</p>";
    return;
  }

  const favoriteIds = <?php echo json_encode($favoriteIds); ?>;

  movies.forEach(movie => {
    const poster = movie.poster_path ? `https://image.tmdb.org/t/p/w200${movie.poster_path}` : "../../src/images/no-poster.png";
    const id = movie.id;
    const title = movie.title || movie.name || "Untitled";
    const checked = favoriteIds.includes(id) ? "checked" : "";
    const displayStyle = favoriteIds.includes(id) ? "" : "display:none";

    html = `
      <div class="col-4 position-relative p-2 position-middle">
        <input type="checkbox" value="${id}" class="movie-checkbox" ${checked} />
        <input type="hidden" name="moviename[${id}]" value="${title}" />
        <img src="${poster}" class="movie-series-img" alt="${title}" />
        <span class="movie-selected_overlay" style="${displayStyle}">
          <img src="../../src/images/white_tick.svg" class="movie-selected" style="${displayStyle}" />
        </span>
      </div>
    `;
    container.innerHTML += html;
  });

  bindCheckboxHighlight();
}

// Initial bind for Movies tab checkboxes
bindCheckboxHighlight();
</script>
</body>
</html>
