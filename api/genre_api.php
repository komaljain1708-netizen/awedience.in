<?php
include_once('../includes/connect.php');

// Step 1: Fetch API Data
$curl = curl_init();
curl_setopt_array($curl, [
    CURLOPT_URL => "https://api.themoviedb.org/3/genre/movie/list?language=en-US", 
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
if ($response === false) {
    die("cURL Error: " . curl_error($curl));
}
curl_close($curl);

$data = json_decode($response, true);

if (!isset($data['genres'])) {
    echo "No genres found.";
    exit;
}

// Insert into DB
foreach ($data['genres'] as $genre) {
    $id   = mysqli_real_escape_string($dbc, $genre['id']);
    $name = mysqli_real_escape_string($dbc, $genre['name']);

    $sql = "
        INSERT INTO genres (id, name)
        VALUES ('$id', '$name')
        ON DUPLICATE KEY UPDATE name = VALUES(name)
    ";

    if (!mysqli_query($dbc, $sql)) {
        echo "MySQL Error (genres): " . mysqli_error($dbc);
    }
}

echo "Genres imported/updated successfully.";
?>
