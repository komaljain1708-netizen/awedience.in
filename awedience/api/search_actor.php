<?php
header('Content-Type: application/json');
include_once('../includes/connect.php');

// Get the search query from frontend
$query = isset($_GET['query']) ? trim($_GET['query']) : '';

if ($query === '') {
    echo json_encode(['results' => []]);
    exit;
}

$apiKey = "094bbb72ddc9ec1e4b3138b338da8c9f";
$url = "https://api.themoviedb.org/3/search/person?api_key=$apiKey&language=en-US&query=" . urlencode($query) . "&page=1";

// Initialize cURL
$curl = curl_init();
curl_setopt_array($curl, [
    CURLOPT_URL => $url,
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_HTTPHEADER => ["accept: application/json"],
]);

$response = curl_exec($curl);
curl_close($curl);

// Send TMDB response directly to JS
echo $response;
