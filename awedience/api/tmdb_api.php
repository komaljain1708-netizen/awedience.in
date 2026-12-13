<?php
$apiKey = '094bbb72ddc9ec1e4b3138b338da8c9f'; 
define('TMDB_API_KEY', '094bbb72ddc9ec1e4b3138b338da8c9f');

// function fetchMovies($endpoint, $limit = 6) {
//     global $apiKey;
//     $url = "https://api.themoviedb.org/3/movie/$endpoint?api_key=$apiKey&language=en-US&page=1";

//     $ch = curl_init($url);
//     curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
//     $res = curl_exec($ch);
//     curl_close($ch);

//     $data = json_decode($res, true);
//     return !empty($data['results']) ? array_slice($data['results'], 0, $limit) : [];
// }

function fetchMovies($endpoint, $limit = 6, $isTrending = false) {
    global $apiKey;

    if ($isTrending) {
        // Example: $endpoint = "day" or "week"
        $url = "https://api.themoviedb.org/3/trending/movie/$endpoint?api_key=$apiKey&language=en-US&page=1";
    } else {
        // Example: $endpoint = "top_rated", "popular", "upcoming"
        $url = "https://api.themoviedb.org/3/movie/$endpoint?api_key=$apiKey&language=en-US&page=1";
    }

    $ch = curl_init($url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    $res = curl_exec($ch);
    curl_close($ch);

    $data = json_decode($res, true);
    return !empty($data['results']) ? array_slice($data['results'], 0, $limit) : [];
}


function getMovieDetails($tmdbId) {
    $url = "https://api.themoviedb.org/3/movie/$tmdbId?api_key=" . TMDB_API_KEY . "&language=en-US&append_to_response=videos";

    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, $url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);

    $response = curl_exec($ch);
    curl_close($ch);

    return json_decode($response, true);
}


function fetchSimilarMovies($movieId, $limit = 6) {
    global $apiKey;

    $url = "https://api.themoviedb.org/3/movie/$movieId/similar?api_key=$apiKey&language=en-US&page=1";

    $ch = curl_init($url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    $res = curl_exec($ch);
    curl_close($ch);

    $data = json_decode($res, true);
    return !empty($data['results']) ? array_slice($data['results'], 0, $limit) : [];
}

function fetchSimilarTv($movieId, $limit = 6) {
    global $apiKey;

    $url = "https://api.themoviedb.org/3/tv/$movieId/similar?api_key=$apiKey&language=en-US&page=1";

    $ch = curl_init($url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    $res = curl_exec($ch);
    curl_close($ch);

    $data = json_decode($res, true);
    return !empty($data['results']) ? array_slice($data['results'], 0, $limit) : [];
}



function getWatchProviders($movieId, $region = null) {
    global $apiKey;
    $url = "https://api.themoviedb.org/3/movie/$movieId/watch/providers?api_key=$apiKey";

    $ch = curl_init($url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    $res = curl_exec($ch);
    curl_close($ch);

    $data = json_decode($res, true);

    // Try region, else fallback to US or any available
    if (!empty($data['results'][$region])) {
        return $data['results'][$region];
    } elseif (!empty($data['results']['US'])) {
        return $data['results']['US'];
    } elseif (!empty($data['results'])) {
        // Return first available region’s data
        return reset($data['results']);
    } else {
        return [];
    }
}

function gettvWatchProviders($movieId, $region = null) {
    global $apiKey;
    $url = "https://api.themoviedb.org/3/tv/$movieId/watch/providers?api_key=$apiKey";

    $ch = curl_init($url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    $res = curl_exec($ch);
    curl_close($ch);

    $data = json_decode($res, true);

    // Try region, else fallback to US or any available
    if (!empty($data['results'][$region])) {
        return $data['results'][$region];
    } elseif (!empty($data['results']['US'])) {
        return $data['results']['US'];
    } elseif (!empty($data['results'])) {
        // Return first available region’s data
        return reset($data['results']);
    } else {
        return [];
    }
}










// ================== API ROUTER ==================
// header("Content-Type: application/json; charset=UTF-8");

// $function = $_GET['function'] ?? '';

// switch ($function) {
//     case 'fetchMovies':
//         $movies = fetchMovies($endpoint, $limit);
//         break;
//     case 'getMovieDetails':
//         $movies = getMovieDetails($tmdbId);
//         break;
//     default:
//         // echo json_encode(["error" => "Invalid function"]);
// }

// // Usage
$details = getMovieDetails($tmdbId);

// // If you want to debug in PHP
// // print_r($details);

// // If you want to return as JSON (for AJAX/frontend)
// header("Content-Type: application/json");
// echo json_encode($details);\\


//person /cast info
function getPersonDetails($personId) {
    global $apiKey;

    // person details + social media + external IDs
    $url = "https://api.themoviedb.org/3/person/$personId?api_key=$apiKey&language=en-US&append_to_response=external_ids,images";

    $ch = curl_init($url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    $res = curl_exec($ch);
    curl_close($ch);

    return json_decode($res, true);
}

function getPersonCombinedCredits($personId) {
    global $apiKey;

    $url = "https://api.themoviedb.org/3/person/$personId/combined_credits?api_key=$apiKey&language=en-US";

    $ch = curl_init($url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    $res = curl_exec($ch);
    curl_close($ch);

    return json_decode($res, true);
}


?>