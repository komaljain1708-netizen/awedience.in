<?php
ob_start();
include_once('../includes/connect.php');
require_once('../api/tmdb_api.php');
$TMDB_API_KEY = '094bbb72ddc9ec1e4b3138b338da8c9f'; 


$moodId = filter_input(INPUT_GET, 'mood_id', FILTER_VALIDATE_INT, [
    'options' => ['min_range' => 1],
]);
$genreId = filter_input(INPUT_GET, 'genre_id', FILTER_VALIDATE_INT, [
    'options' => ['min_range' => 1],
]);

if (!$moodId && !$genreId) {
    header('Location: index.php');
    exit;
}

$mood = null;
$selectedGenre = null;
if ($moodId) {
    $moodStatement = mysqli_prepare($dbc, 'SELECT mood_id, name FROM moods WHERE mood_id = ? AND is_active = 1 LIMIT 1');
    mysqli_stmt_bind_param($moodStatement, 'i', $moodId);
    mysqli_stmt_execute($moodStatement);
    $mood = mysqli_fetch_assoc(mysqli_stmt_get_result($moodStatement));
    mysqli_stmt_close($moodStatement);

    if (!$mood) {
        header('Location: mood.php');
        exit;
    }
    $genreId = null;
} else {
    $genreStatement = mysqli_prepare($dbc, 'SELECT genre_id, name, tmdb_genre_id FROM genres WHERE genre_id = ? AND is_active = 1 LIMIT 1');
    mysqli_stmt_bind_param($genreStatement, 'i', $genreId);
    mysqli_stmt_execute($genreStatement);
    $selectedGenre = mysqli_fetch_assoc(mysqli_stmt_get_result($genreStatement));
    mysqli_stmt_close($genreStatement);

    if (!$selectedGenre) {
        header('Location: genre.php');
        exit;
    }
}

$selectionName = $mood ? $mood['name'] : $selectedGenre['name'];
$selectionKey = $mood ? 'mood_id' : 'genre_id';
$selectionId = $mood ? $moodId : $genreId;
$backUrl = $mood ? 'mood.php' : 'genre.php';

function activeOptions($connection, $sql) {
    $result = mysqli_query($connection, $sql);
    return $result ? mysqli_fetch_all($result, MYSQLI_ASSOC) : [];
}

