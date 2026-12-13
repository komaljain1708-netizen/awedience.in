<?php
include_once('../includes/connect.php');


    
$allSeries = [];

for ($page = 1; $page <= 3; $page++) {  
$curl = curl_init();
//https://api.themoviedb.org/3/discover/movie?api_key=YOUR_API_KEY&with_original_language=hi|kn|ml|ta|te

curl_setopt_array($curl, [

    CURLOPT_URL => "https://api.themoviedb.org/3/discover/tv?include_adult=false&include_video=false&language=en-US&page={$page}sort_by=popularity.desc",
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
        $allSeries = array_merge($allSeries, $data['results']);
    }
}

// print_r($allSeries);exit;
// Step 2: Decode JSON
//$data = json_decode($response, true);

// if (!isset($data['results']) || !is_array($data['results'])) {
//     echo "Invalid API response";
//     mysqli_close($dbc);
//     exit;
// }

// // Step 3: Loop through series & Insert/Update
// foreach ($data['results'] as $series) {
//     $tmdb_id          = mysqli_real_escape_string($dbc, $series['id']);
//     $name             = mysqli_real_escape_string($dbc, $series['name'] ?? '');
//     $original_name    = mysqli_real_escape_string($dbc, $series['original_name'] ?? '');
//     $first_air_date   = mysqli_real_escape_string($dbc, $series['first_air_date'] ?? '');
//     $rating           = mysqli_real_escape_string($dbc, $series['vote_average'] ?? 0);
//     $vote_count       = mysqli_real_escape_string($dbc, $series['vote_count'] ?? 0);
//     $overview         = mysqli_real_escape_string($dbc, $series['overview'] ?? '');
//     $poster_path      = mysqli_real_escape_string($dbc, $series['poster_path'] ?? '');
//     $backdrop_path    = mysqli_real_escape_string($dbc, $series['backdrop_path'] ?? '');
//     $media_type       = mysqli_real_escape_string($dbc, $series['media_type'] ?? '');
//     $original_language= mysqli_real_escape_string($dbc, $series['original_language'] ?? '');
//     $genre_ids        = mysqli_real_escape_string($dbc, implode(',', $series['genre_ids'] ?? []));
//     $popularity       = mysqli_real_escape_string($dbc, $series['popularity'] ?? 0);
//     $adult            = mysqli_real_escape_string($dbc, $series['adult'] ?? 0);

//     $sql = "
//         INSERT INTO series_list 
//             (tmdb_id, name, original_name, first_air_date, rating, vote_count, overview, poster_path, backdrop_path, media_type, original_language, genre_ids, popularity, adult)
//         VALUES 
//             ('$tmdb_id', '$name', '$original_name', '$first_air_date', '$rating', '$vote_count', '$overview', '$poster_path', '$backdrop_path', '$media_type', '$original_language', '$genre_ids', '$popularity', '$adult')
//         ON DUPLICATE KEY UPDATE
//             name = VALUES(name),
//             original_name = VALUES(original_name),
//             first_air_date = VALUES(first_air_date),
//             rating = VALUES(rating),
//             vote_count = VALUES(vote_count),
//             overview = VALUES(overview),
//             poster_path = VALUES(poster_path),
//             backdrop_path = VALUES(backdrop_path),
//             media_type = VALUES(media_type),
//             original_language = VALUES(original_language),
//             genre_ids = VALUES(genre_ids),
//             popularity = VALUES(popularity),
//             adult = VALUES(adult)
//     ";

//     if (!mysqli_query($dbc, $sql)) {
//         echo "MySQL Error: " . mysqli_error($dbc);
//     }
    
//         // Download poster image
//     if ($poster_path) {
//         $imageUrl = "http://image.tmdb.org/t/p/w500/" . $poster_path;
//         $targetFolder = "../src/series_images/";
//         if (!is_dir($targetFolder)) {
//             mkdir($targetFolder, 0777, true);
//         }
//         $imageName = basename($imageUrl);
//         $targetPath = $targetFolder . $imageName;

//         $imageData = file_get_contents($imageUrl);
//         if ($imageData !== false) {
//             file_put_contents($targetPath, $imageData);
//         }
//     }


// }



// mysqli_close($dbc);

// echo "Series synced successfully!";













