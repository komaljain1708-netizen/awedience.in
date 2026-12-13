<?php
include_once('./includes/connect.php');
require_once __DIR__ . '/vendor/autoload.php';
require_once __DIR__ . '/api/tmdb_api.php';
require_once __DIR__ . '/api/detail.php';

// function fetchRecommendations($type)
// {
//     global $dbc;

//     $type = mysqli_real_escape_string($dbc, $type);

//     $data = [];

//     $sql = "SELECT DISTINCT tmdb_id
//             FROM user_favorites
//             WHERE type='$type'
//             AND action='recommend'
//             AND status='active'
//             ORDER BY id DESC
//             LIMIT 30";

//     $result = mysqli_query($dbc, $sql);

//     if ($result) {
//         while ($row = mysqli_fetch_assoc($result)) {
//             $data[] = $row;
//         }
//     }

//     return $data;
// }


function fetchRecommendations($type)
{
    global $dbc;

    $type = mysqli_real_escape_string($dbc, $type);

    $data = [];

    $sql = "SELECT 
                tmdb_id,
                COUNT(DISTINCT user_id) AS recommend_count,
                MAX(id) AS latest_id
            FROM user_favorites
            WHERE type = '$type'
            AND action = 'recommend'
            AND status = 'active'
            GROUP BY tmdb_id
            ORDER BY latest_id DESC
            LIMIT 30";

    $result = mysqli_query($dbc, $sql);

    if ($result) {
        while ($row = mysqli_fetch_assoc($result)) {
            $data[] = $row;
        }
    }

    return $data;
}


$recommendedMovies = fetchRecommendations('movie');
$recommendedSeries = fetchRecommendations('series');
?>
<?php include_once('./includes/header.php'); ?>
<style>



/* Poster Card */
.recommend-poster {
    position: relative;
    width: 100%;
    aspect-ratio: 2 / 3;
    overflow: hidden;
    cursor: pointer;
    border-radius: 7px;
    background: #171717;
}

.recommend-poster img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    display: block;
    transition: transform .3s ease;
}

.recommend-poster:hover img {
    transform: scale(1.04);
}

/* Bottom Gradient Overlay */
.recommend-overlay {
    position: absolute;
    bottom: 0;
    left: 0;
    width: 100%;
    box-sizing: border-box;
    padding: 35px 12px 12px;

    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 8px;

    background: linear-gradient(
        to bottom,
        transparent 0%,
        rgba(0,0,0,0.65) 40%,
        rgba(0,0,0,0.95) 100%
    );
}

/* Recommendation Count */
.recommend-total {
    display: flex;
    align-items: center;
    gap: 7px;
    color: #fff;
    font-size: 17px;
    font-weight: 700;
    line-height: 1.2;
    min-width: 0;
    flex: 1;
}

.recommend-total i {
    font-size: 19px;
    color: #fff;
    flex-shrink: 0;
}

.recommend-total span {
    min-width: 0;
}

.recommend-total small {
    display: block;
    margin-top: 4px;
    font-size: 11px;
    font-weight: 400;
    color: #ddd;
    white-space: nowrap;
}

/* Recommend Button */
.recommend-action {
    flex-shrink: 0;
    background: rgba(255,255,255,0.12);
    border: 1px solid rgba(255,255,255,0.45);
    color: #fff;
    border-radius: 30px;
    padding: 9px 15px;
    font-size: 13px;
    font-weight: 600;
    white-space: nowrap;
    transition: .3s;
}

.recommend-action:hover {
    background: #e50914;
    border-color: #e50914;
    color: #fff;
}

/* Tablet and Mobile */
@media (max-width: 768px) {
    .recommend-overlay {
        padding: 25px 7px 8px;
        gap: 4px;
    }

    .recommend-total {
        font-size: 14px;
        gap: 4px;
    }

    .recommend-total i {
        font-size: 14px;
    }

    .recommend-total small {
        font-size: 9px;
    }

    .recommend-action {
        padding: 7px 9px;
        font-size: 10px;
    }
}

@media (max-width: 480px) {
    .recommend-overlay {
        flex-wrap: wrap;
    }

    .recommend-action {
        padding: 6px 9px;
    }
}

.recommend-tabs .nav-pills {
    gap: 12px;
}

.recommend-tabs .nav-link {
    border-radius: 50px;
    padding: 10px 24px;
    font-size: 15px;
    font-weight: 600;
    color: #fff;
    background: rgba(255,255,255,0.08);
    border: 1px solid rgba(255,255,255,.15);
    transition: .3s;
}

.recommend-tabs .nav-link:hover {
    background: rgba(255,255,255,.15);
    color: #fff;
}

.recommend-tabs .nav-link.active {
    background: #e50914;
    color: #fff;
    border-color: #e50914;
    box-shadow: 0 6px 18px rgba(229,9,20,.35);
}

.create-watchlist-btn {
    background: #fff;
    color: #111;
    border-radius: 50px;
    padding: 10px 22px;
    font-weight: 600;
    transition: .3s;
}

.create-watchlist-btn:hover {
    background: #e50914;
    color: #fff;
}
</style>

