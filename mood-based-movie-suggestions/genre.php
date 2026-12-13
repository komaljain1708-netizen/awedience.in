<?php
require_once '../includes/connect.php';

/*
 * Load active genres from database.
 *
 * Expected genres columns:
 * genre_id
 * name
 * tmdb_genre_id
 * image
 * description
 * is_active
 */
$sql = "
    SELECT
        genre_id,
        name,
        tmdb_genre_id,
        image_url,
        description
    FROM genres
    WHERE is_active = 1
    ORDER BY genre_id ASC
";

$result = mysqli_query($dbc, $sql);

if (!$result) {
    error_log('Unable to load genres: ' . mysqli_error($dbc));
    die('Unable to load genres.');
}

$genres = [];

while ($genre = mysqli_fetch_assoc($result)) {
    $genres[] = $genre;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">

  <title>Choose a Genre | Awedience</title>

  <link rel="stylesheet" href="../src/css/bootstrap.min.css">
  <link rel="stylesheet" href="../src/css/style.css">
  <link rel="stylesheet" href="mood-suggestions.css">
</head>

<body class="mood-suggestions-page">

  <main class="suggestion-shell selection-shell">

    <!-- Header -->
    <header class="suggestion-header">
      <a href="index.php" class="back-link">
        <span aria-hidden="true">&#8592;</span>
        Back
      </a>
    </header>

    <!-- Heading -->
    <p class="selection-prompt">
      Select from the genres below
    </p>

    <!-- Genre Cards -->
    <div class="genre-grid">

      <?php if (!empty($genres)) { ?>

        <?php foreach ($genres as $genre) { ?>

          <?php
          $genreId = (int) $genre['genre_id'];
          $genreName = $genre['name'];

          /*
           * Keep the existing local image if your genres table
           * contains an image filename.
           */
          $image = !empty($genre['image_url'])
              ? $genre['image_url']
              : '../src/images/bannerSurpriseMe.jpg';
          ?>

          <a
            href="suggestions.php?genre_id=<?php echo $genreId; ?>"
            class="genre-card"
          >

            <img
              src="<?php echo htmlspecialchars($image); ?>"
              alt="<?php echo htmlspecialchars($genreName); ?>"
            >

            <strong>
              <?php echo htmlspecialchars($genreName); ?>
            </strong>

          </a>

        <?php } ?>

      <?php } else { ?>

        <div class="result-panel">
          <p>No genres are available at the moment.</p>
        </div>

      <?php } ?>

    </div>

    <!-- Bottom Navigation -->
    <nav class="bottom-nav" aria-label="Primary navigation">

      <a class="active" href="index.php">
        <span>⌂</span>
        Home
      </a>

      <a href="#">
        <span>▤</span>
        Subtext
      </a>

      <a href="#">
        <span>⌕</span>
        Search
      </a>

      <a href="#">
        <span>◉</span>
        Angela
      </a>

    </nav>

  </main>

</body>
</html>
