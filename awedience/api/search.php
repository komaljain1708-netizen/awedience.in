<?php
include_once('../includes/connect.php');


// function searchByType($searchTerm, $type) {
//     global $dbc;

//     $searchTerm = trim($searchTerm);

//     if (strlen($searchTerm) < 3) {
//         return ["error" => "Search term must be at least 3 characters"];
//     }

//     $searchTermEscaped = mysqli_real_escape_string($dbc, $searchTerm);
//     $likeTerm = "%$searchTermEscaped%";

//     $results = [];

//     switch ($type) {
//         case 'movie':
//             $sql = "SELECT id, title, poster_path, 'movie' AS type
//                     FROM movie_list
//                     WHERE title LIKE '$likeTerm'
//                     ORDER BY title ASC
//                     LIMIT 20";
//             break;

//         case 'series':
//             $sql = "SELECT id, title, poster_path, 'series' AS type
//                     FROM series_list
//                     WHERE title LIKE '$likeTerm'
//                     ORDER BY title ASC
//                     LIMIT 20";
//             break;

//         case 'actor':
//             $sql = "SELECT id, name AS title, profile_path AS poster_path, 'actor' AS type
//                     FROM actors
//                     WHERE name LIKE '$likeTerm'
//                     ORDER BY name ASC
//                     LIMIT 20";
//             break;

//         default:
//             return ["error" => "Invalid type"];
//     }

//     $res = mysqli_query($dbc, $sql);

//     if (!$res) {
//         return ["error" => mysqli_error($dbc)]; 
//     }

//     while ($row = mysqli_fetch_assoc($res)) {
//         $row['poster'] = preparePosterUrl($row['poster_path']);
//         $results[] = $row;
//     }

//     return $results;
// }


// function preparePosterUrl($path) {
//     if (empty($path)) return "";
//     $localPath = "images/" . basename($path); 
//     if (file_exists($localPath)) {
//         return $localPath;
//     } else {
//         return "http://image.tmdb.org/t/p/w500" . $path;
//     }
// }

// // ================== API ==================
// header("Content-Type: application/json; charset=UTF-8");

// $search = $_GET['search'] ?? '';
// $type   = $_GET['type'] ?? '';

// if (empty($search) || empty($type)) {
//     echo json_encode(["error" => "Missing search or type parameter"]);
//     exit;
// }

// $results = searchByType($search, $type);
// echo json_encode($results, JSON_PRETTY_PRINT);

//// Example API call: api/search.php?search=supe&type=movie


if (!isset($_GET['q']) || empty($_GET['q'])) {
    echo json_encode([]);
    exit;
}

$query = urlencode($_GET['q']);
$url = "https://api.themoviedb.org/3/search/movie?query=$query&include_adult=false&language=en-US&page=1";

$ch = curl_init($url);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_HTTPHEADER, [
        "Authorization: Bearer eyJhbGciOiJIUzI1NiJ9.eyJhdWQiOiIwOTRiYmI3MmRkYzllYzFlNGIzMTM4YjMzOGRhOGM5ZiIsIm5iZiI6MTc1NTAyMDQ0OC4xNDgsInN1YiI6IjY4OWI3Y2EwMDAyMmM1Yzc5MzhlYjUzZCIsInNjb3BlcyI6WyJhcGlfcmVhZCJdLCJ2ZXJzaW9uIjoxfQ.2zXzxvSv8rws2xcuMj37vwuI1keQv4jyEHnF10DQg40",
    "accept: application/json"
]);

$response = curl_exec($ch);
curl_close($ch);

$data = json_decode($response, true);

if (isset($data['results'])) {
    echo json_encode($data['results']);
} else {
    echo json_encode([]);
}

?>

