<?php
include_once('../includes/connect.php');


    
$allMovies = [];

for ($page = 1; $page <= 10; $page++) {  
$curl = curl_init();
//https://api.themoviedb.org/3/discover/movie?api_key=YOUR_API_KEY&with_original_language=hi|kn|ml|ta|te

curl_setopt_array($curl, [

    CURLOPT_URL => "https://api.themoviedb.org/3/discover/movie?include_adult=false&include_video=false&language=en-US&page={$page}sort_by=popularity.desc",
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_ENCODING => "",
    CURLOPT_MAXREDIRS => 40,
    CURLOPT_TIMEOUT => 30,
    CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
    CURLOPT_CUSTOMREQUEST => "GET",
    CURLOPT_HTTPHEADER => [
        "Authorization: Bearer eyJhbGciOiJIUzI1NiJ9.eyJhdWQiOiIwOTRiYmI3MmRkYzllYzFlNGIzMTM4YjMzOGRhOGM5ZiIsIm5iZiI6MTc1NTAyMDQ0OC4xNDgsInN1YiI6IjY4OWI3Y2EwMDAyMmM1Yzc5MzhlYjUzZCIsInNjb3BlcyI6WyJhcGlfcmVhZCJdLCJ2ZXJzaW9uIjoxfQ.2zXzxvSv8rws2xcuMj37vwuI1keQv4jyEHnF10DQg40",
        "accept: application/json"
    ],
]);

$response = curl_exec($curl);
$err = curl_error($curl);

curl_close($curl);

if ($err) {
    echo "cURL Error #:" . $err;
    mysqli_close($dbc);
    exit;
}

 $data = json_decode($response, true);
    if (isset($data['results'])) {
        $allMovies = array_merge($allMovies, $data['results']);
    }
}
// Step 2: Decode JSON
// $data = json_decode($response, true);
// echo "<pre>";print_r($allMovies);exit;


// return $data;
//
    // $imageUrl = "http://image.tmdb.org/t/p/w500/" . $poster_path;
// if (!isset($data['results']) || !is_array($data['results'])) {
//     echo "Invalid API response";
//     mysqli_close($dbc);
//     exit;
// }

// // Step 3: Loop through movies & Insert/Update
// foreach ($data['results'] as $movie) {
//     $tmdb_id          = mysqli_real_escape_string($dbc, $movie['id']);
//     $title            = mysqli_real_escape_string($dbc, $movie['title'] ?? '');
//     $original_title   = mysqli_real_escape_string($dbc, $movie['original_title'] ?? '');
//     $release_date     = mysqli_real_escape_string($dbc, $movie['release_date'] ?? '');
//     $rating           = mysqli_real_escape_string($dbc, $movie['vote_average'] ?? 0);
//     $vote_count       = mysqli_real_escape_string($dbc, $movie['vote_count'] ?? 0);
//     $overview         = mysqli_real_escape_string($dbc, $movie['overview'] ?? '');
//     $poster_path      = mysqli_real_escape_string($dbc, $movie['poster_path'] ?? '');
//     $backdrop_path    = mysqli_real_escape_string($dbc, $movie['backdrop_path'] ?? '');
//     $media_type       = mysqli_real_escape_string($dbc, $movie['media_type'] ?? '');
//     $original_language= mysqli_real_escape_string($dbc, $movie['original_language'] ?? '');
//     $genre_ids        = mysqli_real_escape_string($dbc, implode(',', $movie['genre_ids'] ?? []));
//     $popularity       = mysqli_real_escape_string($dbc, $movie['popularity'] ?? 0);
//     $video            = mysqli_real_escape_string($dbc, $movie['video'] ?? 0);
//     $adult            = mysqli_real_escape_string($dbc, $movie['adult'] ?? 0);
    
    
//     // Fetch genre names from DB
//       $genreIdsArr = $movie['genre_ids'] ?? [];
//     $genre_ids_str = implode(',', array_map('intval', $genreIdsArr)); // IDs as string for DB

//     $genreNamesArr = [];
//     if (!empty($genreIdsArr)) {
//         $idsForSql = implode(',', array_map('intval', $genreIdsArr));
//         $sqlGenre = "SELECT name FROM genres WHERE id IN ($idsForSql)";
//         $result = mysqli_query($dbc, $sqlGenre);

//         if ($result) {
//             while ($row = mysqli_fetch_assoc($result)) {
//                 $genreNamesArr[] = $row['name'];
//             }
//         }
//     }
//     $genre_names_str = implode(', ', $genreNamesArr);

//     // Escape for DB
//     $genre_ids   = mysqli_real_escape_string($dbc, $genre_ids_str);
//     $genre_names = mysqli_real_escape_string($dbc, $genre_names_str);

    
//   $sql = "
//         INSERT INTO movie_list 
//             (tmdb_id, title, original_title, release_date, rating, vote_count, overview, poster_path, backdrop_path, media_type, original_language, genre_ids,genre_names, popularity, video, adult)
//         VALUES 
//             ('$tmdb_id', '$title', '$original_title', '$release_date', '$rating', '$vote_count', '$overview', '$poster_path', '$backdrop_path', '$media_type', '$original_language', '$genre_ids','$genre_names', '$popularity', '$video', '$adult')
//         ON DUPLICATE KEY UPDATE
//             title = VALUES(title),
//             original_title = VALUES(original_title),
//             release_date = VALUES(release_date),
//             rating = VALUES(rating),
//             vote_count = VALUES(vote_count),
//             overview = VALUES(overview),
//             poster_path = VALUES(poster_path),
//             backdrop_path = VALUES(backdrop_path),
//             media_type = VALUES(media_type),
//             original_language = VALUES(original_language),
//             genre_ids = VALUES(genre_ids),
//             genre_names = VALUES(genre_names),
//             popularity = VALUES(popularity),
//             video = VALUES(video),
//             adult = VALUES(adult)
//     ";

//     $host = $_SERVER['SERVER_NAME'];
//   // $targetFolder = "http://" . $host . "/awedience/movie_images/"; 
//     $targetFolder = "../src/movie_images/"; 
    
//     // Ensure the target folder exists and is writable
//     if (!is_dir($targetFolder)) {
//         mkdir($targetFolder, 0777, true); // Create folder with write permissions if it doesn't exist
//     }
    
//     $imageName = basename($imageUrl);
//     $targetPath = $targetFolder . $imageName;
    
//     $imageData = file_get_contents($imageUrl);
    
//     if ($imageData !== false) {
//         if (file_put_contents($targetPath, $imageData)) {
//             echo "Image saved successfully to: " . $targetPath;
//         } else {
//             echo "Failed to save image.". $targetPath;
//         }
//     } else {
//         echo "Failed to retrieve image from URL. Check URL or network connectivity.";
//     }

//     if (!mysqli_query($dbc, $sql)) {
//         echo "MySQL Error: " . mysqli_error($dbc);
//     }
// }

// mysqli_close($dbc);

// echo "Movies synced successfully!";
