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

function tmdbRequest($url)
{
    $ch = curl_init($url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    $response = curl_exec($ch);
    curl_close($ch);

    return json_decode($response, true);
}

function getYearScore($currentYear, $candidateYear)
{
    $diff = abs($currentYear - $candidateYear);

    if ($diff <= 3)
        return 3;

    if ($diff <= 5)
        return 2;

    if ($diff <= 8)
        return 1;

    return 0;
}

function getMovieKeywords($movieId)
{
    global $apiKey;

    $url = "https://api.themoviedb.org/3/movie/$movieId/keywords?api_key=$apiKey";

    $data = tmdbRequest($url);

    $keywords = array();

    if(!empty($data['keywords']))
    {
        foreach($data['keywords'] as $k)
        {
            $keywords[] = $k['id'];
        }
    }

    return $keywords;
}

function discoverMoviesByKeywords($keywordIds)
{
    global $apiKey;

    if(empty($keywordIds))
        return array();

    $ids = implode(',', array_slice($keywordIds,0,3));

    $url = "https://api.themoviedb.org/3/discover/movie?api_key=$apiKey&with_keywords=".$ids."&sort_by=popularity.desc&page=1";

    $data = tmdbRequest($url);

    if(!empty($data['results']))
        return $data['results'];

    return array();
}

function fetchBetterSimilarMovies($movieId, $limit = 6)
{
    global $apiKey;

    // Current Movie
    $details = tmdbRequest("https://api.themoviedb.org/3/movie/$movieId?api_key=$apiKey");

    if(empty($details))
        return array();

    $currentYear      = (int)date('Y', strtotime($details['release_date']));
    $currentLanguage  = $details['original_language'];

    // TMDB APIs
    $similar = tmdbRequest("https://api.themoviedb.org/3/movie/$movieId/similar?api_key=$apiKey");
    $recommend = tmdbRequest("https://api.themoviedb.org/3/movie/$movieId/recommendations?api_key=$apiKey");
    $keywordIds = getMovieKeywords($movieId);
    $keywordMovies = discoverMoviesByKeywords($keywordIds);
    $movies = array();

    // Similar Movies
    if(!empty($similar['results']))
    {
        foreach($similar['results'] as $movie)
        {
            $movie['score'] = 25;
            $movies[$movie['id']] = $movie;
        }
    }

    // Recommended Movies
    if(!empty($recommend['results']))
    {
        foreach($recommend['results'] as $movie)
        {
            if(isset($movies[$movie['id']]))
            {
                $movies[$movie['id']]['score'] += 40;
            }
            else
            {
                $movie['score'] = 40;
                $movies[$movie['id']] = $movie;
            }
        }
    }
    
        // Keyword Movies
    if(!empty($keywordMovies))
    {
        foreach($keywordMovies as $movie)
        {
            if($movie['id'] == $movieId)
                continue;

            if(isset($movies[$movie['id']]))
            {
                $movies[$movie['id']]['score'] += 25;
            }
            else
            {
                $movie['score'] = 25;
                $movies[$movie['id']] = $movie;
            }
        }
    }

    // Score Calculation
    foreach($movies as $key => &$movie)
    {
        if(empty($movie['release_date']))
            continue;

        $releaseYear = (int)date('Y', strtotime($movie['release_date']));
        $yearDiff    = abs($currentYear - $releaseYear);

     // Modern movies should not recommend very old movies
        if($currentYear >= 1995 && $releaseYear < 1990)
        {
            $movie['score'] -= 100;
        }

        // Prefer same era
        if($yearDiff <= 5)
        {
            $movie['score'] += 10;
        }
        elseif($yearDiff <= 10)
        {
            $movie['score'] += 5;
        }
        elseif($yearDiff > 20)
        {
            $movie['score'] -= 30;
        }

        // Same language
        if($movie['original_language'] == $currentLanguage)
        {
            $movie['score'] += 20;
        }
        else
        {
            $movie['score'] -= 60;
        }

        // Year bonus / penalty
        if($yearDiff <= 3)
            $movie['score'] += 10;
        elseif($yearDiff <= 8)
            $movie['score'] += 5;
        elseif($yearDiff > 15)
            $movie['score'] -= 40;

        // Don't recommend very old movies for modern films
        if($currentYear >= 1995 && $releaseYear < 1990)
            $movie['score'] -= 60;

        // Rating
        if($movie['vote_average'] >= 8)
            $movie['score'] += 5;
        elseif($movie['vote_average'] >= 7)
            $movie['score'] += 3;

        // Vote Count
        if($movie['vote_count'] >= 5000)
            $movie['score'] += 5;
        elseif($movie['vote_count'] >= 1000)
            $movie['score'] += 3;

        // Popularity
        if(isset($movie['popularity']))
        {
            if($movie['popularity'] >= 50)
                $movie['score'] += 5;
            elseif($movie['popularity'] < 5)
                $movie['score'] -= 15;
        }

        // Remove movies with no poster
        if(empty($movie['poster_path']))
        {
            unset($movies[$key]);
            continue;
        }

        // Remove very low scored movies
        if($movie['score'] < 10)
        {
            unset($movies[$key]);
            continue;
        }
    }

    unset($movie);

    usort($movies, function($a, $b){
        return $b['score'] - $a['score'];
    });

    return array_slice($movies, 0, $limit);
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
