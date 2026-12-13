<?php

// error_reporting(E_ALL);
// ini_set('display_errors', 1);

// ----------------------------------------
// BASIC CURL FUNCTION
// ----------------------------------------
function curlGet($url) {
    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, $url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
    $response = curl_exec($ch);
    curl_close($ch);
    return $response;
}

// ----------------------------------------
// YOUTUBE BTS / MAKING OF SEARCH (NO API KEY)
// ----------------------------------------
function searchYoutubeBTS($movieName) {

    $keywords = [
        "behind the scenes",
        "making of",
        "BTS",
        "shooting",
        "featurette"
    ];

    $results = [];

    foreach ($keywords as $keyword) {

        $query = urlencode($movieName . " " . $keyword);
        $youtubeUrl = "https://www.youtube.com/results?search_query={$query}";

        $html = curlGet($youtubeUrl);

        // Extract video IDs using regex
        if (preg_match_all('/"videoId":"(.*?)"/', $html, $matches)) {

            foreach ($matches[1] as $videoId) {

                $results[] = [
                    "type"      => "BTS / Making Of",
                    "keyword"   => $keyword,
                    "youtube_id"=> $videoId,
                    "url"       => "https://www.youtube.com/watch?v=" . $videoId,
                    "thumbnail" => "https://img.youtube.com/vi/{$videoId}/hqdefault.jpg"
                ];

                if (count($results) >= 10) break; // limit results
            }
        }
    }

    return $results;
}

// ----------------------------------------
// MAIN FUNCTION
// ----------------------------------------
function searchMovieWithVideos($query) {

    $TMDB_API_KEY = "094bbb72ddc9ec1e4b3138b338da8c9f";
    $queryEncoded = urlencode($query);

    // ------------------ SEARCH MOVIE ------------------
    $tmdbUrl = "https://api.themoviedb.org/3/search/movie?api_key={$TMDB_API_KEY}&query={$queryEncoded}";
    $tmdbResponse = json_decode(curlGet($tmdbUrl), true);

    if (empty($tmdbResponse['results'])) {
        return ["status" => "error", "message" => "Movie not found in TMDB."];
    }

    $movie = $tmdbResponse['results'][0];

    $movie_id      = $movie['id'];
    $title         = $movie['title'];
    $overview      = $movie['overview'] ?? "";
    $release_date  = $movie['release_date'] ?? "";
    $poster        = "https://image.tmdb.org/t/p/w500" . $movie['poster_path'];

    // ------------------ GET OFFICIAL TMDB VIDEOS ------------------
    $videoApi = "https://api.themoviedb.org/3/movie/{$movie_id}/videos?api_key={$TMDB_API_KEY}";
    $videoResponse = json_decode(curlGet($videoApi), true);

    $officialVideos = [];

    if (!empty($videoResponse['results'])) {
        foreach ($videoResponse['results'] as $v) {
            if ($v['site'] === "YouTube") {
                $officialVideos[] = [
                    "type"      => $v['type'],
                    "name"      => $v['name'],
                    "youtube_id"=> $v['key'],
                    "url"       => "https://www.youtube.com/watch?v=" . $v['key'],
                    "thumbnail" => "https://img.youtube.com/vi/" . $v['key'] . "/hqdefault.jpg"
                ];
            }
        }
    }

    // ------------------ GET BTS VIDEOS FROM YOUTUBE ------------------
    $btsVideos = searchYoutubeBTS($title);

    // ------------------ FINAL OUTPUT ------------------
    return [
        "status" => "success",
        "movie" => [
            "id"           => $movie_id,
            "title"        => $title,
            "overview"     => $overview,
            "release_date" => $release_date,
            "poster"       => $poster
        ],
        "official_videos" => $officialVideos,
        "bts_videos"      => $btsVideos
    ];
}

// ----------------------------------------
// RUNNING THE API
// ----------------------------------------
// header("Content-Type: application/json");

// $query = $_GET['q'] ?? "";

// if ($query == "") {
//     echo json_encode(["status" => "error", "message" => "Please send q parameter"], JSON_PRETTY_PRINT);
//     exit;
// }

// echo json_encode(searchMovieWithVideos($query), JSON_PRETTY_PRINT);

?>