<div class="container-xxl position-relative w-93vh mt-5 pt-5" id="WatchHistory">

    <div class="row">
        <div class="col-12 text-white d-flex pb-3">
            <a href="index.php" class="py-2">
                <img src="src/images/back.png" alt="Back">
            </a>

            <h4 class="m-0 mt-2">&nbsp;&nbsp;Community Recommendations</h4>

        </div>
    </div>


<div class="row align-items-center mb-4">

    <div class="col-8">

        <div class="recommend-tabs">

            <ul class="nav nav-pills" id="pills-tab" role="tablist">

                <li class="nav-item me-2" role="presentation">
                    <button class="nav-link active"
                            id="pills-home-tab"
                            data-bs-toggle="pill"
                            data-bs-target="#pills-home"
                            type="button">
                            Movies
                    </button>
                </li>

                <li class="nav-item" role="presentation">
                    <button class="nav-link"
                            id="pills-profile-tab"
                            data-bs-toggle="pill"
                            data-bs-target="#pills-profile"
                            type="button">
                         Series
                    </button>
                </li>

            </ul>

        </div>

    </div>
     <div class="col-4  text-end">

<?php 
if(isset($_SESSION['id']) && !empty($_SESSION['id'])){
     ?>
<?php }else{
?>
            <button type="button" class="btn btn-light button_home" onclick="location.href='createProfile/personalInformation.php'">
          Create watchlist
            </button>
                 <?php }?>

        </div>

</div>



<div class="tab-content mt-3">

    <!-- Movies -->
    <div class="tab-pane fade show active" id="pills-home" role="tabpanel">

        <div class="row">

            <?php foreach ($recommendedMovies as $movie) {

                $movieDetail = detail('movie', $movie['tmdb_id']);

                if (empty($movieDetail['poster_path'])) continue;
            ?>
            
            <!--  <div class="col-4 position-relative p-2"-->
            <!--     onclick="goToMovieDetails('<?php echo (int)$movie['tmdb_id']; ?>')">-->
            
            <!--    <img-->
            <!--        src="https://image.tmdb.org/t/p/w500<?php echo $movieDetail['poster_path']; ?>"-->
            <!--        class="w-100"-->
            <!--        alt="<?php echo htmlspecialchars($movieDetail['title']); ?>"-->
            <!--        data-img="https://image.tmdb.org/t/p/w500<?php echo $movieDetail['poster_path']; ?>" />-->

            <!--</div>-->
            
            
<div class="col-4 p-2">

    <div class="recommend-poster"
         onclick="goToMovieDetails('<?php echo (int)$movie['tmdb_id']; ?>')">

        <img
            src="https://image.tmdb.org/t/p/w500<?php echo htmlspecialchars($movieDetail['poster_path']); ?>"
            class="w-100"
            alt="<?php echo htmlspecialchars($movieDetail['title']); ?>">

        <div class="recommend-overlay">

            <div class="recommend-total">
                <i class="fas fa-users"></i>

                <span>
                    <?php echo number_format((int)$movie['recommend_count']); ?>
                    <small>people recommend</small>
                </span>
            </div>

           

        </div>

    </div>

</div>



            <?php } ?>

        </div>

    </div>

    <!-- Series -->
    <div class="tab-pane fade" id="pills-profile" role="tabpanel">

        <div class="row">

            <?php foreach ($recommendedSeries as $series) {

                $seriesDetail = detail('series', $series['tmdb_id']);

                if (empty($seriesDetail['poster_path'])) continue;
            ?>

                <!--<div class="col-4 p-2"-->
                <!--     onclick="goToSeriesDetails('<?php echo $series['tmdb_id']; ?>')">-->

                <!--    <img src="https://image.tmdb.org/t/p/w500<?php echo $seriesDetail['poster_path']; ?>"-->
                <!--         class="w-100"-->
                <!--         alt="<?php echo htmlspecialchars($seriesDetail['name']); ?>">-->

                <!--</div>-->
                
<div class="col-4 p-2">

    <div class="recommend-poster"
         onclick="goToSeriesDetails('<?php echo (int)$series['tmdb_id']; ?>')">

        <img
            src="https://image.tmdb.org/t/p/w500<?php echo htmlspecialchars($seriesDetail['poster_path']); ?>"
            class="w-100"
            alt="<?php echo htmlspecialchars($seriesDetail['name']); ?>">

        <div class="recommend-overlay">

            <div class="recommend-total">
                <i class="fas fa-users"></i>

                <span>
                    <?php echo number_format((int)$series['recommend_count']); ?>
                    <small>people recommend</small>
                </span>
            </div>

        </div>

    </div>

</div>


            <?php } ?>

        </div>

    </div>

</div>

</div>


<script>

function goToMovieDetails(id) {
   const loader = document.getElementById("pageLoader");
    loader.style.display = "flex";
  window.location.href = "movieDetailPage.php?movie_id=" + id;
  
}

function goToSeriesDetails(id) {
    const loader = document.getElementById("pageLoader");
    loader.style.display = "flex";
  window.location.href = "seriesDetailPage.php?series_id=" + id;
}

</script>


<?php include_once('./includes/footer.php'); ?>

</body>
</html>