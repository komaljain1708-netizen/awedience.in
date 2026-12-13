<?php
ob_start();
session_start();
include_once('../../includes/connect.php');
include_once('../../api/actors_api.php');
include_once('../../api/detail.php');
include_once('../../api/toggle_actor_fav.php');

$user_id = $_SESSION['id'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    unset($_SESSION['signup']['actor']); 
    if(isset($_SESSION['id']) && !empty($_SESSION['id'])){

      if (!empty($_POST['actorselect'])) {
            foreach ($_POST['actorselect'] as $actorselect) {
                $actorselect = (int)$actorselect;

                $check = mysqli_query($dbc, 
                    "SELECT id FROM user_favorites 
                     WHERE user_id='$user_id' AND tmdb_id='$actorselect' AND type='actor'"
                );

                if (mysqli_num_rows($check) == 0) {
                    mysqli_query($dbc, 
                        "INSERT INTO user_favorites (user_id, type_id, tmdb_id, type) 
                         VALUES ('$user_id', '$actorselect', '$actorselect', 'actor')"
                    );
                }
            }
        }

       header("Location: ../../profilePage.php");
        exit;
    } else {
    header("Location: ../../index.php");
        exit;
    }}
    


$querymovie = "SELECT * FROM user_favorites WHERE user_id = $user_id AND type ='actor' AND status = 'active' order by id desc";
$exe1 = mysqli_query($dbc, $querymovie);

