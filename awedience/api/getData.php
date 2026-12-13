<?php
include_once('../includes/connect.php');

/**
 * Get top movies by popularity with poster URLs
 */
function getTopMoviePosters($limit = 6) {
    global $dbc; 
    $sql = "SELECT title, poster_path, backdrop_path FROM movie_list ORDER BY popularity DESC LIMIT $limit";
    $result = mysqli_query($dbc, $sql);

    $posters = [];
    while ($row = mysqli_fetch_assoc($result)) {
        $posterUrl = preparePosterUrl($row['poster_path']);
        $backdrop_path = preparePosterUrl($row['backdrop_path']);
        $posters[] = [
            "title"  => $row['title'],
            "poster" => $posterUrl,
            "backdrop_path" => $backdrop_path
        ];
    }
    return $posters;
}

function getTopMovieDetails($limit = 6) {
    global $dbc; 
    $sql = "SELECT title, popularity,rating, backdrop_path, genre_names, release_date FROM movie_list ORDER BY popularity DESC LIMIT $limit";
    $result = mysqli_query($dbc, $sql);

    $posters = [];
    while ($row = mysqli_fetch_assoc($result)) {
        $posterUrl = preparePosterUrl($row['poster_path']);
        $backdrop_path = preparePosterUrl($row['backdrop_path']);
        $popularity = $row['popularity'] / 1000 * 100 ;
        $posters[] = [
            "title"  => $row['title'],
            "popularity" => round($popularity) . '%',
            "rating"  => $row['rating'],
            "genre_names" => $row['genre_names'],
            "release_date"  => date('d/m/Y', strtotime($row['release_date'])),
            "backdrop_path" => $backdrop_path
        ];
    }
    return $posters;
}

/**
 * Get latest movies by release date
 */
function getLatestMovies($limit = 6) {
    global $dbc; 
    $sql = "SELECT title, release_date, poster_path FROM movie_list ORDER BY release_date DESC LIMIT $limit";
    $result = mysqli_query($dbc, $sql);

    $movies = [];
    while ($row = mysqli_fetch_assoc($result)) {
        $posterUrl = preparePosterUrl($row['poster_path']);
        $movies[] = [
            "title"        => $row['title'],
            "release_date" => $row['release_date'],
            "poster"       => $posterUrl
        ];
    }
    return $movies;
}

/**
 * Get movies by genre ID
 */
function getMoviesByGenre($genreId) {
    global $dbc;
    $genreId = intval($genreId);

    $sql = "SELECT id, tmdb_id, title, poster_path, popularity, genre_ids 
            FROM movie_list 
            WHERE FIND_IN_SET('$genreId', genre_ids) > 0
            ORDER BY popularity DESC";
    $result = mysqli_query($dbc, $sql);

    $movies = [];
    while ($row = mysqli_fetch_assoc($result)) {
        $posterUrl = preparePosterUrl($row['poster_path']);
        $movies[] = [
            "id"         => $row['id'],
            "tmdb_id"    => $row['tmdb_id'],
            "title"      => $row['title'],
            "poster"     => $posterUrl,
            "popularity" => $row['popularity'],
            "genre_ids"  => $row['genre_ids']
        ];
    }
    return $movies;
}

/**
 * Prepare poster URL: local if exists, else TMDB
 */
function preparePosterUrl($posterPath) {
    if (empty($posterPath)) return "";
    $localPath = "movie_images/" . basename($posterPath);
    if (file_exists($localPath)) {
        return $localPath;
    } else {
        return "http://image.tmdb.org/t/p/w500" . $posterPath;
    }
}

function checkmobilenumber(){
 
}

// ================== API ROUTER ==================
header("Content-Type: application/json; charset=UTF-8");

$function = $_GET['function'] ?? '';

switch ($function) {
    case 'getTopMovies':
        $movies = getTopMoviePosters();
        echo json_encode($movies, JSON_PRETTY_PRINT);
        break;
    case 'MovieinDetails':
        $movies = getTopMovieDetails();
        echo json_encode($movies, JSON_PRETTY_PRINT);
        break;
    case 'getLatestMovies':
        $movies = getLatestMovies();
        echo json_encode($movies, JSON_PRETTY_PRINT);
        break;

    case 'getMoviesByGenre':
        if (isset($_GET['genre_id'])) {
            $movies = getMoviesByGenre($_GET['genre_id']);
            echo json_encode($movies, JSON_PRETTY_PRINT);
        } else {
            echo json_encode(["error" => "Missing genre_id"]);
        }
        break;

    case 'checkmobilenumber':
        
    default:
        echo json_encode(["error" => "Invalid function"]);
}

function getCurrentUrl() {
    // Check HTTPS
    $protocol = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off' 
                || $_SERVER['SERVER_PORT'] == 443) ? "https://" : "http://";

    // Host (domain)
    $host = $_SERVER['HTTP_HOST'];

    // Request URI (path + query string)
    $requestUri = $_SERVER['REQUEST_URI'];

    return $protocol . $host . $requestUri;
}
// Example client request: api/getData.php?function=getLatestMovies
// Example client request: api/getData.php?function=getTopMovies
// Example client request: api/getData.php?function=getMoviesByGenre&genre_id=28



function extractMovieIds($content) {
    preg_match_all('/movie_id=(\d+)/', $content, $matches);

    return $matches[1];
}

function getMovieGallery($movieId) {

    $apiKey = "094bbb72ddc9ec1e4b3138b338da8c9f";

    $url = "https://api.themoviedb.org/3/movie/$movieId/images?api_key=$apiKey";

    $response = file_get_contents($url);

    if($response === FALSE){
        return [];
    }

    $data = json_decode($response, true);

    $images = [];

    if (!empty($data['backdrops'])) {

        foreach (array_slice($data['backdrops'], 0, 3) as $img) {

            $images[] = "https://image.tmdb.org/t/p/w780".$img['file_path'];
        }
    }

    return $images;
}

function replaceMovieLinksWithGallery($content) {

    preg_match_all(
        '/https:\/\/awedience\.in\/movieDetailPage\.php\?movie_id=(\d+)/',
        $content,
        $matches
    );

    if (!empty($matches[1])) {

        foreach ($matches[1] as $movieId) {

            $images = getMovieGallery($movieId);

            if(empty($images)){
                continue;
            }

            $galleryHtml = '<div class="movie-gallery">';

            foreach ($images as $img) {

                $galleryHtml .= '
                <img src="'.$img.'"
                     style="
                     width:220px;
                     margin:5px;
                     border-radius:10px;
                     ">
                ';
            }

            $galleryHtml .= '</div>';

            $oldLink =
            "https://awedience.in/movieDetailPage.php?movie_id=".$movieId;

            $content = str_replace(
                $oldLink,
                $galleryHtml.'<br>'.$oldLink,
                $content
            );
        }
    }

    return $content;
}


?>