function selectedOptionId($key) {
    $value = filter_input(INPUT_GET, $key, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
    return $value ?: null;
}

$selectedLanguageId = selectedOptionId('language_id');
$hasLanguagePreference = array_key_exists('language_id', $_GET);
$selectedEraId = selectedOptionId('era_id');
$selectedContentTypeId = selectedOptionId('content_type_id');
$selectedRatingId = selectedOptionId('rating_id');
$recommendationPage = filter_input(INPUT_GET, 'recommendation_page', FILTER_VALIDATE_INT, [
    'options' => ['min_range' => 1, 'max_range' => 6],
]) ?: 1;

$languages = activeOptions($dbc, 'SELECT language_id, name, code FROM languages WHERE is_active = 1 ORDER BY language_id');
$eras = activeOptions($dbc, 'SELECT era_id, name, start_year, end_year FROM eras WHERE is_active = 1 ORDER BY era_id');
$contentTypes = activeOptions($dbc, 'SELECT content_type_id, name, tmdb_media_type FROM content_types WHERE is_active = 1 ORDER BY content_type_id');
$contentRatings = activeOptions($dbc, 'SELECT rating_id, name, min_age FROM content_ratings WHERE is_active = 1 ORDER BY rating_id');

$selectedLanguage = null;
foreach ($languages as $option) {
    if ((int) $option['language_id'] === $selectedLanguageId) $selectedLanguage = $option;
}
if (!$hasLanguagePreference) {
    foreach ($languages as $option) {
        if (strcasecmp($option['name'], 'Hindi') === 0) {
            $selectedLanguage = $option;
            $selectedLanguageId = (int) $option['language_id'];
            break;
        }
    }
}
$selectedEra = null;
foreach ($eras as $option) {
    if ((int) $option['era_id'] === $selectedEraId) $selectedEra = $option;
}
$selectedContentType = null;
foreach ($contentTypes as $option) {
    if ((int) $option['content_type_id'] === $selectedContentTypeId) $selectedContentType = $option;
}
$selectedRating = null;
foreach ($contentRatings as $option) {
    if ((int) $option['rating_id'] === $selectedRatingId) $selectedRating = $option;
}

function preferenceHiddenInputs($selectionKey, $selectionId, $exclude) {
    $preferences = [
        'language_id' => $GLOBALS['selectedLanguageId'],
        'era_id' => $GLOBALS['selectedEraId'],
        'content_type_id' => $GLOBALS['selectedContentTypeId'],
        'rating_id' => $GLOBALS['selectedRatingId'],
    ];

    echo '<input type="hidden" name="' . $selectionKey . '" value="' . (int) $selectionId . '">';
    foreach ($preferences as $name => $value) {
        if ($name !== $exclude && $value) {
            echo '<input type="hidden" name="' . $name . '" value="' . (int) $value . '">';
        }
    }
}

$genreIds = [];
if ($selectedGenre) {
    $genreIds[] = (int) $selectedGenre['tmdb_genre_id'];
} else {
    /* Map the selected mood's local genres to TMDB genre IDs stored on content. */
    $genreStatement = mysqli_prepare($dbc, 'SELECT g.tmdb_genre_id FROM mood_genres AS mg INNER JOIN genres AS g ON g.genre_id = mg.genre_id WHERE mg.mood_id = ? AND g.is_active = 1 ORDER BY mg.weight DESC');
    mysqli_stmt_bind_param($genreStatement, 'i', $moodId);
    mysqli_stmt_execute($genreStatement);
    $genreResult = mysqli_stmt_get_result($genreStatement);
    while ($genre = mysqli_fetch_assoc($genreResult)) {
        $genreIds[] = (int) $genre['tmdb_genre_id'];
    }
    mysqli_stmt_close($genreStatement);
}

function fetchTmdbRecommendations($genreIds, $language, $era, $contentType, $contentRating, $page) {
    $endpoints = !$contentType
        ? ['movie', 'tv']
        : [$contentType['tmdb_media_type']];
    $recommendationLimit = 20;
    $perEndpoint = (int) ceil($recommendationLimit / count($endpoints));
    $recommendations = [];

    foreach ($endpoints as $endpoint) {
        $parameters = [
            'api_key' => TMDB_API_KEY,
            'language' => 'en-US',
            'sort_by' => 'popularity.desc',
            'include_adult' => $contentRating && (int) $contentRating['min_age'] >= 18 ? 'true' : 'false',
            'page' => $page,
        ];
        /*
         * Mood genres are ordered by their configured weight. Requiring the
         * two strongest genres together produces recommendations that match
         * the selected mood rather than titles matching only a loose genre.
         */
        if ($genreIds) $parameters['with_genres'] = implode(',', array_slice($genreIds, 0, 2));
        if ($language) $parameters['with_original_language'] = $language['code'];
        $parameters['vote_average.gte'] = 6;
        $parameters['vote_count.gte'] = 100;

        $datePrefix = $endpoint === 'movie' ? 'primary_release_date' : 'first_air_date';
        if ($era && $era['start_year'] !== null) $parameters[$datePrefix . '.gte'] = $era['start_year'] . '-01-01';
        if ($era && $era['end_year'] !== null) $parameters[$datePrefix . '.lte'] = $era['end_year'] . '-12-31';

        $data = tmdbRequest('https://api.themoviedb.org/3/discover/' . $endpoint . '?' . http_build_query($parameters));
        if (empty($data['results'])) {
            if (!empty($data['status_message'])) error_log('TMDB discover request failed: ' . $data['status_message']);
            continue;
        }

        foreach (array_slice($data['results'], 0, $perEndpoint) as $item) {
            $recommendations[] = [
                'tmdb_id' => $item['id'],
                'title' => $endpoint === 'movie' ? ($item['title'] ?? '') : ($item['name'] ?? ''),
                'release_date' => $endpoint === 'movie' ? ($item['release_date'] ?? '') : ($item['first_air_date'] ?? ''),
                'rating' => $item['vote_average'] ?? null,
                'overview' => $item['overview'] ?? '',
                'poster_path' => $item['poster_path'] ?? '',
                'media_type' => $endpoint === 'movie' ? 'movie' : 'series',
            ];
        }
    }

    return array_slice($recommendations, 0, $recommendationLimit);
}

$recommendations = fetchTmdbRecommendations($genreIds, $selectedLanguage, $selectedEra, $selectedContentType, $selectedRating, $recommendationPage);

function recommendationPoster($posterPath) {
    return empty($posterPath) ? '../src/images/movie.jpeg' : 'https://image.tmdb.org/t/p/w780' . $posterPath;
}

$recommendationsJson = json_encode($recommendations, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?php echo htmlspecialchars($selectionName); ?> Recommendations | Awedience</title>
  <link rel="stylesheet" href="../src/css/bootstrap.min.css">
  <link rel="stylesheet" href="../src/css/style.css">
  <link rel="stylesheet" href="mood-suggestions.css">
</head>
<body class="mood-suggestions-page result-page">
<main class="suggestion-shell result-shell">
  <header class="suggestion-header"><a href="<?php echo $backUrl; ?>" class="back-link"><span aria-hidden="true">&#8592;</span> Back</a></header>
  <h1 class="result-title"><?php echo htmlspecialchars($selectionName); ?></h1>
  <p class="result-subtitle">Here&rsquo;s what we think you&rsquo;ll love</p>

  <?php if ($recommendations) { $first = $recommendations[0]; ?>
    <article class="featured-movie">
      <span class="result-count" id="resultCount">1 / <?php echo count($recommendations); ?></span>
      <img id="moviePoster" src="<?php echo htmlspecialchars(recommendationPoster($first['poster_path'])); ?>" alt="<?php echo htmlspecialchars($first['title']); ?> poster">
      <div class="featured-details">
        <h2 id="movieTitle"><?php echo htmlspecialchars($first['title']); ?></h2>
        <p class="movie-meta" id="movieMeta"><?php echo htmlspecialchars($first['release_date'] ? date('Y', strtotime($first['release_date'])) : 'Release date unavailable'); ?> &bull; <?php echo htmlspecialchars(ucfirst($first['media_type'])); ?><?php echo $first['rating'] !== null ? ' &bull; ' . htmlspecialchars(number_format((float) $first['rating'], 1)) . '/10' : ''; ?></p>
        <p id="movieOverview"><?php echo htmlspecialchars($first['overview'] ?: 'No description is available for this title.'); ?></p>
        <div class="result-buttons"><button type="button" id="previousButton" disabled>Previous</button><button type="button" id="nextButton"<?php echo count($recommendations) === 1 ? ' disabled' : ''; ?>>Next</button></div>
      </div>
    </article>
  <?php } else { ?>
    <section class="result-panel"><p>No recommendations are available for this mood yet. Please choose another mood and try again.</p></section>
  <?php } ?>

  <details class="result-panel"><summary>Additional language recommendations <span>&#8964;</span></summary><form method="get" class="chips"><?php preferenceHiddenInputs($selectionKey, $selectionId, 'language_id'); ?><button type="submit" name="language_id" value="0"<?php echo !$selectedLanguage ? ' class="selected"' : ''; ?>>All</button><?php foreach ($languages as $language) { ?><button type="submit" name="language_id" value="<?php echo (int) $language['language_id']; ?>"<?php echo $selectedLanguageId === (int) $language['language_id'] ? ' class="selected"' : ''; ?>><?php echo htmlspecialchars($language['name']); ?></button><?php } ?></form></details>
  <details class="result-panel"><summary>Set advanced recommendation preferences <span>&#8964;</span></summary><div class="advanced-options">
    <label>Era Preference</label><form method="get" class="chips"><?php preferenceHiddenInputs($selectionKey, $selectionId, 'era_id'); ?><button type="submit" name="era_id" value="0"<?php echo !$selectedEra ? ' class="selected"' : ''; ?>>All</button><?php foreach ($eras as $era) { ?><button type="submit" name="era_id" value="<?php echo (int) $era['era_id']; ?>"<?php echo $selectedEraId === (int) $era['era_id'] ? ' class="selected"' : ''; ?>><?php echo htmlspecialchars($era['name']); ?></button><?php } ?></form>
    <label>Content Type</label><form method="get" class="chips"><?php preferenceHiddenInputs($selectionKey, $selectionId, 'content_type_id'); ?><button type="submit" name="content_type_id" value="0"<?php echo !$selectedContentType ? ' class="selected"' : ''; ?>>All</button><?php foreach ($contentTypes as $contentType) { ?><button type="submit" name="content_type_id" value="<?php echo (int) $contentType['content_type_id']; ?>"<?php echo $selectedContentTypeId === (int) $contentType['content_type_id'] ? ' class="selected"' : ''; ?>><?php echo htmlspecialchars($contentType['name']); ?></button><?php } ?></form>
    <label>Content Rating</label><form method="get" class="chips"><?php preferenceHiddenInputs($selectionKey, $selectionId, 'rating_id'); ?><button type="submit" name="rating_id" value="0"<?php echo !$selectedRating ? ' class="selected"' : ''; ?>>All</button><?php foreach ($contentRatings as $contentRating) { ?><button type="submit" name="rating_id" value="<?php echo (int) $contentRating['rating_id']; ?>"<?php echo $selectedRatingId === (int) $contentRating['rating_id'] ? ' class="selected"' : ''; ?>><?php echo htmlspecialchars($contentRating['name']); ?></button><?php } ?></form>
  </div></details>
  <?php if (count($recommendations) > 1) { ?>
    <button class="refresh-button" type="button" id="refreshButton"<?php echo $recommendationPage >= 6 ? ' disabled' : ''; ?>><span aria-hidden="true">&#10227;</span> <?php echo $recommendationPage >= 6 ? 'No refreshes left' : 'Refresh recommendations (' . (6 - $recommendationPage) . ' left)'; ?></button>
  <?php } ?>
</main>

<script>
const recommendations = <?php echo $recommendationsJson ?: '[]'; ?>;
let recommendationIndex = 0;
let refreshesLeft = <?php echo 6 - $recommendationPage; ?>;
const fallbackPoster = '../src/images/movie.jpeg';
function renderRecommendation() {
  const recommendation = recommendations[recommendationIndex];
  if (!recommendation) return;
  document.getElementById('resultCount').textContent = `${recommendationIndex + 1} / ${recommendations.length}`;
  document.getElementById('moviePoster').src = recommendation.poster_path ? `https://image.tmdb.org/t/p/w780${recommendation.poster_path}` : fallbackPoster;
  document.getElementById('moviePoster').alt = `${recommendation.title} poster`;
  document.getElementById('movieTitle').textContent = recommendation.title;
  const year = recommendation.release_date ? recommendation.release_date.substring(0, 4) : 'Release date unavailable';
  const rating = recommendation.rating !== null ? ` • ${Number(recommendation.rating).toFixed(1)}/10` : '';
  document.getElementById('movieMeta').textContent = `${year} • ${recommendation.media_type.charAt(0).toUpperCase() + recommendation.media_type.slice(1)}${rating}`;
  document.getElementById('movieOverview').textContent = recommendation.overview || 'No description is available for this title.';
  document.getElementById('previousButton').disabled = recommendationIndex === 0;
  document.getElementById('nextButton').disabled = recommendationIndex === recommendations.length - 1;
}
document.getElementById('previousButton')?.addEventListener('click', () => { recommendationIndex--; renderRecommendation(); });
document.getElementById('nextButton')?.addEventListener('click', () => { recommendationIndex++; renderRecommendation(); });
document.getElementById('refreshButton')?.addEventListener('click', () => {
  if (refreshesLeft === 0) return;

  const url = new URL(window.location.href);
  url.searchParams.set('recommendation_page', String(<?php echo $recommendationPage + 1; ?>));
  window.location.assign(url.toString());
});
</script>
</body>
</html>