$actorlist = "SELECT tmdb_id FROM user_favorites WHERE type='actor' AND user_id='$user_id' ORDER BY id DESC";
$exe2 = mysqli_query($dbc, $actorlist);
$favoriteIds = [];
while ($row = mysqli_fetch_assoc($exe2)) {
    $favoriteIds[] = $row['tmdb_id'];
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Welcome to Awedience</title>

    <link href="../../src/css/bootstrap.min.css" rel="stylesheet" />
    <link href="../../src/css/style.css" rel="stylesheet" />
</head>

<body>
    <main class="container">
        <header class="py-2 my-2 border-bottom radius_8 bg_white">
            <div class="container-xxl flex-wrap flex-md-nowrap d-flex">
                <a href="../../index.php" class="navbar-brand p-0 me-auto">
                    <img src="../../src/images/logo.svg" alt="Logo" height="24" />
                </a>

            </div>
        </header>

<form method="post" enctype="multipart/form-data">
        <div class="container-xxl position-relative w-93vh mt-5 pt-5" id="WatchingNow">
            <div class="row">
                <div class="col-12 text-white d-flex pb-3">
                    <a href="javascript:history.back()" class="pt-2"><img src="../../src/images/back.png" /></a>
                    <h4 class="m-0 mt-2">&nbsp;&nbsp;Favourite Artists</h4>
                </div>

                <!--<div class="input-group px-0">-->
                <!--   <input class="border-end-0 border rounded-pill" type="text" placeholder="Search for artists"-->
                <!--    id="example-search-input" oninput="filterMovies(this.value)" />-->

                <!--    <span class="input-group-append">-->
                <!--        <button class="btn" type="button">-->
                <!--            <img src="../../src/images/search.png" alt="" />-->
                <!--        </button>-->
                <!--    </span>-->
                <!--</div>-->

                <div class="container-fluid" id="favouriteArtists">
                 <div class="row">
                  <?php while ($movie = mysqli_fetch_assoc($exe1)) {
                      $tmdbId = $movie['tmdb_id']; 
                      $rowact = detail('actor', $tmdbId);
                      $movieimg = $rowact['profile_path'];
                      $name = $rowact['name'];
                      $path = ($movieimg) ? "http://image.tmdb.org/t/p/w500/". $movieimg : '../../src/images/default-avatar.jpg';
                  ?>
                    <div class="col-4 position-relative p-2">
                        <div class="position-middle">
                            <input type="checkbox" class="movie-checkbox" name="actorselect[]" checked value="<?php echo $tmdbId ?>" />
                            <img src="<?php echo $path; ?>" class="movie-img w-100 rounded-circle" style="border: 2px solid #fff;" />
                            <span class="artists-selected_overlay rounded-circle">
                                <img src="../../src/images/white_tick.svg" class="movie-selected"/>
                            </span>
                        </div>
                    </div>
                  <?php } ?>
                </div>
                </div>

                <div class="d-grid btn_pos bottom-0 w-100 end-0 p-3">
                    <input type="submit" class="btn btn-white w-100" value="Done">
                </div>

            </div>
        </div>
        </form>
    </main>

<script src="../../src/js/bootstrap.min.js"></script>

<script>
// ADD/REMOVE FROM DB
function toggleFav(id, isChecked) {
    let form = new FormData();
    form.append("actor_id", id);
    form.append("action", isChecked ? "add" : "remove");

    fetch("../../api/toggle_actor_fav.php", {
        method: "POST",
        body: form
    });
}

// For loaded items
document.querySelectorAll('.movie-checkbox').forEach(cb => {
    cb.addEventListener('change', function() {
        const parent = this.closest('.col-4');
        const img = parent.querySelector('.movie-img');
        const overlay = parent.querySelector('.artists-selected_overlay');
        const tick = parent.querySelector('.movie-selected');

        if (this.checked) {
            img.style.border = '2px solid #fff';
            overlay.style.display = '';
            tick.style.display = '';
        } else {
            img.style.border = '2px solid transparent';
            overlay.style.display = 'none';
            tick.style.display = 'none';
        }

        toggleFav(this.value, this.checked);
    });
});

// Search
async function filterMovies(keyword) {
    keyword = keyword.trim();
    const container = document.getElementById("favouriteArtists");

    try {
        const res = await fetch(`../../api/search_actor.php?query=${encodeURIComponent(keyword)}`);
        const data = await res.json();
        const favorites = <?php echo json_encode($favoriteIds); ?>;

        container.innerHTML = "<div class='row'>";

        data.results.forEach(actor => {
            const img = actor.profile_path
                ? `https://image.tmdb.org/t/p/w500${actor.profile_path}`
                : "../../src/images/default-avatar.jpg";

            const checked = favorites.includes(actor.id) ? "checked" : "";
            const border = favorites.includes(actor.id) ? "#fff" : "transparent";
            const tickDisplay = favorites.includes(actor.id) ? "" : "none";

            container.innerHTML += `
            <div class="col-4 position-relative p-2">
                <div class="position-middle">
                    <input type="checkbox" class="movie-checkbox" value="${actor.id}" ${checked} />
                    <img src="${img}" class="movie-img w-100 rounded-circle" style="border:2px solid ${border};" />
                    <span class="artists-selected_overlay rounded-circle" style="display:${tickDisplay};">
                        <img src="../../src/images/white_tick.svg" class="movie-selected" style="display:${tickDisplay};" />
                    </span>
                </div>
            </div>`;
        });

        container.innerHTML += "</div>";

        attachCheckboxEvents();

    } catch (e) {
        console.error(e);
    }
}

function attachCheckboxEvents() {
    document.querySelectorAll('.movie-checkbox').forEach(cb => {
        cb.addEventListener('change', function() {
            const parent = this.closest('.col-4');
            const img = parent.querySelector('.movie-img');
            const overlay = parent.querySelector('.artists-selected_overlay');
            const tick = parent.querySelector('.movie-selected');

            if (this.checked) {
                img.style.border = '2px solid #fff';
                overlay.style.display = '';
                tick.style.display = '';
            } else {
                img.style.border = '2px solid transparent';
                overlay.style.display = 'none';
                tick.style.display = 'none';
            }

            toggleFav(this.value, this.checked);
        });
    });
}
</script>

</body>
</html>
