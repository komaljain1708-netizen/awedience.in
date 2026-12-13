<?php
$apiKey = '094bbb72ddc9ec1e4b3138b338da8c9f'; 
define('TMDB_API_KEY', '094bbb72ddc9ec1e4b3138b338da8c9f');

$query = trim($_GET['q'] ?? '');

if (strlen($query) < 2) exit;

function tmdb($url) {
    $ch = curl_init($url);
    curl_setopt_array($ch, [
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_SSL_VERIFYPEER => false
    ]);
    $res = curl_exec($ch);
    curl_close($ch);
    return json_decode($res, true);
}

$movie = tmdb("https://api.themoviedb.org/3/search/movie?api_key=$apiKey&query=".urlencode($query));
$tv    = tmdb("https://api.themoviedb.org/3/search/tv?api_key=$apiKey&query=".urlencode($query));
$person= tmdb("https://api.themoviedb.org/3/search/person?api_key=$apiKey&query=".urlencode($query));

$results = array_merge(
  $movie['results'] ?? [],
  $tv['results'] ?? [],
  $person['results'] ?? []
);

if (!$results) {
  echo "<p class='text-center text-muted'>No results</p>";
  exit;
}

foreach ($results as $item) {

  // PERSON
  if (!empty($item['known_for_department'])) {
    $img = $item['profile_path']
      ? "https://image.tmdb.org/t/p/w200{$item['profile_path']}"
      : "src/images/default-avatar.jpg";

    ?>
    <div class="col-4 mb-3">
      <img src="<?php echo $img ?>" class="rounded_circle_Search"
           onclick="location.href='castDetail.php?id=<?php echo $item['id'] ?>'">
      <small class="d-block text-center text-white mt-1 text-truncate">
        <?php echo htmlspecialchars($item['name']) ?>
      </small>
    </div>
    <?php
    continue;
  }

  // MOVIE / TV
  if (empty($item['poster_path'])) continue;

  $title = $item['title'] ?? $item['name'];
  $poster = "https://image.tmdb.org/t/p/w200{$item['poster_path']}";
  $link = !empty($item['first_air_date'])
    ? "seriesDetailPage.php?series_id={$item['id']}"
    : "movieDetailPage.php?movie_id={$item['id']}";
  ?>

  <div class="col-4 mb-3">
    <img src="<?php echo $poster ?>" class="img-fluid rounded shadow-sm"
         onclick="location.href='<?php echo $link ?>'">
    <small class="d-block text-center text-white mt-1 text-truncate">
      <?php echo htmlspecialchars($title) ?>
    </small>
  </div>

<?php } ?>
