<?php
include_once('../includes/connect.php');


    
$allactor = [];

for ($page = 1; $page <= 3; $page++) {  
// Step 1: Fetch API Data
$curl = curl_init();
curl_setopt_array($curl, [
    CURLOPT_URL => "https://api.themoviedb.org/3/person/popular?language=en-US&page=" . $page,
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_ENCODING => "",
    CURLOPT_MAXREDIRS => 10,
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

// Step 2: Decode JSON
$data = json_decode($response, true);
    if (isset($data['results'])) {
        $allactor = array_merge($allactor, $data['results']);
    }
    }

// if (!isset($data['results']) || !is_array($data['results'])) {
//     echo "Invalid API response";
//     mysqli_close($dbc);
//     exit;
// }
// Ensure favourite_images/ folder exists
// $targetFolder = "../src/actors_images/"; 
// if (!is_dir($targetFolder)) {
//     mkdir($targetFolder, 0777, true);
// }

// // Loop through actors & Insert/Update DB
// foreach ($data['results'] as $person) {
//     $tmdb_id   = mysqli_real_escape_string($dbc, $person['id']);
//     $name      = mysqli_real_escape_string($dbc, $person['name']);
//     $gender    = mysqli_real_escape_string($dbc, $person['gender']); // 1=female, 2=male
//     $profile   = $person['profile_path'] ?? '';
//     $popularity= mysqli_real_escape_string($dbc, $person['popularity']);
//     $dept      = mysqli_real_escape_string($dbc, $person['known_for_department']);

//     $localProfilePath = '';

//     if (!empty($profile)) {
//         $imageUrl = "http://image.tmdb.org/t/p/w500" . $profile;
//         $imageName = basename($profile);
//         $targetPath = $targetFolder . $imageName;

//         $imageData = file_get_contents($imageUrl);
//         if ($imageData !== false) {
//             if (file_put_contents($targetPath, $imageData)) {
//                 echo "Image saved successfully: " . $targetPath . "<br>";
//                 $localProfilePath = $targetPath;
//             } else {
//                 echo "Failed to save image: " . $targetPath . "<br>";
//             }
//         } else {
//             echo "Failed to fetch image from URL: " . $imageUrl . "<br>";
//         }
//     }

//     $sql = "
//         INSERT INTO actors (tmdb_id, name, gender, profile_path, popularity, known_for_department)
//         VALUES ('$tmdb_id', '$name', '$gender', '$profile', '$popularity', '$dept')
//         ON DUPLICATE KEY UPDATE
//             name = VALUES(name),
//             gender = VALUES(gender),
//             profile_path = VALUES(profile_path),
//             popularity = VALUES(popularity),
//             known_for_department = VALUES(known_for_department)
//     ";

//     if (!mysqli_query($dbc, $sql)) {
//         echo "MySQL Error: " . mysqli_error($dbc) . "<br>";
//     } else {
//         echo "Saved actor: $name <br>";
//     }
// }

// mysqli_close($dbc);

// echo "Actors synced successfully!";
?>
